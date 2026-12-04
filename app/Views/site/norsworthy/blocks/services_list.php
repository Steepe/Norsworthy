<?php $list = (int) $b['limit'] > 0 ? array_slice($items, 0, (int) $b['limit']) : $items; ?>
<section class="nw-svc-rows" id="<?= esc($block['id'], 'attr') ?>">
  <?php foreach ($list as $i => $s): $f = $s['fields']; ?>
  <div class="nw-svc-row">
    <a class="nw-svc-row__img" href="<?= esc(nw_url($s['url']), 'attr') ?>" style="<?= nw_bg($s['image']) ?>" aria-label="<?= esc(nw_alt($s['image']) ?: $s['title'], 'attr') ?>"></a>
    <div class="nw-svc-row__text">
      <p class="nw-kicker"><?= sprintf('%02d', $i + 1) ?><?= $f['audience'] !== '' ? ' · ' . esc($f['audience']) : '' ?></p>
      <h2 class="nw-hl"><?= nw_hl($s['title']) ?></h2>
      <p class="nw-svc-row__lead"><?= esc($f['lead'] !== '' ? $f['lead'] : $s['excerpt']) ?></p>
      <?php if ($f['points']): ?><div class="nw-points"><?php foreach ($f['points'] as $pt): ?><div><span aria-hidden="true">—</span><?= esc($pt['text']) ?></div><?php endforeach ?></div><?php endif ?>
      <div class="nw-btns"><a class="nw-btn-dark" href="<?= esc(nw_url($s['url']), 'attr') ?>"><?= esc($b['learn_more']) ?></a><?php if ($f['cta'] !== ''): ?><a class="nw-btn-line" href="<?= esc(nw_url('/contact?type=' . $f['topic']), 'attr') ?>"><?= esc($f['cta']) ?></a><?php endif ?></div>
    </div>
  </div>
  <?php endforeach ?>
</section>
