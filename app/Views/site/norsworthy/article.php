<?php
/** @var array $item @var array $more */
$D = \App\Libraries\SiteData::settings('detail');
$words = str_word_count(strip_tags((string) $item['body']));
$minutes = max(2, (int) round($words / 200));
$shareVars = ['url' => rawurlencode(current_url()), 'title' => rawurlencode($item['title'])];
?>
<?= $this->extend('site/norsworthy/layout') ?>
<?= $this->section('content') ?>
<?= view('site/norsworthy/blocks/page_header', ['block' => ['id' => 'article-header'], 'b' => ['eyebrow' => implode(' · ', array_filter([$item['category'], $item['date']], 'strlen')), 'title' => $item['title'], 'intro' => '', 'image' => $item['image'], 'crumb' => ''], 'crumbs' => [$D['news_crumb'], ['label' => $item['category'] ?: $item['title'], 'url' => $item['url']]]]) ?>
<article class="nw-article">
  <div class="nw-article__meta"><?php if ($item['category'] !== ''): ?><span><?= esc($item['category']) ?></span><?php endif ?><span><?= esc($item['date']) ?></span><span><?= esc(nw_tpl($D['read_time'], ['minutes' => $minutes])) ?></span></div>
  <?php if ($item['excerpt'] !== ''): ?><p class="nw-article__lead"><?= esc($item['excerpt']) ?></p><?php endif ?>
  <div class="nw-copy"><?= nw_text($item['body']) ?></div>
  <div class="nw-share">
    <span><?= esc($D['share_label']) ?></span>
    <button type="button" data-copy-link data-copied="<?= esc($D['copied_label'], 'attr') ?>"><?= esc($D['copy_label']) ?></button>
    <?php foreach ($D['share_links'] as $s): if (($s['label'] ?? '') === '') continue; ?><a href="<?= esc(nw_url(nw_tpl($s['url'], $shareVars)), 'attr') ?>" target="_blank" rel="noopener"><?= esc($s['label']) ?></a><?php endforeach ?>
  </div>
</article>
<?php if ($more): ?>
<section class="nw-more">
  <div class="nw-more__head"><h2><?= esc($D['more_title']) ?></h2><?php if ($D['all_news']['label'] !== ''): ?><a href="<?= esc(nw_url($D['all_news']['url']), 'attr') ?>"><?= esc($D['all_news']['label']) ?></a><?php endif ?></div>
  <div class="nw-more__grid"><?php foreach ($more as $n): ?><a href="<?= esc(nw_url($n['url']), 'attr') ?>"><p><?= esc(implode(' · ', array_filter([$n['category'], $n['date']], 'strlen'))) ?></p><h3><?= esc($n['title']) ?></h3></a><?php endforeach ?></div>
</section>
<?php endif ?>
<?= $this->endSection() ?>
