<?php

namespace App\Database\Migrations;

use App\Libraries\BlockLibrary;
use App\Libraries\SettingsSchema;
use CodeIgniter\Database\Migration;

/**
 * Puts the Norsworthy design onto the site:
 * - backs up pages, content items and settings to writable/backups/
 * - gives each core page the design's block sequence (stable block ids, defaults merged)
 * - fills the services/projects/news collections with the design's fields
 * - stores Settings tabs and Navigation with the design's copy
 * down() restores the backup.
 */
class SeedNorsworthyDesign extends Migration
{
    public const BACKUP = 'backups/2026-12-04-before-norsworthy-design.json';

    public function up()
    {
        $now = date('Y-m-d H:i:s');
        $dir = WRITEPATH . 'backups';
        if (! is_dir($dir)) mkdir($dir, 0755, true);
        $backup = [
            'created_at' => $now,
            'pages' => $this->db->table('pages')->get()->getResultArray(),
            'content_items' => $this->db->table('content_items')->get()->getResultArray(),
            'settings' => $this->db->table('settings')->get()->getResultArray(),
            'created_pages' => [], 'created_items' => [], 'created_settings' => [],
        ];

        // 1. Core pages
        foreach (BlockLibrary::blueprints() as $slug => $blueprint) {
            $blocks = json_encode($blueprint['blocks'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $header = $blueprint['blocks'][0]['type'] === 'page_header' ? $blueprint['blocks'][0]['data'] : null;
            $existing = $this->db->table('pages')->where('slug', $slug)->get()->getRowArray();
            if ($existing) {
                $update = ['blocks' => $blocks, 'updated_at' => $now];
                if (($existing['seo_description'] ?? '') === '' && $header) $update['seo_description'] = $header['intro'];
                $this->db->table('pages')->where('id', $existing['id'])->update($update);
            } else {
                $this->db->table('pages')->insert([
                    'title' => $blueprint['title'], 'slug' => $slug, 'excerpt' => $header['intro'] ?? '', 'body' => '',
                    'blocks' => $blocks, 'status' => 'published', 'published_at' => $now, 'created_at' => $now, 'updated_at' => $now,
                    'seo_title' => '', 'seo_description' => $header['intro'] ?? '',
                ]);
                $backup['created_pages'][] = $slug;
            }
        }

        // 2. Collections
        foreach ($this->items() as $item) {
            $slug = $item['slug'];
            $row = $this->db->table('content_items')->where('slug', $slug)->get()->getRowArray();
            $cover = 'assets/media/' . $item['image'];
            $data = [
                'type' => $item['type'], 'category' => $item['category'], 'sort_order' => $item['sort'],
                'cover_alt' => $item['alt'], 'cover_focus' => 'center',
                'fields' => json_encode($item['fields'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            ];
            if (! $row) {
                $this->db->table('content_items')->insert($data + [
                    'title' => $item['title'], 'slug' => $slug, 'excerpt' => $item['excerpt'], 'body' => $item['body'], 'cover_image' => $cover,
                    'status' => 'published', 'is_featured' => 0, 'published_at' => $item['date'] ?? $now, 'created_at' => $now, 'updated_at' => $now,
                ]);
                $backup['created_items'][] = $slug;
                continue;
            }
            $update = ['updated_at' => $now];
            if (($row['category'] ?? '') === '') $update['category'] = $data['category'];
            if ((int) ($row['sort_order'] ?? 0) === 0) $update['sort_order'] = $data['sort_order'];
            if (($row['cover_alt'] ?? '') === '') $update['cover_alt'] = $data['cover_alt'];
            if (($row['cover_focus'] ?? '') === '') $update['cover_focus'] = 'center';
            if (($row['fields'] ?? '') === '' || $row['fields'] === null) $update['fields'] = $data['fields'];
            if (str_starts_with((string) $row['cover_image'], 'assets/images/')) $update['cover_image'] = 'assets/media/' . substr($row['cover_image'], strlen('assets/images/'));
            if ($this->isStarterCopy($row, $item)) {
                $update += ['title' => $item['title'], 'excerpt' => $item['excerpt'], 'body' => $item['body']];
                if (isset($item['date'])) $update['published_at'] = $item['date'];
            }
            $this->db->table('content_items')->where('id', $row['id'])->update($update);
        }
        // Any other item still pointing at the old image folder
        foreach ($this->db->table('content_items')->like('cover_image', 'assets/images/', 'after')->get()->getResultArray() as $row) {
            $this->db->table('content_items')->where('id', $row['id'])->update(['cover_image' => 'assets/media/' . substr($row['cover_image'], strlen('assets/images/'))]);
        }
        foreach ($this->db->table('pages')->like('hero_image', 'assets/images/', 'after')->get()->getResultArray() as $row) {
            $this->db->table('pages')->where('id', $row['id'])->update(['hero_image' => 'assets/media/' . substr($row['hero_image'], strlen('assets/images/'))]);
        }

        // 3. Settings and navigation
        $tabs = SettingsSchema::tabs();
        $settings = array_map(static fn ($tab) => $tab['defaults'], $tabs) + ['navigation' => SettingsSchema::navigation()['defaults']];
        foreach ($settings as $key => $value) {
            if (! $this->db->table('settings')->where('key', $key)->countAllResults()) {
                $this->db->table('settings')->insert(['key' => $key, 'value' => json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 'created_at' => $now, 'updated_at' => $now]);
                $backup['created_settings'][] = $key;
            }
        }

        file_put_contents(WRITEPATH . self::BACKUP, json_encode($backup, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        @copy(WRITEPATH . self::BACKUP, $dir . '/' . date('Y-m-d-His') . '-before-norsworthy-design.json');
    }

    public function down()
    {
        $file = WRITEPATH . self::BACKUP;
        if (! is_file($file)) {
            return;
        }
        $backup = json_decode((string) file_get_contents($file), true);
        if (! is_array($backup)) {
            return;
        }
        if ($backup['created_pages']) $this->db->table('pages')->whereIn('slug', $backup['created_pages'])->delete();
        if ($backup['created_items']) $this->db->table('content_items')->whereIn('slug', $backup['created_items'])->delete();
        if ($backup['created_settings']) $this->db->table('settings')->whereIn('key', $backup['created_settings'])->delete();
        foreach (['pages', 'content_items', 'settings'] as $table) {
            foreach ($backup[$table] as $row) {
                $id = $row['id'];
                unset($row['id']);
                $this->db->table($table)->where('id', $id)->update($row);
            }
        }
    }

    /** Has the item still got the starter copy written before the redesign (rather than an editor's own text)? */
    private function isStarterCopy(array $row, array $item): bool
    {
        $body = (string) $row['body'];
        if (preg_match('#<h2>(What we offer|Project highlights|Our processing services|Who it’s for)</h2>#u', $body)) return true;
        $plain = trim(html_entity_decode(strip_tags($body)));
        foreach ($item['starts'] as $start) {
            if (str_starts_with($plain, $start)) return true;
        }
        return false;
    }

    private function items(): array
    {
        $p = static fn (array $paras): string => implode('', array_map(static fn ($t) => '<p>' . $t . '</p>', $paras));
        $list = static fn (array $texts): array => array_map(static fn ($t) => ['text' => $t], $texts);
        $gallery = static fn (array $files): array => array_map(static fn ($f) => ['image' => ['src' => 'assets/media/' . $f[0], 'alt' => $f[1], 'focus' => 'center']], $files);

        return [
            ['type' => 'service', 'slug' => 'processing-of-crude-palm-oil', 'sort' => 1, 'category' => '', 'title' => 'Crude palm oil', 'image' => 'BRZ_2919.jpg', 'alt' => 'Fresh palm fruit bunches ready for processing',
                'excerpt' => 'Careful fruit handling, efficient extraction and rigorous quality control from our own mill.',
                'body' => $p(['Our processing combines careful fruit handling, efficient extraction and rigorous quality controls. Fruit from our estates is processed quickly to protect oil quality, and every batch is checked before dispatch so buyers receive consistent product, delivery after delivery.']),
                'starts' => ['Norsworthy Farms transforms fresh palm fruit', 'Norsworthy Farms offers comprehensive CPO', 'Our processing combines careful fruit handling'],
                'fields' => ['audience' => 'For refiners & food manufacturers', 'lead' => 'Norsworthy Farms transforms fresh palm fruit into dependable, high-quality crude palm oil — processed promptly at our own mill.',
                    'points' => $list(['Fruit sterilisation and threshing', 'Efficient oil extraction', 'Clarification and quality assurance', 'Responsible by-product utilisation']),
                    'for_who' => $list(['Edible oil refiners', 'Food manufacturers', 'Traders & distributors']), 'cta' => 'Request a quote', 'topic' => 'Bulk palm oil']],
            ['type' => 'service', 'slug' => 'cultivation-of-high-breed-oil-palm-seedlings', 'sort' => 2, 'category' => '', 'title' => 'High-breed seedlings', 'image' => 'farm.png', 'alt' => 'Oil palm seedlings in the Norsworthy nursery',
                'excerpt' => 'Premium seedlings raised for yield, disease resistance and early maturity.',
                'body' => $p(['Every planting decision lasts decades. Our nursery raises high-breed seedlings under close supervision, so farmers and estates start with stock selected for productivity and resilience — and with practical advice on planting and early care.']),
                'starts' => ['We supply premium oil palm seedlings', 'Every planting decision lasts decades'],
                'fields' => ['audience' => 'For farmers & estates', 'lead' => 'We supply premium oil palm seedlings cultivated with advanced agricultural techniques and current research.',
                    'points' => $list(['High yield potential', 'Disease resistance', 'Early maturity', 'Adaptability across suitable growing conditions']),
                    'for_who' => $list(['Estates', 'Smallholders & cooperatives', 'Government & development programmes']), 'cta' => 'Order seedlings', 'topic' => 'Seedlings']],
            ['type' => 'service', 'slug' => 'technical-palm-oil', 'sort' => 3, 'category' => '', 'title' => 'Technical palm oil', 'image' => 'palm_oil.jpg', 'alt' => 'Technical-grade palm oil',
                'excerpt' => 'Consistent technical-grade oil for soap, oleochemical and industrial partners.',
                'body' => $p(['Industrial buyers need predictable supply. We agree volumes and schedules up front, keep quality consistent from one delivery to the next and keep partners informed at every step.']),
                'starts' => ['Our technical palm oil gives industrial partners', 'Our Technical Palm Oil service provides', 'Industrial buyers need predictable supply'],
                'fields' => ['audience' => 'For industry', 'lead' => 'Our technical palm oil gives industrial partners dependable quality, delivered with an emphasis on consistency and responsible production.',
                    'points' => $list(['Consistent technical grade', 'Bulk supply on contract', 'Reliable delivery scheduling', 'Responsible production']),
                    'for_who' => $list(['Soap manufacturers', 'Oleochemical producers', 'Industrial users']), 'cta' => 'Discuss supply', 'topic' => 'Bulk palm oil']],

            ['type' => 'project', 'slug' => 'palm-oil-mill', 'sort' => 1, 'category' => 'Processing', 'title' => 'Commissioning the Norsworthy palm oil mill', 'image' => 'banner1.jpg', 'alt' => 'The Norsworthy palm oil mill',
                'excerpt' => 'A purpose-built facility bringing sterilisation, extraction and quality control under one roof.',
                'body' => $p(['Owning the processing step lets us control quality from the moment fruit is harvested. The Norsworthy mill brings sterilisation, threshing, extraction and clarification together in a single, purpose-built facility close to our estates.', 'Shorter time between harvest and processing protects oil quality. On-site quality checks mean every batch is tested before it leaves, and our team was trained alongside commissioning engineers to run and maintain the plant.', 'The mill also lets us make responsible use of by-products, and gives partner growers in the area a dependable local outlet for their fruit.']),
                'starts' => ['Owning the processing step'],
                'fields' => ['status' => 'Operational', 'location' => 'Nigeria', 'highlights' => $list(['Integrated sterilisation, threshing and extraction line', 'On-site quality assurance for every batch', 'Local team trained to operate and maintain the plant']),
                    'gallery' => $gallery([['banner1.jpg', 'Mill processing line'], ['BRZ_2919.jpg', 'Fresh fruit bunches arriving at the mill'], ['palm_oil.jpg', 'Finished palm oil']])]],
            ['type' => 'project', 'slug' => 'seedling-nursery', 'sort' => 2, 'category' => 'Nursery', 'title' => 'Expanding high-breed seedling capacity', 'image' => 'farm.png', 'alt' => 'Rows of seedlings in the nursery',
                'excerpt' => 'Growing our nursery to meet demand from estates, smallholders and development programmes.',
                'body' => $p(['Demand for quality planting material is growing. We are expanding our nursery so more farmers can start new blocks with high-breed seedlings selected for yield and resilience.', 'The expansion adds nursery space, irrigation and handling capacity, along with the staff to care for seedlings through every stage until they are ready to plant.']),
                'starts' => ['Demand for quality planting material'],
                'fields' => ['status' => 'In progress', 'location' => 'Nigeria', 'highlights' => $list(['Additional nursery beds and irrigation', 'Supply for estates, smallholders and programmes', 'Planting advice for every customer']),
                    'gallery' => $gallery([['farm.png', 'Seedlings in nursery bags'], ['palm-plantation.jpg', 'Young plantation'], ['about.jpg', 'Nursery team at work']])]],
            ['type' => 'project', 'slug' => 'plantation-block', 'sort' => 3, 'category' => 'Estate', 'title' => 'Developing a new managed plantation block', 'image' => 'palm-plantation.jpg', 'alt' => 'A newly planted plantation block',
                'excerpt' => 'Careful land preparation and planting to secure long-term fruit supply for the mill.',
                'body' => $p(['A dependable mill needs dependable fruit. We are developing a new managed plantation block planted with our own high-breed seedlings.', 'The work is planned to protect soil and water, and creates local jobs in land preparation, planting and estate maintenance.']),
                'starts' => ['A dependable mill needs dependable fruit'],
                'fields' => ['status' => 'In progress', 'location' => 'Nigeria', 'highlights' => $list(['Planted with Norsworthy high-breed seedlings', 'Soil and water protection built into planning', 'Local employment across the planting cycle']),
                    'gallery' => $gallery([['palm-plantation.jpg', 'Plantation rows'], ['banner2.jpg', 'Harvested fruit bunches'], ['farm.png', 'Seedlings ready for planting']])]],

            ['type' => 'post', 'slug' => 'growing-value-responsibly', 'sort' => 0, 'category' => 'Company', 'title' => 'Growing value responsibly', 'image' => 'palm-plantation.jpg', 'alt' => 'Oil palm plantation', 'date' => '2026-11-12 09:00:00',
                'excerpt' => 'How our integrated approach supports quality palm products and lasting partnerships.',
                'body' => $p(['At Norsworthy Farms, we believe successful agriculture balances productivity with care for land, people and the customers who depend on us.', 'Managing the nursery, estate and mill ourselves means we can make decisions with the whole value chain in view — from which seedlings to plant to how quickly fruit reaches the mill.', 'That integrated approach is what lets us offer buyers consistent quality, farmers dependable planting material and partners a clear picture of how we operate.']),
                'starts' => ['At Norsworthy Farms, we believe successful agriculture'], 'fields' => []],
            ['type' => 'post', 'slug' => 'quality-control-routine', 'sort' => 0, 'category' => 'Operations', 'title' => 'Inside our quality-control routine', 'image' => 'BRZ_2919.jpg', 'alt' => 'Palm fruit being checked at the mill', 'date' => '2026-10-28 09:00:00',
                'excerpt' => 'The checks every batch passes between fresh fruit and finished oil.',
                'body' => $p(['Quality starts in the field. Fruit is harvested at the right stage of ripeness and moved to the mill quickly to protect the oil it contains.', 'At the mill, each stage — sterilisation, threshing, extraction and clarification — is monitored, and finished oil is checked before dispatch.', 'Buyers can request specification sheets and certificates of analysis for their deliveries.']),
                'starts' => ['Quality starts in the field'], 'fields' => []],
            ['type' => 'post', 'slug' => 'choosing-the-right-seedling', 'sort' => 0, 'category' => 'Nursery', 'title' => 'Choosing the right seedling', 'image' => 'farm.png', 'alt' => 'Oil palm seedlings', 'date' => '2026-10-03 09:00:00',
                'excerpt' => 'What farmers should ask before planting a new block.',
                'body' => $p(['An oil palm planted today will be productive for decades, so the seedling you choose matters.', 'Ask about the seedling’s origin and breeding, how it was raised in the nursery and what support is available at planting time.', 'Our team is happy to talk through your site and plans before you order.']),
                'starts' => ['An oil palm planted today'], 'fields' => []],
            ['type' => 'post', 'slug' => 'mill-commissioned', 'sort' => 0, 'category' => 'Company', 'title' => 'Norsworthy palm oil mill begins operations', 'image' => 'banner1.jpg', 'alt' => 'The Norsworthy palm oil mill', 'date' => '2026-09-14 09:00:00',
                'excerpt' => 'Our new mill brings processing and quality control closer to our estates.',
                'body' => $p(['Norsworthy Farms has begun operations at its palm oil mill, bringing processing and quality control under one roof.', 'The mill strengthens our ability to supply crude and technical palm oil with consistent quality to customers across Nigeria.']),
                'starts' => ['Norsworthy Farms has begun operations'], 'fields' => []],
            // Older articles kept from the previous site get a category so the news filters work.
            ['type' => 'post', 'slug' => 'quality-planting-material', 'sort' => 0, 'category' => 'Nursery', 'title' => 'The case for quality planting material', 'image' => 'farm.png', 'alt' => 'Seedlings in the nursery', 'date' => '2026-08-20 09:00:00',
                'excerpt' => 'Why strong harvests begin in the nursery, long before the first bunch is cut.',
                'body' => $p(['Every productive oil-palm estate starts with carefully selected seedlings. We explain what growers should look for when planning a new block.']),
                'starts' => ['Every productive oil-palm estate starts'], 'fields' => []],
            ['type' => 'post', 'slug' => 'fresh-fruit-to-supply', 'sort' => 0, 'category' => 'Operations', 'title' => 'From fresh fruit bunch to dependable supply', 'image' => 'BRZ_2919.jpg', 'alt' => 'Fresh fruit bunches', 'date' => '2026-08-05 09:00:00',
                'excerpt' => 'A close look at the care and timing behind consistent crude palm oil.',
                'body' => $p(['Harvest timing, transport and careful processing all shape the quality of crude palm oil. Our integrated model keeps those steps close together.']),
                'starts' => ['Harvest timing, transport and careful processing'], 'fields' => []],
        ];
    }
}
