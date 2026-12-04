<?php $list = array_slice($items, 0, max(1, (int) $b['limit'])); $count = count($list); ?>
<section class="nw-showcase" id="<?= esc($block['id'], 'attr') ?>">
  <div class="nw-sec-head" data-reveal>
    <div><span class="nw-mono"><?= esc($b['eyebrow']) ?></span><h2 class="nw-h2 nw-hl"><?= nw_hl($b['title']) ?></h2></div>
    <?php if ($b['button']['label'] !== ''): ?><a class="nw-pill-btn" href="<?= esc(nw_url($b['button']['url']), 'attr') ?>"><?= esc($b['button']['label']) ?></a><?php endif ?>
  </div>
  <div class="nw-acc">
    <?php foreach ($list as $i => $s): ?>
    <a class="nw-acc__item<?= $i === 0 ? ' is-on' : '' ?>" href="<?= esc(nw_url($s['url']), 'attr') ?>" style="<?= nw_bg($s['image']) ?>">
      <span class="nw-acc__shade"></span>
      <div class="nw-acc__top"><span class="nw-acc__num"><?= sprintf('%02d', $i + 1) ?><span class="of"> / <?= sprintf('%02d', $count) ?></span></span><span class="nw-acc__go" aria-hidden="true"><span>↗</span></span></div>
      <div class="nw-acc__vtitle" aria-hidden="true"><?= esc($s['title']) ?></div>
      <div class="nw-acc__body"><span><?= esc($s['fields']['audience']) ?></span><h3><?= esc($s['title']) ?></h3><p><?= esc($s['excerpt']) ?></p></div>
    </a>
    <?php endforeach ?>
  </div>
</section>
