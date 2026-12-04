<?php /** @var array $b */ $slides = array_values(array_filter($b['slides'] ?? [], static fn ($s) => ($s['image']['src'] ?? '') !== '')); $lines = nw_lines($b['title']); $bars = [62, 48, 34, 18, 4]; ?>
<section class="nw-hero" id="<?= esc($block['id'], 'attr') ?>" data-interval="<?= esc((string) $b['interval'], 'attr') ?>" aria-label="<?= esc(strip_tags(str_replace('*', '', implode(' ', $lines))), 'attr') ?>">
  <div class="nw-hero__box">
    <?php foreach ($slides as $i => $s): ?><div class="nw-hero__slide<?= $i === 0 ? ' is-on' : '' ?>" style="<?= nw_bg($s['image']) ?>" <?= nw_role_img($s['image']) ?>></div><?php endforeach ?>
    <div class="nw-hero__shade"></div>
    <div class="nw-hero__bars" aria-hidden="true"><?php foreach ($bars as $i => $h): ?><span style="--h:<?= $h ?>%;--d:<?= $i * 90 ?>ms;--d2:<?= (4 - $i) * 70 ?>ms"></span><?php endforeach ?></div>
    <div class="nw-hero__inner">
      <div class="nw-hero__main">
        <?php if ($b['badge'] !== ''): ?><span class="nw-hero__badge"><i aria-hidden="true"></i><?= esc($b['badge']) ?></span><?php endif ?>
        <h1 class="nw-hl"><?php foreach ($lines as $i => $line): ?><span class="nw-line"><span style="--d:<?= number_format(.35 + $i * .15, 2) ?>s"><?= nw_hl($line) ?></span></span><?php endforeach ?></h1>
      </div>
      <div class="nw-hero__side">
        <?php if ($b['intro'] !== ''): ?><p><?= esc($b['intro']) ?></p><?php endif ?>
        <div class="nw-hero__btns">
          <?php if ($b['primary']['label'] !== ''): ?><a class="nw-btn-lime" href="<?= esc(nw_url($b['primary']['url']), 'attr') ?>"><?= esc($b['primary']['label']) ?><span class="nw-arrow" aria-hidden="true">↗</span></a><?php endif ?>
          <?php if ($b['secondary']['label'] !== ''): ?><a class="nw-btn-glass" href="<?= esc(nw_url($b['secondary']['url']), 'attr') ?>"><?= esc($b['secondary']['label']) ?></a><?php endif ?>
        </div>
        <?php if (count($slides) > 1): ?>
        <div class="nw-hero__dots" style="--n:<?= count($slides) ?>">
          <?php foreach ($slides as $i => $s): ?><button type="button" class="nw-hero__dot<?= $i === 0 ? ' is-on' : '' ?>" aria-label="<?= esc(($s['label'] ?: 'Slide ' . ($i + 1)), 'attr') ?>"><span><b></b></span><span><?= sprintf('%02d', $i + 1) ?> <?= esc($s['label']) ?></span></button><?php endforeach ?>
        </div>
        <?php endif ?>
      </div>
    </div>
  </div>
</section>
