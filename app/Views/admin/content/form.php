<?php
use App\Libraries\BlockLibrary;
use App\Libraries\SettingsSchema;

/** @var ?array $item @var string $type @var array $fields @var array $checklist */
$types = BlockLibrary::COLLECTIONS;
$type = old('type', $type);
$schema = SettingsSchema::collectionFields();
$one = ['service' => 'Service', 'project' => 'Project', 'post' => 'News article'];
$publicUrl = $item ? site_url($types[$item['type']]['path'] . '/' . $item['slug']) : null;
$cover = ['src' => old('cover.src', $item['cover_image'] ?? ''), 'alt' => old('cover.alt', $item['cover_alt'] ?? ''), 'focus' => old('cover.focus', ($item['cover_focus'] ?? '') ?: 'center')];
$date = old('published_at', ! empty($item['published_at']) ? date('Y-m-d', strtotime($item['published_at'])) : '');
?>
<?= $this->extend('admin/layout') ?><?= $this->section('content') ?>
<form method="post" action="<?= site_url('admin/content/save') ?>" class="st-form" data-studio-form>
<?= csrf_field() ?><input type="hidden" name="id" value="<?= esc($item['id'] ?? '') ?>">
<header class="cms-editor-top">
  <div class="cms-editor-title"><a href="<?= site_url('admin/pages?tab=' . $types[$type]['tab']) ?>">← <?= esc($types[$type]['label']) ?></a><h1><?= esc($item['title'] ?? 'New ' . strtolower($one[$type])) ?></h1></div>
  <div class="cms-editor-actions">
    <?php if ($publicUrl && $item['status'] === 'published'): ?><a class="cms-secondary" href="<?= esc($publicUrl, 'attr') ?>" target="_blank" rel="noopener">View on site ↗</a><?php endif ?>
    <button class="cms-primary">Save</button>
  </div>
</header>
<div class="cms-editor">
  <section class="cms-edit-card">
    <div class="st-pair">
      <label class="cms-field">Title<input name="title" value="<?= esc(old('title', $item['title'] ?? '')) ?>" required></label>
      <label class="cms-field">Address <small>Lower-case words with hyphens. The item opens at /<span data-type-path><?= esc($types[$type]['path']) ?></span>/address.</small><input name="slug" value="<?= esc(old('slug', $item['slug'] ?? '')) ?>" required></label>
    </div>
    <label class="cms-field">Summary <small>One or two sentences. Shown on cards, in lists and under the title on the item's own page.</small><textarea name="excerpt" rows="3" data-summary-source><?= esc(old('excerpt', $item['excerpt'] ?? '')) ?></textarea></label>
    <?= view('admin/fields/field', ['field' => ['key' => 'cover', 'type' => 'image', 'label' => 'Cover photo', 'help' => 'Used on cards and as the large photo at the top of the item’s page.'], 'value' => $cover, 'name' => 'cover', 'depth' => 0], ['saveData' => false]) ?>
    <label class="cms-field">Main text <small>Paragraphs, headings (h2/h3), lists, bold, italic and links are kept. Plain text with blank lines between paragraphs also works.</small><textarea class="rich" name="body" rows="16"><?= esc(old('body', $item['body'] ?? '')) ?></textarea></label>
    <?php foreach ($schema as $t => $defs): if (! $defs) continue; ?>
      <div class="st-typefields" data-type-fields="<?= esc($t, 'attr') ?>"<?= $t === $type ? '' : ' hidden' ?>>
        <h2><?= esc($one[$t]) ?> details</h2>
        <?php foreach ($defs as $def): ?>
          <?= view('admin/fields/field', ['field' => $def, 'value' => $t === $type ? ($fields[$def['key']] ?? null) : null, 'name' => 'fields[' . $t . '][' . $def['key'] . ']', 'depth' => 0], ['saveData' => false]) ?>
        <?php endforeach ?>
      </div>
    <?php endforeach ?>
  </section>
  <aside class="cms-edit-card cms-inspector">
    <h2>Publishing</h2>
    <label class="cms-field">Collection<select name="type" data-type-select><?php foreach ($types as $k => $c): ?><option value="<?= esc($k, 'attr') ?>" data-path="<?= esc($c['path'], 'attr') ?>"<?= $type === $k ? ' selected' : '' ?>><?= esc($one[$k]) ?></option><?php endforeach ?></select></label>
    <label class="cms-field">Status<select name="status"><option value="draft"<?= old('status', $item['status'] ?? 'draft') === 'draft' ? ' selected' : '' ?>>Draft — not on the website</option><option value="published"<?= old('status', $item['status'] ?? '') === 'published' ? ' selected' : '' ?>>Published</option></select></label>
    <label class="cms-field" data-type-show="project post"<?= $type === 'service' ? ' hidden' : '' ?>>Category <small>Used for the filter buttons, e.g. “Plantation” or “Community”.</small><input name="category" value="<?= esc(old('category', $item['category'] ?? '')) ?>"></label>
    <label class="cms-field st-field--short">Order <small>Lower numbers come first. Items with the same number are shown newest first.</small><input type="number" name="sort_order" min="0" max="9999" value="<?= esc((string) old('sort_order', $item['sort_order'] ?? 0)) ?>"></label>
    <label class="cms-field st-field--short">Date <small>Shown on news articles. Leave empty to use the day you publish.</small><input type="date" name="published_at" value="<?= esc($date) ?>"></label>
    <hr>
    <h2>Search &amp; sharing</h2>
    <label class="cms-field">Search title <small>Leave empty to use the title.</small><input name="seo_title" value="<?= esc(old('seo_title', $item['seo_title'] ?? '')) ?>" maxlength="191"></label>
    <label class="cms-field">Search description <small>Leave empty to use the summary.</small><textarea name="seo_description" rows="4" maxlength="255"><?= esc(old('seo_description', $item['seo_description'] ?? '')) ?></textarea></label>
    <hr>
    <h2>Checklist</h2>
    <ul class="st-checklist"><?php foreach ($checklist as $c): ?><li class="<?= $c['ok'] ? 'ok' : 'todo' ?>"><span aria-hidden="true"><?= $c['ok'] ? '✓' : '!' ?></span><?= esc($c['text']) ?></li><?php endforeach ?></ul>
    <p class="st-hint">The checklist updates when you save.</p>
  </aside>
</div>
</form>
<?= $this->endSection() ?>
