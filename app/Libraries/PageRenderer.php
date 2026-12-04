<?php

namespace App\Libraries;

/**
 * Renders a page's stored blocks with the design's partial views.
 */
class PageRenderer
{
    /** Decode a page's blocks, falling back to legacy fields for pages made before blocks existed. */
    public static function blocks(array $page): array
    {
        $blocks = json_decode((string) ($page['blocks'] ?? ''), true);
        if (! is_array($blocks) || $blocks === []) {
            return BlockLibrary::fromLegacyPage($page);
        }
        return array_values(array_filter($blocks, static fn ($b) => is_array($b) && BlockLibrary::has((string) ($b['type'] ?? ''))));
    }

    public static function render(array $page, array $blocks): string
    {
        helper('site');
        $html = '';
        foreach ($blocks as $block) {
            if (! empty($block['hidden'])) continue;
            $type = (string) $block['type'];
            $def = BlockLibrary::type($type);
            $data = BlockLibrary::withDefaults($type, is_array($block['data'] ?? null) ? $block['data'] : []);
            $items = isset($def['source']) ? SiteData::items($def['source']) : [];
            $html .= view('site/' . BlockLibrary::DESIGN . '/blocks/' . $type, [
                'b' => $data, 'block' => ['id' => (string) ($block['id'] ?? $type)] + $block, 'items' => $items, 'page' => $page,
            ], ['saveData' => false]) . "\n";
        }
        return $html;
    }

    /** True when the page opens with a dark photo section, so the header starts transparent. */
    public static function startsDark(array $blocks): bool
    {
        foreach ($blocks as $block) {
            if (! empty($block['hidden'])) continue;
            return in_array($block['type'], ['home_hero', 'page_header'], true);
        }
        return false;
    }

    public static function has(array $blocks, string $type): bool
    {
        foreach ($blocks as $block) {
            if (empty($block['hidden']) && $block['type'] === $type) return true;
        }
        return false;
    }

    /** First visible block of a type, merged with defaults. */
    public static function find(array $blocks, string $type, ?string $id = null): ?array
    {
        foreach ($blocks as $block) {
            if ($block['type'] === $type && ($id === null || ($block['id'] ?? '') === $id)) {
                return BlockLibrary::withDefaults($type, is_array($block['data'] ?? null) ? $block['data'] : []);
            }
        }
        return null;
    }

    /** The first image path used by a page's visible sections (for Studio thumbnails). */
    public static function firstImage(array $page): string
    {
        foreach (self::blocks($page) as $b) {
            if (! empty($b['hidden'])) continue;
            $def = BlockLibrary::type($b['type']);
            $images = Fields::images($def['fields'] ?? [], BlockLibrary::withDefaults($b['type'], $b['data'] ?? []));
            if ($images) return (string) $images[0]['src'];
        }
        return '';
    }
}
