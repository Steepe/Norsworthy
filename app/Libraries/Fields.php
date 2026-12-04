<?php

namespace App\Libraries;

/**
 * Turns posted Studio form data into clean values for a field schema
 * (used by blocks, settings, navigation and collection fields).
 */
class Fields
{
    public static function normalize(array $fields, $input): array
    {
        $input = is_array($input) ? $input : [];
        $out = [];
        foreach ($fields as $field) {
            $out[$field['key']] = self::value($field, $input[$field['key']] ?? null);
        }
        return $out;
    }

    public static function value(array $field, $raw)
    {
        switch ($field['type']) {
            case 'toggle':
                return in_array($raw, ['1', 1, true, 'on'], true);
            case 'number':
                $n = is_numeric($raw) ? (float) $raw : (float) ($field['min'] ?? 0);
                if (isset($field['min'])) $n = max((float) $field['min'], $n);
                if (isset($field['max'])) $n = min((float) $field['max'], $n);
                return (($field['step'] ?? 1) == (int) ($field['step'] ?? 1)) ? (int) round($n) : $n;
            case 'link':
                $raw = is_array($raw) ? $raw : [];
                return ['label' => self::text($raw['label'] ?? '', true), 'url' => self::text($raw['url'] ?? '')];
            case 'image':
                $raw = is_array($raw) ? $raw : [];
                $focus = (string) ($raw['focus'] ?? 'center');
                return [
                    'src' => self::text($raw['src'] ?? ''),
                    'alt' => self::text($raw['alt'] ?? ''),
                    'focus' => array_key_exists($focus, BlockLibrary::IMAGE_FOCUS) ? $focus : 'center',
                ];
            case 'list':
                $items = [];
                foreach (is_array($raw) ? $raw : [] as $item) {
                    $clean = self::normalize($field['fields'], $item);
                    if (! self::isEmpty($clean)) {
                        $items[] = $clean;
                    }
                }
                return $items;
            case 'select':
                $raw = (string) $raw;
                return array_key_exists($raw, $field['options'] ?? []) ? $raw : (string) array_key_first($field['options'] ?? ['' => '']);
            case 'email':
                $raw = trim((string) $raw);
                return filter_var($raw, FILTER_VALIDATE_EMAIL) ? strtolower($raw) : '';
            case 'textarea':
            case 'heading':
            case 'html':
                return self::text($raw, true);
            default:
                return self::text($raw);
        }
    }

    private static function text($raw, bool $multiline = false): string
    {
        $value = str_replace("\r\n", "\n", (string) (is_scalar($raw) ? $raw : ''));
        return $multiline ? trim($value) : trim(preg_replace('/\s+/u', ' ', $value));
    }

    private static function isEmpty(array $values): bool
    {
        foreach ($values as $value) {
            if (is_bool($value) || is_int($value) || is_float($value)) continue;
            if (is_array($value)) {
                if (isset($value['src']) || isset($value['label'])) {
                    if (($value['src'] ?? '') !== '' || ($value['label'] ?? '') !== '' || ($value['url'] ?? '') !== '' || ($value['alt'] ?? '') !== '') return false;
                    continue;
                }
                if ($value !== []) return false;
                continue;
            }
            if ($value !== '') return false;
        }
        return true;
    }

    /** Empty value of the right shape for a field (used when a value is missing). */
    public static function blank(array $field)
    {
        return match ($field['type']) {
            'toggle' => false,
            'number' => $field['min'] ?? 0,
            'link' => ['label' => '', 'url' => ''],
            'image' => ['src' => '', 'alt' => '', 'focus' => 'center'],
            'list' => [],
            default => '',
        };
    }

    /** Every image value inside a data tree (for the SEO checklist). */
    public static function images(array $fields, array $data): array
    {
        $found = [];
        foreach ($fields as $field) {
            $value = $data[$field['key']] ?? null;
            if ($field['type'] === 'image' && is_array($value) && ($value['src'] ?? '') !== '') {
                $found[] = $value;
            } elseif ($field['type'] === 'list' && is_array($value)) {
                foreach ($value as $item) {
                    $found = array_merge($found, self::images($field['fields'], is_array($item) ? $item : []));
                }
            }
        }
        return $found;
    }
}
