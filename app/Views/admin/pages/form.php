<?php
use App\Libraries\BlockLibrary;

/** @var ?array $page @var array $blocks @var array $checklist @var bool $legacy */
$slug = $page['slug'] ?? '';
$publicUrl = $slug === 'home' ? site_url('/') : site_url($slug);
?>
<?= $this->extend('admin/layout') ?><?= $this->section('content') ?>
<form method="post" action="<?= site_url('admin/pages/save') ?>" class="st-form" data-studio-form>
<?= csrf_field() ?><input type="hidden" name="id" value="<?= esc($page['id'] ?? '') ?>">
<header class="cms-editor-top">
  <div class="cms-editor-title"><a href="<?= site_url('admin/pages') ?>">← Pages</a><h1><?= esc($page['title'] ?? 'New page') ?></h1></div>
  <div class="cms-editor-actions">
    <?php if ($page): ?><a class="cms-secondary" href="<?= esc($publicUrl . '?preview=1', 'attr') ?>" target="_blank" rel="noopener">Preview ↗</a><?php endif ?>
    <button class="cms-primary">Save page</button>
  </div>
</header>
<div class="cms-editor">
  <section class="cms-edit-card">
    <div class="st-pair">
      <label class="cms-field">Page title <small>Used in Studio, the browser tab and as the breadcrumb when the header has none.</small><input name="title" value="<?= esc(old('title', $page['title'] ?? '')) ?>" required></label>
      <label class="cms-field">Address <small><?= $slug === 'home' ? 'The home page always opens at the site root.' : 'Lower-case words with hyphens, e.g. “our-story”.' ?></small><input name="slug" value="<?= esc(old('slug', $slug)) ?>" required<?= $slug === 'home' ? ' readonly' : '' ?>></label>
    </div>
    <?php if ($legacy): ?><div class="st-notice">This page was made before the new design. Its old header and text have been turned into a <b>Page header</b> and a <b>Text</b> section below — check them and save to keep the new layout.</div><?php endif ?>
    <div class="st-blocks-head"><h2>Sections</h2><p>Sections appear on the page in this order. Click a section to edit it.</p></div>
    <div class="st-blocks" data-blocks>
      <?php foreach ($blocks as $block): ?><?= view('admin/blocks/card', ['block' => $block, 'key' => 'b_' . preg_replace('/[^a-z0-9_-]/i', '', $block['id']), 'open' => false], ['saveData' => false]) ?><?php endforeach ?>
    </div>
    <p class="cms-empty" data-blocks-empty<?= $blocks ? ' hidden' : '' ?>>This page has no sections yet. Add one below.</p>
    <div class="st-library">
      <label class="cms-field">Add a section <small>Only sections the website can draw are listed.</small>
        <select data-add-block>
          <option value="">Choose a section…</option>
          <optgroup label="<?= esc(BlockLibrary::GROUP, 'attr') ?>">
            <?php foreach (BlockLibrary::types() as $type => $def): ?><option value="<?= esc($type, 'attr') ?>" title="<?= esc($def['description'], 'attr') ?>"><?= esc($def['label']) ?> — <?= esc($def['description']) ?></option><?php endforeach ?>
          </optgroup>
        </select>
      </label>
      <button type="button" class="cms-secondary" data-add-block-button>＋ Add section</button>
    </div>
    <?php foreach (BlockLibrary::types() as $type => $def): ?>
      <template data-block-template="<?= esc($type, 'attr') ?>"><?= view('admin/blocks/card', ['block' => ['id' => '__ID__', 'type' => $type, 'hidden' => false, 'data' => $def['defaults']], 'key' => '__B__', 'open' => true], ['saveData' => false]) ?></template>
    <?php endforeach ?>
  </section>
  <aside class="cms-edit-card cms-inspector">
    <h2>Publishing</h2>
    <label class="cms-field">Status<select name="status"><option value="draft" <?= old('status', $page['status'] ?? 'draft') === 'draft' ? 'selected' : '' ?>>Draft — only you can preview it</option><option value="published" <?= old('status', $page['status'] ?? '') === 'published' ? 'selected' : '' ?>>Published</option></select></label>
    <?php if ($page): ?><p class="st-hint">Public address: <a href="<?= esc($publicUrl, 'attr') ?>" target="_blank" rel="noopener"><?= esc(rtrim(str_replace(['https://', 'http://'], '', $publicUrl), '/') ?: '/') ?></a></p><?php endif ?>
    <hr>
    <h2>Search &amp; sharing</h2>
    <label class="cms-field">Search title <small>Leave empty to use the page title.</small><input name="seo_title" value="<?= esc(old('seo_title', $page['seo_title'] ?? '')) ?>" maxlength="191"></label>
    <label class="cms-field">Search description <small>One or two sentences shown in search results (50–160 characters).</small><textarea name="seo_description" rows="4" maxlength="255"><?= esc(old('seo_description', $page['seo_description'] ?? '')) ?></textarea></label>
    <hr>
    <h2>Checklist</h2>
    <ul class="st-checklist"><?php foreach ($checklist as $c): ?><li class="<?= $c['ok'] ? 'ok' : 'todo' ?>"><span aria-hidden="true"><?= $c['ok'] ? '✓' : '!' ?></span><?= esc($c['text']) ?></li><?php endforeach ?></ul>
    <p class="st-hint">The checklist updates when you save.</p>
  </aside>
</div>
</form>
<?= $this->endSection() ?>
