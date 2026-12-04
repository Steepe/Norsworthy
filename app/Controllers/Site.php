<?php

namespace App\Controllers;

use App\Libraries\BlockLibrary;
use App\Libraries\PageRenderer;
use App\Libraries\SiteData;
use App\Models\InquiryModel;
use App\Models\PageModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Site extends BaseController
{
    protected $helpers = ['site', 'form', 'url'];

    public function home()
    {
        return $this->page('home');
    }

    /** Any CMS page, drawn from its blocks. Signed-in editors can add ?preview=1 to see drafts. */
    public function page(string $slug)
    {
        // The home page lives at the site root only.
        if ($slug === 'home' && trim(service('uri')->getPath(), '/') === 'home') {
            return redirect()->to(site_url('/'), 301);
        }
        $page = $this->findPage($slug);
        if (! $page) {
            throw PageNotFoundException::forPageNotFound();
        }
        $blocks = PageRenderer::blocks($page);
        $seo = SiteData::settings('seo');
        $title = $page['seo_title'] ?: ($slug === 'home' ? '' : $page['title']);

        return view('site/' . BlockLibrary::DESIGN . '/page', [
            'blocksHtml' => PageRenderer::render($page, $blocks),
            'segment' => $slug === 'home' ? '' : $slug,
            'lightTop' => ! PageRenderer::startsDark($blocks),
            'showCta' => ! PageRenderer::has($blocks, 'contact_form'),
            'meta' => [
                'title' => $title === '' ? $seo['site_name'] : $title . $seo['separator'] . $seo['site_name'],
                'description' => $page['seo_description'] ?: ($page['excerpt'] ?? ''),
                'image' => $this->firstImage($blocks),
                'noindex' => $page['status'] !== 'published',
            ],
        ]);
    }

    public function service(string $slug): string
    {
        $item = $this->findItem('service', $slug);
        $others = array_values(array_filter(SiteData::items('service'), static fn ($s) => $s['id'] !== $item['id']));
        return view('site/' . BlockLibrary::DESIGN . '/service', ['item' => $item, 'others' => $others] + $this->itemView($item, 'services'));
    }

    public function project(string $slug): string
    {
        $item = $this->findItem('project', $slug);
        $all = SiteData::items('project');
        $next = null;
        foreach ($all as $i => $p) {
            if ($p['id'] === $item['id'] && count($all) > 1) $next = $all[($i + 1) % count($all)];
        }
        return view('site/' . BlockLibrary::DESIGN . '/project', ['item' => $item, 'next' => $next] + $this->itemView($item, 'projects'));
    }

    public function article(string $slug): string
    {
        $item = $this->findItem('post', $slug);
        $more = array_slice(array_values(array_filter(SiteData::items('post'), static fn ($n) => $n['id'] !== $item['id'])), 0, 3);
        return view('site/' . BlockLibrary::DESIGN . '/article', ['item' => $item, 'more' => $more] + $this->itemView($item, 'news'));
    }

    public function notFound(): string
    {
        $this->response->setStatusCode(404);
        $E = SiteData::settings('errors');
        $seo = SiteData::settings('seo');
        return view('site/' . BlockLibrary::DESIGN . '/not_found', [
            'segment' => '', 'lightTop' => false, 'showCta' => false,
            'meta' => ['title' => $E['page_title'] . $seo['separator'] . $seo['site_name'], 'noindex' => true],
        ]);
    }

    public function sendContact()
    {
        $post = $this->request->getPost();
        $returnTo = (string) ($post['return_to'] ?? '/contact');
        if (! preg_match('#^/[A-Za-z0-9/_-]*$#', $returnTo)) $returnTo = '/contact';
        $form = $this->contactBlock((string) ($post['page'] ?? 'contact'), (string) ($post['block'] ?? ''));
        $anchor = '#' . ($form['id'] ?? 'contact-form');
        $back = redirect()->to(site_url(ltrim($returnTo, '/')) . $anchor);
        $b = $form['data'];

        // Honeypot: bots fill the hidden "website" field. Pretend it worked and store nothing.
        if (trim((string) ($post['website'] ?? '')) !== '') {
            return $back->with('contact_sent', ['first_name' => '', 'topic' => '', 'email' => '']);
        }
        if (session()->get('contact_submitted_at') && (time() - (int) session()->get('contact_submitted_at')) < 60) {
            return $back->withInput()->with('contact_error', $b['wait']);
        }

        $topics = array_values(array_filter($b['topics'], static fn ($t) => ($t['label'] ?? '') !== ''));
        $labels = array_column($topics, 'label');
        $data = [
            'name' => trim((string) ($post['name'] ?? '')),
            'email' => trim((string) ($post['email'] ?? '')),
            'phone' => trim((string) ($post['phone'] ?? '')),
            'company' => trim((string) ($post['company'] ?? '')),
            'subject' => trim((string) ($post['subject'] ?? '')),
            'message' => trim((string) ($post['message'] ?? '')),
        ];
        $rules = [
            'name' => 'required|max_length[120]', 'email' => 'required|valid_email|max_length[191]',
            'phone' => 'permit_empty|max_length[60]', 'company' => 'permit_empty|max_length[150]',
            'subject' => 'permit_empty|max_length[191]',
            'message' => 'required|min_length[10]|max_length[5000]',
        ];
        $needsConsent = trim((string) $b['consent']) !== '';
        $validTopic = ! $labels || in_array($data['subject'], $labels, true);
        if (! $this->validateData($data, $rules) || ! $validTopic || ($needsConsent && empty($post['consent']))) {
            return $back->withInput()->with('contact_error', $b['error']);
        }
        $topicLabel = $data['subject'];
        $topic = $labels ? ($topics[array_search($topicLabel, $labels, true)] ?? []) : [];
        $routedTo = ($topic['route_to'] ?? '') ?: SiteData::setting('enquiries', 'recipient', '');

        (new InquiryModel())->insert([
            'name' => $data['name'], 'email' => $data['email'], 'phone' => $data['phone'], 'company' => $data['company'],
            'subject' => $topicLabel !== '' ? $topicLabel : 'General', 'message' => $data['message'], 'status' => 'new',
            'ip_address' => $this->request->getIPAddress(), 'routed_to' => $routedTo ?: null,
            'consent_at' => $needsConsent ? date('Y-m-d H:i:s') : null,
        ]);
        session()->set('contact_submitted_at', time());
        $this->notify($routedTo, $topicLabel, $data);

        return $back->with('contact_sent', ['first_name' => explode(' ', $data['name'])[0], 'topic' => $topicLabel, 'email' => $data['email']]);
    }

    /** Email the enquiry to its topic's recipient when the mail service is configured. */
    private function notify(string $to, string $topic, array $data): void
    {
        $config = config('Email');
        if (! filter_var($to, FILTER_VALIDATE_EMAIL) || ! filter_var($config->fromEmail, FILTER_VALIDATE_EMAIL)) {
            return;
        }
        try {
            $email = service('email');
            $email->setFrom($config->fromEmail, $config->fromName ?: SiteData::setting('seo', 'site_name', 'Website'));
            $email->setTo($to);
            $email->setReplyTo($data['email'], $data['name']);
            $email->setSubject('Website enquiry: ' . ($topic ?: 'General') . ' — ' . $data['name']);
            $email->setMailType('text');
            $email->setMessage("Topic: {$topic}\nName: {$data['name']}\nEmail: {$data['email']}\nPhone: {$data['phone']}\nCompany: {$data['company']}\n\n{$data['message']}\n\n— Sent from the website contact form. Also saved in Studio → Enquiries.");
            $email->send(false);
        } catch (\Throwable $e) {
            log_message('error', 'Contact notification could not be sent.');
        }
    }

    /** The Contact form block (id + data) the visitor used, or the design defaults. */
    private function contactBlock(string $slug, string $id): array
    {
        $page = (new PageModel())->where('slug', $slug)->first() ?? (new PageModel())->where('slug', 'contact')->first();
        foreach ($page ? PageRenderer::blocks($page) : [] as $block) {
            if ($block['type'] === 'contact_form' && ($id === '' || $block['id'] === $id)) {
                return ['id' => $block['id'], 'data' => BlockLibrary::withDefaults('contact_form', $block['data'] ?? [])];
            }
        }
        return ['id' => 'contact-form', 'data' => BlockLibrary::defaults('contact_form')];
    }

    private function findPage(string $slug): ?array
    {
        $model = new PageModel();
        $page = $model->where('slug', $slug)->first();
        if (! $page) return null;
        $preview = $this->request->getGet('preview') && session()->get('cms_user_id');
        return ($page['status'] === 'published' || $preview) ? $page : null;
    }

    private function findItem(string $type, string $slug): array
    {
        $item = SiteData::item($type, $slug);
        if (! $item && $this->request->getGet('preview') && session()->get('cms_user_id')) {
            $row = (new \App\Models\ContentModel())->where(['type' => $type, 'slug' => $slug])->first();
            $item = $row ? SiteData::decorate($row) : null;
        }
        if (! $item) {
            throw PageNotFoundException::forPageNotFound();
        }
        return $item;
    }

    private function itemView(array $item, string $segment): array
    {
        $seo = SiteData::settings('seo');
        return [
            'segment' => $segment, 'lightTop' => false, 'showCta' => true,
            'meta' => [
                'title' => ($item['seo_title'] ?: $item['title']) . $seo['separator'] . $seo['site_name'],
                'description' => $item['seo_description'] ?: $item['excerpt'],
                'image' => $item['image'],
                'noindex' => $item['status'] !== 'published',
            ],
        ];
    }

    private function firstImage(array $blocks): array
    {
        foreach ($blocks as $block) {
            $def = BlockLibrary::type($block['type']);
            foreach (\App\Libraries\Fields::images($def['fields'] ?? [], BlockLibrary::withDefaults($block['type'], $block['data'] ?? [])) as $img) {
                return $img;
            }
        }
        return [];
    }
}
