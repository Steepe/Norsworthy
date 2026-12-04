<?php $list = $items; $featured = ! empty($b['show_featured']) && $list ? array_shift($list) : null; $cats = array_values(array_unique(array_filter(array_column($list, 'category'), 'strlen'))); ?>
<section class="nw-news" id="<?= esc($block['id'], 'attr') ?>">
  <?php if ($featured): ?>
  <a class="nw-feat" href="<?= esc(nw_url($featured['url']), 'attr') ?>">
    <div style="<?= nw_bg($featured['image']) ?>" <?= nw_role_img($featured['image']) ?>></div>
    <div><p class="k"><?= esc(implode(' · ', array_filter([$b['latest_label'], $featured['category'], $featured['date']], 'strlen'))) ?></p><h2><?= esc($featured['title']) ?></h2><p class="x"><?= esc($featured['excerpt']) ?></p><p class="m"><?= esc($b['read_more']) ?></p></div>
  </a>
  <?php endif ?>
  <?php if (! empty($b['show_filters']) && count($cats) > 1): ?>
  <div class="nw-chips" data-filter-group role="group" aria-label="Filter">
    <button type="button" class="nw-chip is-on" data-filter="*" aria-pressed="true"><?= esc($b['all_label']) ?></button>
    <?php foreach ($cats as $c): ?><button type="button" class="nw-chip" data-filter="<?= esc($c, 'attr') ?>" aria-pressed="false"><?= esc($c) ?></button><?php endforeach ?>
  </div>
  <?php endif ?>
  <div class="nw-ngrid">
    <?php foreach ($list as $n): ?>
    <a class="nw-ncard" href="<?= esc(nw_url($n['url']), 'attr') ?>" data-category="<?= esc($n['category'], 'attr') ?>">
      <div style="<?= nw_bg($n['image']) ?>" <?= nw_role_img($n['image']) ?>></div>
      <p class="k"><?= esc(implode(' · ', array_filter([$n['category'], $n['date']], 'strlen'))) ?></p><h3><?= esc($n['title']) ?></h3><p class="x"><?= esc($n['excerpt']) ?></p>
    </a>
    <?php endforeach ?>
  </div>
</section>
