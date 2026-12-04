<?php /** @var ?array $tabs @var string $tab @var array $schema @var array $values @var string $action */ ?>
<?= $this->extend('admin/layout') ?><?= $this->section('content') ?>
<form method="post" action="<?= esc($action, 'attr') ?>" class="st-form" data-studio-form>
<?= csrf_field() ?>
<header class="cms-editor-top">
  <div class="cms-editor-title"><a href="<?= site_url('admin') ?>">← Dashboard</a><h1><?= $tabs ? 'Settings' : 'Navigation' ?></h1></div>
  <div class="cms-editor-actions"><a class="cms-secondary" href="<?= site_url('/') ?>" target="_blank" rel="noopener">View website ↗</a><button class="cms-primary">Save <?= esc(mb_strtolower($schema['label'])) ?></button></div>
</header>
<div class="cms-content st-settings">
  <?php if ($tabs): ?><nav class="cms-tabs" aria-label="Settings"><?php foreach ($tabs as $k => $t): ?><a class="<?= $k === $tab ? 'active' : '' ?>" href="<?= site_url('admin/settings/' . $k) ?>"><?= esc($t['label']) ?></a><?php endforeach ?></nav><?php endif ?>
  <section class="cms-edit-card">
    <?php if (! empty($schema['intro'])): ?><p class="st-block__desc"><?= esc($schema['intro']) ?></p><?php endif ?>
    <?php foreach ($schema['fields'] as $field): ?>
      <?= view('admin/fields/field', ['field' => $field, 'value' => $values[$field['key']] ?? null, 'name' => 'data[' . $field['key'] . ']', 'depth' => 0], ['saveData' => false]) ?>
    <?php endforeach ?>
  </section>
</div>
</form>
<?= $this->endSection() ?>
