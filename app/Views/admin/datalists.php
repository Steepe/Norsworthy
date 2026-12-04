<?php
// Suggestions for image and link fields in Studio editors.
$media = [];
try {
    foreach ((new \App\Models\MediaModel())->orderBy('created_at', 'DESC')->findAll() as $m) $media[$m['path']] = $m['alt_text'] ?: $m['filename'];
} catch (\Throwable $e) {
}
foreach (glob(FCPATH . 'assets/media/*.{jpg,jpeg,png,webp,gif,svg}', GLOB_BRACE) ?: [] as $file) $media['assets/media/' . basename($file)] ??= basename($file);
$links = [];
try {
    foreach ((new \App\Models\PageModel())->orderBy('title')->findAll() as $p) $links[$p['slug'] === 'home' ? '/' : '/' . $p['slug']] = 'Page: ' . $p['title'];
    foreach ((new \App\Models\ContentModel())->orderBy('type')->orderBy('title')->findAll() as $c) $links['/' . (\App\Libraries\BlockLibrary::COLLECTIONS[$c['type']]['path'] ?? 'news') . '/' . $c['slug']] = (['service' => 'Service', 'project' => 'Project', 'post' => 'News'][$c['type']] ?? 'Item') . ': ' . $c['title'];
} catch (\Throwable $e) {
}
?>
<datalist id="st-media"><?php foreach ($media as $path => $label): ?><option value="<?= esc($path, 'attr') ?>"><?= esc($label) ?></option><?php endforeach ?></datalist>
<datalist id="st-pages"><?php foreach ($links as $url => $label): ?><option value="<?= esc($url, 'attr') ?>"><?= esc($label) ?></option><?php endforeach ?></datalist>
