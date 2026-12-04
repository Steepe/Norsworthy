<?php $list = array_slice($items, 0, max(1, (int) $b['limit'])); ?>
<section class="nw-rail-sec" id="<?= esc($block['id'], 'attr') ?>" data-rail>
  <div class="nw-sec-head" data-reveal>
    <div><span class="nw-mono"><?= esc($b['eyebrow']) ?></span><h2 class="nw-h2 nw-hl"><?= nw_hl($b['title']) ?></h2></div>
    <div class="nw-rail-btns"><button type="button" data-rail-dir="-1" aria-label="<?= esc($b['prev_label'], 'attr') ?>">←</button><button type="button" data-rail-dir="1" aria-label="<?= esc($b['next_label'], 'attr') ?>">→</button></div>
  </div>
  <div class="nw-rail">
    <?php foreach ($list as $p): ?>
    <a class="nw-rail__card" href="<?= esc(nw_url($p['url']), 'attr') ?>">
      <div class="nw-rail__img" style="<?= nw_bg($p['image']) ?>" <?= nw_role_img($p['image']) ?>><?php if ($p['category'] !== ''): ?><span class="nw-rail__cat"><?= esc($p['category']) ?></span><?php endif ?><?php if ($p['fields']['status'] !== ''): ?><span class="nw-rail__status"><?= esc($p['fields']['status']) ?></span><?php endif ?></div>
      <h3><?= esc($p['title']) ?></h3><p><?= esc($p['excerpt']) ?></p>
    </a>
    <?php endforeach ?>
    <?php if ($b['more']['label'] !== ''): ?><a class="nw-rail__more" href="<?= esc(nw_url($b['more']['url']), 'attr') ?>"><span class="nw-arrow" aria-hidden="true">↗</span><span><?= nl2br(esc($b['more']['label']), false) ?></span></a><?php endif ?>
  </div>
</section>
