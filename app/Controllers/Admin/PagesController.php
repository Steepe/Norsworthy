<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\BlockLibrary;
use App\Libraries\Fields;
use App\Libraries\PageRenderer;
use App\Libraries\SeoChecklist;
use App\Models\ContentModel;
use App\Models\PageModel;

class PagesController extends BaseController
{
    protected $helpers = ['site', 'form', 'url'];
    private PageModel $pages;

    public function __construct()
    {
        $this->pages = new PageModel();
    }

    public function index(): string
    {
        $tab = (string) ($this->request->getGet('tab') ?: 'pages');
        $tabs = ['pages', 'services', 'projects', 'news'];
        if (! in_array($tab, $tabs, true)) {
            $tab = 'pages';
        }

        $contentType = ['services' => 'service', 'projects' => 'project', 'news' => 'post'][$tab] ?? null;
        $items = $contentType
            ? (new ContentModel())->where('type', $contentType)->orderBy('sort_order', 'ASC')->orderBy('published_at', 'DESC')->findAll()
            : $this->pages->orderBy("CASE slug WHEN 'home' THEN 0 WHEN 'about' THEN 1 WHEN 'services' THEN 2 WHEN 'projects' THEN 3 WHEN 'partnerships' THEN 4 WHEN 'news' THEN 5 WHEN 'contact' THEN 6 ELSE 7 END", '', false)->orderBy('title', 'ASC')->findAll();
        $counts = [
            'pages' => $this->pages->countAllResults(),
            'services' => (new ContentModel())->where('type', 'service')->countAllResults(),
            'projects' => (new ContentModel())->where('type', 'project')->countAllResults(),
            'news' => (new ContentModel())->where('type', 'post')->countAllResults(),
        ];

        return view('admin/pages/index', compact('items', 'tab', 'counts', 'contentType'));
    }

    public function form(?int $id = null)
    {
        $page = $id ? $this->pages->find($id) : null;
        if ($id && ! $page) {
            return redirect()->to(site_url('admin/pages'))->with('error', 'Page not found.');
        }
        $stored = json_decode((string) ($page['blocks'] ?? ''), true);
        $legacy = $page && (! is_array($stored) || $stored === []) && trim(strip_tags((string) ($page['body'] ?? ''))) !== '';
        $blocks = $page ? PageRenderer::blocks($page) : [BlockLibrary::make('page-header', 'page_header', ['eyebrow' => '', 'title' => '', 'intro' => ''])];
        $checklist = SeoChecklist::forPage($page ?? ['status' => 'draft'], $blocks);
        return view('admin/pages/form', ['page' => $page, 'blocks' => $blocks, 'checklist' => $checklist, 'legacy' => $legacy, 'title' => ($page['title'] ?? 'New page') . ' · Pages']);
    }

    public function save()
    {
        $id = $this->request->getPost('id');
        $existing = $id ? $this->pages->find($id) : null;
        $data = [
            'title' => trim((string) $this->request->getPost('title')),
            'slug' => url_title((string) $this->request->getPost('slug'), '-', true),
            'seo_title' => trim((string) $this->request->getPost('seo_title')),
            'seo_description' => trim((string) $this->request->getPost('seo_description')),
            'status' => (string) $this->request->getPost('status'),
            'blocks' => json_encode(self::blocksFromInput($this->request->getPost('blocks')), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ];
        if (($existing['slug'] ?? '') === 'home') {
            $data['slug'] = 'home';
        }
        if (! $this->validateData($data, ['title' => 'required|max_length[191]', 'slug' => 'required|alpha_dash|max_length[191]', 'status' => 'required|in_list[draft,published]'])) {
            return redirect()->back()->withInput()->with('error', 'Please add a page title and address.');
        }
        if (in_array($data['slug'], ['admin', 'assets', 'uploads'], true) || $this->slugTaken($data['slug'], $id)) {
            return redirect()->back()->withInput()->with('error', 'That address is already in use. Choose another.');
        }
        if ($data['status'] === 'published') {
            $data['published_at'] = $existing['published_at'] ?? date('Y-m-d H:i:s');
        }
        if ($id) {
            $this->pages->update($id, $data);
        } else {
            $id = $this->pages->insert($data);
        }
        return redirect()->to(site_url('admin/pages/' . $id . '/edit'))->with('success', 'Page saved.');
    }

    public function delete(int $id)
    {
        $page = $this->pages->find($id);
        if ($page && $page['slug'] === 'home') {
            return redirect()->to(site_url('admin/pages'))->with('error', 'The home page cannot be deleted.');
        }
        $this->pages->delete($id);
        return redirect()->to(site_url('admin/pages'))->with('success', 'Page deleted.');
    }

    /** Clean the posted sections: known types only, stable ids, values shaped by each type's fields. */
    public static function blocksFromInput($input): array
    {
        $blocks = [];
        $seen = [];
        foreach (is_array($input) ? $input : [] as $raw) {
            $type = (string) ($raw['type'] ?? '');
            $def = BlockLibrary::type($type);
            if (! $def) continue;
            $id = strtolower(preg_replace('/[^a-z0-9-]/i', '', (string) ($raw['id'] ?? '')));
            if ($id === '' || $id === 'id' || isset($seen[$id])) $id = str_replace('_', '-', $type) . '-' . bin2hex(random_bytes(3));
            $seen[$id] = true;
            $blocks[] = ['id' => $id, 'type' => $type, 'hidden' => ($raw['hidden'] ?? '0') === '1', 'data' => Fields::normalize($def['fields'], $raw['data'] ?? [])];
        }
        return $blocks;
    }

    private function slugTaken(string $slug, ?string $id): bool
    {
        $query = $this->pages->where('slug', $slug);
        if ($id) $query->where('id !=', $id);
        return $query->first() !== null;
    }
}
