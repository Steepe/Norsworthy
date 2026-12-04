<?php

use App\Controllers\Admin\PagesController;
use App\Libraries\BlockLibrary;
use App\Libraries\SiteData;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;
use Config\Database;

/** The Norsworthy design blocks, the Studio editors and the public pages they drive. */
final class StudioDesignTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    protected function setUp(): void
    {
        parent::setUp();
        helper(['site', 'url']);
        $db = Database::connect('tests');
        foreach (['pages', 'content_items', 'settings', 'inquiries', 'media', 'users'] as $t) {
            $db->query('DROP TABLE IF EXISTS db_' . $t);
        }
        $db->query('CREATE TABLE db_pages (id INTEGER PRIMARY KEY AUTOINCREMENT, title TEXT, slug TEXT, excerpt TEXT, body TEXT, blocks TEXT, hero_image TEXT, seo_title TEXT, seo_description TEXT, status TEXT, published_at TEXT, created_at TEXT, updated_at TEXT)');
        $db->query('CREATE TABLE db_content_items (id INTEGER PRIMARY KEY AUTOINCREMENT, type TEXT, category TEXT, sort_order INTEGER DEFAULT 0, title TEXT, slug TEXT, excerpt TEXT, body TEXT, fields TEXT, cover_image TEXT, cover_alt TEXT, cover_focus TEXT, seo_title TEXT, seo_description TEXT, status TEXT, is_featured INTEGER DEFAULT 0, published_at TEXT, created_at TEXT, updated_at TEXT)');
        $db->query('CREATE TABLE db_settings (id INTEGER PRIMARY KEY AUTOINCREMENT, key TEXT UNIQUE, value TEXT, created_at TEXT, updated_at TEXT)');
        $db->query('CREATE TABLE db_inquiries (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT, email TEXT, phone TEXT, company TEXT, subject TEXT, routed_to TEXT, message TEXT, status TEXT, ip_address TEXT, consent_at TEXT, created_at TEXT, updated_at TEXT)');
        $db->query('CREATE TABLE db_media (id INTEGER PRIMARY KEY AUTOINCREMENT, filename TEXT, path TEXT, mime_type TEXT, alt_text TEXT, size INTEGER, uploaded_by INTEGER, created_at TEXT, updated_at TEXT)');
        $db->query('CREATE TABLE db_users (id INTEGER PRIMARY KEY, name TEXT NOT NULL, email TEXT NOT NULL, password_hash TEXT NOT NULL, role TEXT NOT NULL, last_login_at TEXT, created_at TEXT, updated_at TEXT)');
        $db->table('users')->insert(['id' => 1, 'name' => 'Editor Person', 'email' => 'editor@example.test', 'password_hash' => 'unused', 'role' => 'editor']);

        foreach (BlockLibrary::blueprints() as $slug => $bp) {
            $db->table('pages')->insert(['title' => $bp['title'], 'slug' => $slug, 'status' => 'published', 'blocks' => json_encode($bp['blocks']), 'seo_description' => '']);
        }
        foreach ([
            ['type' => 'service', 'title' => 'Seedlings', 'slug' => 'seedlings', 'excerpt' => 'High-breed seedlings.', 'body' => '<p>Body</p>', 'fields' => '{"audience":"For farmers","points":[{"text":"Certified stock"}]}', 'cover_image' => 'assets/media/farm.png', 'cover_alt' => 'Nursery', 'cover_focus' => 'center', 'status' => 'published', 'sort_order' => 1, 'published_at' => '2026-01-01 00:00:00'],
            ['type' => 'project', 'title' => 'Estate', 'slug' => 'estate', 'category' => 'Plantation', 'excerpt' => 'A plantation.', 'body' => '<p>Body</p>', 'fields' => '{"status":"Operational"}', 'status' => 'published', 'published_at' => '2026-01-01 00:00:00'],
            ['type' => 'post', 'title' => 'Harvest news', 'slug' => 'harvest-news', 'category' => 'Company', 'excerpt' => 'A harvest update.', 'body' => '<p>News body</p>', 'status' => 'published', 'published_at' => '2026-02-01 00:00:00'],
            ['type' => 'post', 'title' => 'Draft news', 'slug' => 'draft-news', 'excerpt' => 'Not yet.', 'body' => '<p>x</p>', 'status' => 'draft', 'published_at' => null],
        ] as $row) {
            $db->table('content_items')->insert($row);
        }
        SiteData::reset();
    }

    protected function tearDown(): void
    {
        SiteData::reset();
        parent::tearDown();
    }

    public function testEveryBlockTypeHasAPartialAndEveryBlueprintUsesKnownTypes(): void
    {
        foreach (array_keys(BlockLibrary::types()) as $type) {
            $this->assertFileExists(APPPATH . 'Views/site/' . BlockLibrary::DESIGN . '/blocks/' . $type . '.php', $type);
        }
        foreach (BlockLibrary::blueprints() as $slug => $bp) {
            $blocks = $bp['blocks'];
            $ids = array_column($blocks, 'id');
            $this->assertSame(count($ids), count(array_unique($ids)), "Duplicate block ids on {$slug}");
            foreach ($blocks as $b) $this->assertTrue(BlockLibrary::has($b['type']), $b['type']);
        }
    }

    public function testPostedSectionsAreCleaned(): void
    {
        $blocks = PagesController::blocksFromInput([
            'b_1' => ['id' => 'Hero <x>', 'type' => 'page_header', 'hidden' => '1', 'data' => ['title' => '  About *us*  ', 'image' => ['src' => 'assets/media/about.jpg', 'alt' => 'Team', 'focus' => 'nowhere']]],
            'b_2' => ['id' => 'evil', 'type' => 'not_a_block', 'data' => []],
            'b_3' => ['id' => 'hero', 'type' => 'values', 'data' => ['items' => ['i0' => ['number' => '', 'title' => '', 'text' => ''], 'i1' => ['number' => '01', 'title' => 'Care', 'text' => 'We care.']]]],
        ]);
        $this->assertCount(2, $blocks);
        $this->assertSame('herox', $blocks[0]['id']);
        $this->assertTrue($blocks[0]['hidden']);
        $this->assertSame('About *us*', $blocks[0]['data']['title']);
        $this->assertSame('center', $blocks[0]['data']['image']['focus']);
        $this->assertSame('values', $blocks[1]['type']);
        $this->assertCount(1, $blocks[1]['data']['items'], 'Empty list items are dropped');
        $this->assertFalse($blocks[1]['hidden']);
    }

    public function testHelpersHighlightAndSanitise(): void
    {
        $this->assertSame("Rooted in care.<br>\n<em>Built for growth.</em>", nw_hl("Rooted in care.\n*Built for growth.*"));
        $this->assertSame('&lt;b&gt;', nw_hl('<b>'));
        $clean = nw_clean_html('<p onclick="x()">Hi <a href="javascript:alert(1)">x</a><script>bad()</script></p>');
        $this->assertStringNotContainsString('onclick', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
        $this->assertStringNotContainsString('<script', $clean);
    }

    public function testEveryCorePageRendersFromTheDatabase(): void
    {
        foreach (array_keys(BlockLibrary::blueprints()) as $slug) {
            $response = $this->get($slug === 'home' ? '/' : $slug);
            $response->assertStatus(200);
            $response->assertSee('nw-header');
        }
        $this->get('services')->assertSee('Seedlings');
        $this->get('projects')->assertSee('Estate');
        $news = $this->get('news');
        $news->assertSee('Harvest news');
        $news->assertDontSee('Draft news');
    }

    public function testHiddenSectionsAndEditedTextShowOnTheSite(): void
    {
        $blocks = BlockLibrary::blueprints()['about']['blocks'];
        $blocks[0]['data']['title'] = 'Our *edited* story';
        $blocks[1]['hidden'] = true;
        Database::connect('tests')->table('pages')->where('slug', 'about')->update(['blocks' => json_encode($blocks)]);
        $html = $this->get('about')->getBody();
        $this->assertStringContainsString('Our <em>edited</em> story', $html);
        $this->assertStringNotContainsString('id="' . $blocks[1]['id'] . '"', $html);
    }

    public function testDetailPagesAndMissingPages(): void
    {
        $this->get('services/seedlings')->assertSee('For farmers');
        $this->get('projects/estate')->assertSee('Operational');
        $this->get('news/harvest-news')->assertSee('News body');
        $this->get('news/draft-news')->assertStatus(404);
        $this->get('no-such-page')->assertStatus(404);
        $this->get('home')->assertRedirectTo(site_url('/'));
    }

    public function testStudioPageEditorOffersOnlyDesignBlocksAndSaves(): void
    {
        $id = Database::connect('tests')->table('pages')->where('slug', 'about')->get()->getRowArray()['id'];
        $editor = $this->withSession(['cms_user_id' => 1])->get('admin/pages/' . $id . '/edit');
        $editor->assertStatus(200);
        foreach (array_keys(BlockLibrary::types()) as $type) {
            $editor->assertSee('data-block-template="' . $type . '"');
        }
        $this->assertSame(count(BlockLibrary::types()), substr_count($editor->getBody(), 'data-block-template='));

        $this->csrf();
        $this->withSession(['cms_user_id' => 1])->post('admin/pages/save', [
            'id' => $id, 'title' => 'About', 'slug' => 'about', 'status' => 'published', 'seo_title' => '', 'seo_description' => '',
            'blocks' => ['b_new' => ['id' => 'about-header', 'type' => 'page_header', 'hidden' => '0', 'data' => ['eyebrow' => 'Who we are', 'title' => 'Saved from *Studio*', 'intro' => 'Intro']]],
        ])->assertRedirect();
        $saved = json_decode(Database::connect('tests')->table('pages')->where('id', $id)->get()->getRowArray()['blocks'], true);
        $this->assertCount(1, $saved);
        $this->assertSame('Saved from *Studio*', $saved[0]['data']['title']);
        SiteData::reset();
        $this->assertStringContainsString('Saved from <em>Studio</em>', $this->get('about')->getBody());
    }

    public function testSettingsAndNavigationAreEditable(): void
    {
        $this->withSession(['cms_user_id' => 1])->get('admin/settings/layout')->assertStatus(200);
        $this->withSession(['cms_user_id' => 1])->get('admin/navigation')->assertStatus(200);
        $this->csrf();
        $this->withSession(['cms_user_id' => 1])->post('admin/navigation', ['data' => [
            'header' => ['i0' => ['label' => 'Our farms', 'url' => '/about']],
            'button' => ['label' => 'Talk to us', 'url' => '/contact'],
            'footer' => [],
        ]])->assertRedirect();
        SiteData::reset();
        $page = $this->get('about');
        $page->assertSee('Our farms');
        $page->assertSee('Talk to us');
    }

    public function testCollectionItemSavesTypeFields(): void
    {
        $this->withSession(['cms_user_id' => 1])->get('admin/content/new?type=project')->assertStatus(200);
        $this->csrf();
        $this->withSession(['cms_user_id' => 1])->post('admin/content/save', [
            'type' => 'project', 'title' => 'New mill', 'slug' => 'new-mill', 'status' => 'published', 'category' => 'Processing', 'sort_order' => '2',
            'excerpt' => 'A new mill.', 'body' => '<p onclick="x">Mill</p>', 'cover' => ['src' => 'assets/media/farm.png', 'alt' => 'Mill', 'focus' => 'top'],
            'fields' => ['project' => ['status' => 'In progress', 'location' => 'Ogun', 'highlights' => ['i0' => ['text' => '20 t/h']], 'gallery' => []], 'service' => ['audience' => 'ignored']],
        ])->assertRedirect();
        $row = Database::connect('tests')->table('content_items')->where('slug', 'new-mill')->get()->getRowArray();
        $this->assertSame('top', $row['cover_focus']);
        $this->assertStringNotContainsString('onclick', $row['body']);
        $fields = json_decode($row['fields'], true);
        $this->assertSame('Ogun', $fields['location']);
        $this->assertArrayNotHasKey('audience', $fields);
        SiteData::reset();
        $this->get('projects/new-mill')->assertSee('20 t/h');
    }

    public function testContactFormStoresAndRoutesEnquiries(): void
    {
        $blocks = BlockLibrary::blueprints()['contact']['blocks'];
        foreach ($blocks as &$b) {
            if ($b['type'] === 'contact_form') {
                $b['data']['consent'] = 'I agree to the privacy notice.';
                $b['data']['topics'][1]['route_to'] = 'seedlings@example.test';
                $topic = $b['data']['topics'][1]['label'];
                $blockId = $b['id'];
            }
        }
        unset($b);
        Database::connect('tests')->table('pages')->where('slug', 'contact')->update(['blocks' => json_encode($blocks)]);
        $base = ['return_to' => '/contact', 'page' => 'contact', 'block' => $blockId, 'subject' => $topic, 'name' => 'Ada Test', 'email' => 'ada@example.test', 'message' => 'Please send a price list.', 'website' => ''];

        $this->csrf();
        $this->withSession([])->post('contact', $base)->assertSessionHas('contact_error');
        $this->assertSame(0, Database::connect('tests')->table('inquiries')->countAllResults(), 'Consent is required when its text is set');

        $this->csrf();
        $this->withSession([])->post('contact', $base + ['consent' => '1'])->assertSessionHas('contact_sent');
        $row = Database::connect('tests')->table('inquiries')->get()->getRowArray();
        $this->assertSame('seedlings@example.test', $row['routed_to']);
        $this->assertSame($topic, $row['subject']);
        $this->assertNotEmpty($row['consent_at']);

        $this->csrf();
        $this->withSession([])->post('contact', ['website' => 'http://spam.test', 'consent' => '1'] + $base)->assertSessionHas('contact_sent');
        $this->assertSame(1, Database::connect('tests')->table('inquiries')->countAllResults(), 'Honeypot submissions are not stored');
    }

    private function csrf(): void
    {
        $_COOKIE['csrf_cookie_name'] = csrf_hash();
        $this->withHeaders(['X-CSRF-TOKEN' => csrf_hash()]);
    }
}
