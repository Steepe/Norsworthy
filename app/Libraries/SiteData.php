<?php

namespace App\Libraries;

use App\Models\ContentModel;
use App\Models\SettingModel;

/**
 * Read-side access to settings, navigation and collections for the public site.
 * Results are memoised for the length of one request.
 */
class SiteData
{
    private static array $settings = [];
    private static array $items = [];

    public static function reset(): void
    {
        self::$settings = [];
        self::$items = [];
    }

    /** One settings tab, merged over its defaults. */
    public static function settings(string $tab): array
    {
        if (! isset(self::$settings[$tab])) {
            $defaults = $tab === 'navigation' ? SettingsSchema::navigation()['defaults'] : (SettingsSchema::tabs()[$tab]['defaults'] ?? []);
            self::$settings[$tab] = array_replace($defaults, self::stored($tab));
        }
        return self::$settings[$tab];
    }

    public static function setting(string $tab, string $key, $fallback = null)
    {
        return self::settings($tab)[$key] ?? $fallback;
    }

    public static function navigation(): array
    {
        return self::settings('navigation');
    }

    private static function stored(string $key): array
    {
        try {
            $row = (new SettingModel())->where('key', $key)->first();
        } catch (\Throwable $e) {
            return [];
        }
        $value = $row ? json_decode((string) $row['value'], true) : null;
        return is_array($value) ? $value : [];
    }

    /** Published items of a collection, in Studio order, decorated for the views. */
    public static function items(string $type): array
    {
        if (! isset(self::$items[$type])) {
            try {
                $rows = (new ContentModel())->where(['type' => $type, 'status' => 'published'])
                    ->orderBy('sort_order', 'ASC')->orderBy('published_at', 'DESC')->orderBy('id', 'DESC')->findAll();
            } catch (\Throwable $e) {
                $rows = [];
            }
            self::$items[$type] = array_map([self::class, 'decorate'], $rows);
        }
        return self::$items[$type];
    }

    public static function item(string $type, string $slug): ?array
    {
        foreach (self::items($type) as $item) {
            if ($item['slug'] === $slug) return $item;
        }
        return null;
    }

    public static function decorate(array $row): array
    {
        $schema = SettingsSchema::collectionFields()[$row['type']] ?? [];
        $fields = json_decode((string) ($row['fields'] ?? ''), true);
        $fields = is_array($fields) ? $fields : [];
        foreach ($schema as $field) {
            if (! array_key_exists($field['key'], $fields)) $fields[$field['key']] = Fields::blank($field);
        }
        $path = BlockLibrary::COLLECTIONS[$row['type']]['path'] ?? 'news';
        $row['fields'] = $fields;
        $row['url'] = '/' . $path . '/' . $row['slug'];
        $row['image'] = ['src' => (string) ($row['cover_image'] ?? ''), 'alt' => (string) ($row['cover_alt'] ?? ''), 'focus' => (string) (($row['cover_focus'] ?? '') ?: 'center')];
        $row['category'] = (string) ($row['category'] ?? '');
        $row['date'] = $row['published_at'] ? date('d M Y', strtotime($row['published_at'])) : '';
        return $row;
    }
}
