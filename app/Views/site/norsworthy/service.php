<?php
/** @var array $item @var array $others */
$D = \App\Libraries\SiteData::settings('detail');
$email = nw_set('layout', 'email');
$f = $item['fields'];
$contact = '/contact?type=' . $f['topic'];
?>
<?= $this->extend('site/norsworthy/layout') ?>
<?= $this->section('content') ?>
<?= view('site/norsworthy/blocks/page_header', ['block' => ['id' => 'service-header'], 'b' => ['eyebrow' => $f['audience'], 'title' => $item['title'], 'intro' => $item['excerpt'], 'image' => $item['image'], 'crumb' => ''], 'crumbs' => [$D['services_crumb'], ['label' => $item['title'], 'url' => $item['url']]]]) ?>
<section class="nw-svc">
  <div class="nw-svc__main">
    <?php if ($f['lead'] !== ''): ?><p class="nw-svc__lead"><?= esc($f['lead']) ?></p><?php endif ?>
    <?php if (trim((string) $item['body']) !== ''): ?><div class="nw-svc__body"><?= nw_text($item['body']) ?></div><?php endif ?>
    <?php if ($f['points']): ?><h2 class="s"><?= esc($D['offer_title']) ?></h2>
    <div class="nw-offer"><?php foreach ($f['points'] as $i => $pt): ?><div><span><?= sprintf('%02d', $i + 1) ?></span><?= esc($pt['text']) ?></div><?php endforeach ?></div><?php endif ?>
    <?php if ($f['for_who']): ?><h2 class="s"><?= esc($D['for_title']) ?></h2>
    <div class="nw-tags"><?php foreach ($f['for_who'] as $w): ?><span><?= esc($w['text']) ?></span><?php endforeach ?></div><?php endif ?>
  </div>
  <aside class="nw-aside">
    <p class="k"><?= esc($f['audience']) ?></p>
    <h3><?= esc(nw_tpl($D['aside_title'], ['service' => mb_strtolower($item['title'])])) ?></h3>
    <p class="t"><?= esc($D['aside_text']) ?></p>
    <?php if ($f['cta'] !== ''): ?><a class="nw-aside__btn" href="<?= esc(nw_url($contact), 'attr') ?>"><span><?= esc($f['cta']) ?></span><span aria-hidden="true">→</span></a><?php endif ?>
    <?php if ($email !== ''): ?><p class="e"><?= esc($D['aside_email']) ?> <a href="mailto:<?= esc($email, 'attr') ?>"><?= esc($email) ?></a></p><?php endif ?>
  </aside>
</section>
<?php if ($others): ?>
<section class="nw-others">
  <h2><?= esc($D['other_title']) ?></h2>
  <div class="nw-others__grid"><?php foreach ($others as $s): ?><a href="<?= esc(nw_url($s['url']), 'attr') ?>"><div style="<?= nw_bg($s['image']) ?>" aria-hidden="true"></div><div><p><?= esc($s['fields']['audience']) ?></p><h3><?= esc($s['title']) ?> →</h3></div></a><?php endforeach ?></div>
</section>
<?php endif ?>
<?= $this->endSection() ?>
