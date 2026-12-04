<?php $E = \App\Libraries\SiteData::settings('errors'); ?>
<?= $this->extend('site/norsworthy/layout') ?>
<?= $this->section('content') ?>
<section class="nw-404">
  <p class="k"><?= esc($E['code']) ?></p>
  <h1 class="nw-hl"><?= nw_hl($E['title']) ?></h1>
  <?php if ($E['button']['label'] !== ''): ?><a href="<?= esc(nw_url($E['button']['url']), 'attr') ?>"><?= esc($E['button']['label']) ?> <span aria-hidden="true">→</span></a><?php endif ?>
</section>
<?= $this->endSection() ?>
