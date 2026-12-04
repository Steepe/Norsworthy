<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\BlockLibrary;
use App\Libraries\Fields;
use App\Libraries\SeoChecklist;
use App\Libraries\SettingsSchema;
use App\Models\ContentModel;

/** Services, projects and news articles (the "collections"). */
class ContentController extends BaseController
{
    protected $helpers = ['site', 'form', 'url'];
    private ContentModel $content;

    public function __construct()
    {
        $this->content = new ContentModel();
    }

    public function index()
    {
        return redirect()->to(site_url('admin/pages?tab=services'));
    }

    public function form(?int $id = null)
    {
        $item = $id ? $this->content->find($id) : null;
        if ($id && ! $item) {
            return redirect()->to(site_url('admin/pages?tab=services'))->with('error', 'That item could not be found.');
        }
        $type = $item['type'] ?? (array_key_exists((string) $this->request->getGet('type'), SettingsSchema::collectionFields()) ? (string) $this->request->getGet('type') : 'post');
        $fields = json_decode((string) ($item['fields'] ?? ''), true);
        $checklist = SeoChecklist::forItem($item ?? ['status' => 'draft']);
        return view('admin/content/form', [
            'item' => $item,
            'type' => $type,
            'fields' => is_array($fields) ? $fields : [],
            'checklist' => $checklist,
            'title' => ($item['title'] ?? 'New item') . ' · ' . BlockLibrary::COLLECTIONS[$type]['label'],
        ]);
    }

    public function save()
    {
        $id = $this->request->getPost('id');
        $type = (string) $this->request->getPost('type');
        $schema = SettingsSchema::collectionFields();
        $cover = Fields::value(['type' => 'image'], $this->request->getPost('cover'));
        $sort = $this->request->getPost('sort_order');
        $data = [
            'type' => $type,
            'title' => trim((string) $this->request->getPost('title')),
            'slug' => url_title((string) $this->request->getPost('slug'), '-', true),
            'category' => trim((string) $this->request->getPost('category')),
            'sort_order' => is_numeric($sort) ? max(0, min(9999, (int) $sort)) : 0,
            'excerpt' => trim((string) $this->request->getPost('excerpt')),
            'body' => nw_clean_html((string) $this->request->getPost('body')),
            'cover_image' => $cover['src'],
            'cover_alt' => $cover['alt'],
            'cover_focus' => $cover['focus'],
            'fields' => json_encode(Fields::normalize($schema[$type] ?? [], $this->request->getPost('fields')[$type] ?? []), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'seo_title' => trim((string) $this->request->getPost('seo_title')),
            'seo_description' => trim((string) $this->request->getPost('seo_description')),
            'status' => (string) $this->request->getPost('status'),
        ];
        if (! $this->validateData($data, ['type' => 'required|in_list[service,project,post]', 'title' => 'required|max_length[191]', 'slug' => 'required|alpha_dash|max_length[191]', 'status' => 'required|in_list[draft,published]'])) {
            return redirect()->back()->withInput()->with('error', 'Please add a title and an address.');
        }
        $duplicate = $this->content->where('slug', $data['slug'])->where('type', $type);
        if ($id) $duplicate->where('id !=', $id);
        if ($duplicate->first()) {
            return redirect()->back()->withInput()->with('error', 'Another item already uses that address. Choose another.');
        }
        $date = trim((string) $this->request->getPost('published_at'));
        $existing = $id ? $this->content->find($id) : null;
        if ($data['status'] === 'published') {
            $data['published_at'] = $date !== '' && strtotime($date) ? date('Y-m-d H:i:s', strtotime($date)) : ($existing['published_at'] ?? date('Y-m-d H:i:s'));
        } else {
            $data['published_at'] = $date !== '' && strtotime($date) ? date('Y-m-d H:i:s', strtotime($date)) : null;
        }
        if ($id) {
            $this->content->update($id, $data);
        } else {
            $id = $this->content->insert($data);
        }
        return redirect()->to(site_url('admin/content/' . $id . '/edit'))->with('success', 'Saved.');
    }

    public function delete(int $id)
    {
        $item = $this->content->find($id);
        $this->content->delete($id);
        return redirect()->to(site_url('admin/pages?tab=' . (BlockLibrary::COLLECTIONS[$item['type'] ?? 'post']['tab'] ?? 'news')))->with('success', 'Deleted.');
    }
}
