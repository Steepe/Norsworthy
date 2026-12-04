<?php

namespace App\Libraries;

/** Plain-language search & accessibility checks shown beside the Studio editors. */
class SeoChecklist
{
    /** @return list<array{ok: bool, text: string}> */
    public static function forPage(array $page, array $blocks): array
    {
        $title = trim((string) ($page['seo_title'] ?? '')) ?: trim((string) ($page['title'] ?? ''));
        $desc = trim((string) ($page['seo_description'] ?? ''));
        $visible = array_values(array_filter($blocks, static fn ($b) => empty($b['hidden'])));
        $first = $visible[0]['type'] ?? '';
        $images = [];
        foreach ($visible as $b) {
            $def = BlockLibrary::type($b['type']);
            $images = array_merge($images, Fields::images($def['fields'] ?? [], BlockLibrary::withDefaults($b['type'], $b['data'] ?? [])));
        }
        $missingAlt = count(array_filter($images, static fn ($i) => trim((string) ($i['alt'] ?? '')) === ''));
        $h1 = count(array_filter($visible, static fn ($b) => in_array($b['type'], ['home_hero', 'page_header'], true)));

        return [
            self::check($title !== '' && mb_strlen($title) <= 60, $title === '' ? 'Add a search title.' : (mb_strlen($title) <= 60 ? 'Search title is a good length (' . mb_strlen($title) . ' characters).' : 'Search title is long (' . mb_strlen($title) . ' characters). Aim for 60 or fewer.')),
            self::check(mb_strlen($desc) >= 50 && mb_strlen($desc) <= 160, $desc === '' ? 'Add a search description (50–160 characters).' : 'Search description is ' . mb_strlen($desc) . ' characters' . (mb_strlen($desc) >= 50 && mb_strlen($desc) <= 160 ? '.' : ' — aim for 50–160.')),
            self::check($h1 === 1 && in_array($first, ['home_hero', 'page_header'], true), $h1 === 0 ? 'Start the page with a Page header (or Home hero) so it has one main heading.' : ($h1 > 1 ? 'The page has ' . $h1 . ' main headings. Keep one Page header or Home hero.' : (in_array($first, ['home_hero', 'page_header'], true) ? 'The page has one main heading at the top.' : 'Move the Page header to the top of the page.'))),
            self::check($missingAlt === 0, $missingAlt === 0 ? 'Every image has a description.' : $missingAlt . ' image' . ($missingAlt === 1 ? ' needs' : 's need') . ' a description.'),
            self::check(preg_match('/^[a-z0-9-]{1,60}$/', (string) ($page['slug'] ?? '')) === 1, 'The address is short, lower-case and uses hyphens.'),
            self::check(($page['status'] ?? '') === 'published', ($page['status'] ?? '') === 'published' ? 'The page is published.' : 'The page is a draft — visitors cannot see it yet.'),
        ];
    }

    public static function forItem(array $item): array
    {
        $title = trim((string) ($item['seo_title'] ?? '')) ?: trim((string) ($item['title'] ?? ''));
        $desc = trim((string) ($item['seo_description'] ?? '')) ?: trim((string) ($item['excerpt'] ?? ''));
        return [
            self::check($title !== '' && mb_strlen($title) <= 60, $title === '' ? 'Add a title.' : 'Search title: ' . mb_strlen($title) . ' characters' . (mb_strlen($title) <= 60 ? '.' : ' — aim for 60 or fewer.')),
            self::check(mb_strlen($desc) >= 50 && mb_strlen($desc) <= 160, $desc === '' ? 'Add a summary or search description.' : 'Search description: ' . mb_strlen($desc) . ' characters' . (mb_strlen($desc) >= 50 && mb_strlen($desc) <= 160 ? '.' : ' — aim for 50–160.')),
            self::check(trim((string) ($item['cover_image'] ?? '')) !== '', 'Add a cover photo — it is used on cards and the page header.'),
            self::check(trim((string) ($item['cover_alt'] ?? '')) !== '', 'Describe the cover photo.'),
            self::check(($item['status'] ?? '') === 'published', ($item['status'] ?? '') === 'published' ? 'Published.' : 'Draft — visitors cannot see it yet.'),
        ];
    }

    private static function check(bool $ok, string $text): array
    {
        return ['ok' => $ok, 'text' => $text];
    }
}
