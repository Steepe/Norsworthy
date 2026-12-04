<?php $cats = array_values(array_unique(array_filter(array_column($items, 'category'), 'strlen'))); ?>
<section class="nw-pgrid-sec" id="<?= esc($block['id'], 'attr') ?>">
  <?php if (! empty($b['show_filters']) && count($cats) > 1): ?>
  <div class="nw-chips" data-filter-group role="group" aria-label="Filter">
    <button type="button" class="nw-chip is-on" data-filter="*" aria-pressed="true"><?= esc($b['all_label']) ?></button>
    <?php foreach ($cats as $c): ?><button type="button" class="nw-chip" data-filter="<?= esc($c, 'attr') ?>" aria-pressed="false"><?= esc($c) ?></button><?php endforeach ?>
  </div>
  <?php endif ?>
  <div class="nw-pgrid">
    <?php foreach ($items as $p): ?>
    <a class="nw-pcard" href="<?= esc(nw_url($p['url']), 'attr') ?>" data-category="<?= esc($p['category'], 'attr') ?>">
      <div class="nw-pcard__img" style="<?= nw_bg($p['image']) ?>" <?= nw_role_img($p['image']) ?>><?php if ($p['category'] !== ''): ?><span><?= esc($p['category']) ?></span><?php endif ?></div>
      <div class="nw-pcard__body"><p class="s"><?= esc($p['fields']['status']) ?></p><h3><?= esc($p['title']) ?></h3><p class="x"><?= esc($p['excerpt']) ?></p><p class="m"><?= esc($b['read_more']) ?></p></div>
    </a>
    <?php endforeach ?>
  </div>
</section>
