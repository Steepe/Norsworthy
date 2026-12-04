<?php
/** @var array $item @var ?array $next */
$D = \App\Libraries\SiteData::settings('detail');
$f = $item['fields'];
$facts = array_filter([$D['fact_category'] => $item['category'], $D['fact_status'] => $f['status'], $D['fact_location'] => $f['location']], static fn ($v) => $v !== '');
$gallery = array_values(array_filter($f['gallery'], static fn ($g) => ($g['image']['src'] ?? '') !== ''));
?>
<?= $this->extend('site/norsworthy/layout') ?>
<?= $this->section('content') ?>
<?= view('site/norsworthy/blocks/page_header', ['block' => ['id' => 'project-header'], 'b' => ['eyebrow' => $item['category'] !== '' ? nw_tpl($D['project_eyebrow'], ['category' => $item['category']]) : '', 'title' => $item['title'], 'intro' => $item['excerpt'], 'image' => $item['image'], 'crumb' => ''], 'crumbs' => [$D['projects_crumb'], ['label' => $item['category'] ?: $item['title'], 'url' => $item['url']]]]) ?>
<?php if ($facts): ?><div class="nw-facts"><?php foreach ($facts as $k => $v): ?><div><p><?= esc($k) ?></p><b><?= esc($v) ?></b></div><?php endforeach ?></div><?php endif ?>
<div class="nw-prose">
  <?= nw_text($item['body']) ?>
  <?php if ($f['highlights']): ?><h2><?= esc($D['highlights_title']) ?></h2>
  <div class="nw-hlist"><?php foreach ($f['highlights'] as $i => $h): ?><div><span><?= sprintf('%02d', $i + 1) ?></span><?= esc($h['text']) ?></div><?php endforeach ?></div><?php endif ?>
</div>
<?php if ($gallery): ?><div class="nw-gallery"><?php foreach ($gallery as $g): ?><div style="<?= nw_bg($g['image']) ?>" <?= nw_role_img($g['image']) ?>></div><?php endforeach ?></div><?php endif ?>
<?php if ($next): ?><a class="nw-next" href="<?= esc(nw_url($next['url']), 'attr') ?>"><div><p class="k"><?= esc($D['next_label']) ?></p><p class="t"><?= esc($next['title']) ?></p></div><span aria-hidden="true">→</span></a><?php endif ?>
<?= $this->endSection() ?>
