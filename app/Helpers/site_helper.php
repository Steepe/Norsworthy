<?php

use App\Libraries\SiteData;

if (! function_exists('nw_hl')) {
    /** Escape a heading, turn *words* into the design's highlight and new lines into <br>. */
    function nw_hl(?string $text): string
    {
        $html = esc((string) $text);
        $html = preg_replace('/\*(.+?)\*/su', '<em>$1</em>', $html);
        return nl2br($html, false);
    }
}

if (! function_exists('nw_lines')) {
    /** Heading split into lines (each line keeps its *highlight*). */
    function nw_lines(?string $text): array
    {
        return array_values(array_filter(array_map('trim', explode("\n", (string) $text)), static fn ($l) => $l !== ''));
    }
}

if (! function_exists('nw_url')) {
    /** Resolve a link typed in Studio: /page, page, full URLs, mailto:, tel: and #anchors. */
    function nw_url(?string $url): string
    {
        $url = trim((string) $url);
        if ($url === '') return '#';
        if (preg_match('#^(https?:)?//|^(mailto|tel):|^\##i', $url)) return str_replace(' ', '%20', $url);
        $url = ltrim($url, '/');
        return str_replace(' ', '%20', $url === '' ? site_url('/') : site_url($url));
    }
}

if (! function_exists('nw_src')) {
    /** Public URL for an image value (array from an image field, or a plain path). */
    function nw_src($image): string
    {
        $src = is_array($image) ? (string) ($image['src'] ?? '') : (string) $image;
        if ($src === '') return '';
        if (preg_match('#^(https?:)?//#i', $src)) return $src;
        return base_url(ltrim($src, '/'));
    }
}

if (! function_exists('nw_bg')) {
    /** Inline style for a background photo with its focus point. */
    function nw_bg($image): string
    {
        $src = nw_src($image);
        if ($src === '') return '';
        $focus = is_array($image) ? ((string) ($image['focus'] ?? '') ?: 'center') : 'center';
        return "background-image:url('" . esc($src, 'attr') . "');background-position:" . esc($focus, 'attr');
    }
}

if (! function_exists('nw_alt')) {
    function nw_alt($image): string
    {
        return is_array($image) ? (string) ($image['alt'] ?? '') : '';
    }
}

if (! function_exists('nw_role_img')) {
    /** role/aria attributes for a decorative-or-described background image. */
    function nw_role_img($image): string
    {
        $alt = nw_alt($image);
        return $alt === '' ? 'aria-hidden="true"' : 'role="img" aria-label="' . esc($alt, 'attr') . '"';
    }
}

if (! function_exists('nw_clean_html')) {
    /** Simple HTML allowed in text fields. */
    function nw_clean_html(string $html): string
    {
        $html = strip_tags($html, '<p><br><a><strong><b><em><i><u><ul><ol><li><h2><h3><h4><blockquote><span>');
        // drop event handlers and javascript: links
        $html = preg_replace('/\s+on[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
        return preg_replace('/(href\s*=\s*["\']?)\s*javascript:[^"\'>\s]*/i', '$1#', $html);
    }
}

if (! function_exists('nw_text')) {
    /** Paragraph text: plain text split on blank lines, or cleaned HTML when it contains tags. */
    function nw_text(?string $text): string
    {
        $text = trim((string) $text);
        if ($text === '') return '';
        if (preg_match('/<(p|ul|ol|h[2-4]|blockquote|br)\b/i', $text)) return nw_clean_html($text);
        $paras = preg_split("/\n\s*\n/", str_replace("\r\n", "\n", $text));
        return implode('', array_map(static fn ($p) => '<p>' . nl2br(esc(trim($p)), false) . '</p>', $paras));
    }
}

if (! function_exists('nw_tpl')) {
    /** Replace {placeholders} in a setting. */
    function nw_tpl(?string $text, array $vars): string
    {
        return strtr((string) $text, array_combine(array_map(static fn ($k) => '{' . $k . '}', array_keys($vars)), array_values($vars)));
    }
}

if (! function_exists('nw_set')) {
    function nw_set(string $tab, string $key, $fallback = '')
    {
        return SiteData::setting($tab, $key, $fallback);
    }
}

if (! function_exists('nw_is_current')) {
    /** Is a menu link the section the visitor is in? */
    function nw_is_current(string $url, string $segment): bool
    {
        if ($segment === '' || preg_match('#^(https?:|mailto:|tel:|\#)#i', $url)) return false;
        $first = explode('/', trim((string) parse_url($url, PHP_URL_PATH), '/'))[0] ?? '';
        return $first === $segment;
    }
}
