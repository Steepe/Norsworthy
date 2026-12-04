<?php $crumbs = $crumbs ?? [['label' => ($b['crumb'] !== '' ? $b['crumb'] : ($page['title'] ?? '')), 'url' => '/' . ($page['slug'] ?? '')]]; ?>
<section class="nw-phead" id="<?= esc($block['id'], 'attr') ?>">
  <div class="nw-phead__box" style="<?= nw_bg($b['image']) ?>">
    <?php if (nw_alt($b['image']) !== ''): ?><span class="nw-sr" role="img" aria-label="<?= esc(nw_alt($b['image']), 'attr') ?>"></span><?php endif ?>
    <div class="nw-phead__inner" data-reveal>
      <nav class="nw-crumbs" aria-label="Breadcrumb"><a href="<?= site_url('/') ?>"><?= esc(nw_set('detail', 'crumb_home')) ?></a><?php foreach ($crumbs as $c): if (($c['label'] ?? '') === '') continue; ?><a href="<?= esc(nw_url($c['url']), 'attr') ?>"><?= esc($c['label']) ?></a><?php endforeach ?></nav>
      <?php if ($b['eyebrow'] !== ''): ?><p class="nw-phead__eyebrow"><?= esc($b['eyebrow']) ?></p><?php endif ?>
      <h1 class="nw-hl"><?= nw_hl($b['title']) ?></h1>
      <?php if ($b['intro'] !== ''): ?><p class="nw-phead__intro"><?= esc($b['intro']) ?></p><?php endif ?>
    </div>
  </div>
</section>
