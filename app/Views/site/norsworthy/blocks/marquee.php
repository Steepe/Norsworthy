<?php $words = array_values(array_filter(array_map(static fn ($w) => $w['text'] ?? '', $b['words'] ?? []), 'strlen')); if (! $words) return; ?>
<div class="nw-marquee<?= empty($b['overlap']) ? ' is-flat' : '' ?>" id="<?= esc($block['id'], 'attr') ?>" role="marquee" aria-label="<?= esc(implode(', ', $words), 'attr') ?>">
  <div class="nw-marquee__track" style="--dur:<?= esc((string) $b['speed'], 'attr') ?>s" aria-hidden="true">
    <?php for ($k = 0; $k < 2; $k++): ?><div class="nw-marquee__group"><?php foreach ($words as $w): ?><span class="nw-marquee__word"><?= esc($w) ?><i></i></span><?php endforeach ?></div><?php endfor ?>
  </div>
</div>
