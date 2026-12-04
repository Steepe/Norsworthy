<?php $panels = $b['panels'] ?? []; ?>
<section class="nw-journey" id="<?= esc($block['id'], 'attr') ?>">
  <div class="nw-journey__sticky">
    <div class="nw-journey__head">
      <div><span class="nw-mono"><?= esc($b['eyebrow']) ?></span><h2 class="nw-h2 nw-hl"><?= nw_hl($b['title']) ?></h2></div>
      <div class="nw-journey__aside">
        <?php if ($b['intro'] !== '' || $b['link']['label'] !== ''): ?><p><?= esc($b['intro']) ?><?php if ($b['link']['label'] !== ''): ?> <a href="<?= esc(nw_url($b['link']['url']), 'attr') ?>"><?= esc($b['link']['label']) ?></a><?php endif ?></p><?php endif ?>
        <div class="nw-journey__dots" style="--n:<?= max(1, count($panels)) ?>" aria-hidden="true"><?php foreach ($panels as $p): ?><div><span><i></i></span><span><?= esc($p['title']) ?></span></div><?php endforeach ?></div>
      </div>
    </div>
    <div class="nw-journey__rail">
      <div class="nw-journey__track">
        <?php foreach ($panels as $i => $p): ?>
        <article class="nw-panel">
          <div class="nw-panel__text">
            <span class="nw-panel__num" aria-hidden="true"><?= sprintf('%02d', $i + 1) ?></span>
            <div><h3><?= esc($p['title']) ?></h3><p><?= esc($p['text']) ?></p><?php if ($p['link']['label'] !== ''): ?><a class="nw-panel__link" href="<?= esc(nw_url($p['link']['url']), 'attr') ?>"><?= esc($p['link']['label']) ?><span aria-hidden="true">↗</span></a><?php endif ?></div>
          </div>
          <?php if (($p['image']['src'] ?? '') !== ''): ?><div class="nw-panel__img" style="<?= nw_bg($p['image']) ?>" <?= nw_role_img($p['image']) ?>></div><?php endif ?>
        </article>
        <?php endforeach ?>
      </div>
    </div>
  </div>
</section>
