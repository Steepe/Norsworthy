<section class="nw-models" id="<?= esc($block['id'], 'attr') ?>">
  <p class="nw-kicker"><?= esc($b['eyebrow']) ?></p><h2 class="nw-h2s nw-hl"><?= nw_hl($b['title']) ?></h2>
  <div class="nw-models__grid"><?php foreach ($b['items'] ?? [] as $m): ?><div><p class="n"><?= esc($m['number']) ?></p><h3><?= esc($m['title']) ?></h3><p class="t"><?= esc($m['text']) ?></p><p class="w"><?= esc($m['who']) ?></p></div><?php endforeach ?></div>
</section>
