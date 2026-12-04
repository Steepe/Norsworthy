<section class="nw-steps" id="<?= esc($block['id'], 'attr') ?>">
  <p class="nw-kicker"><?= esc($b['eyebrow']) ?></p><h2 class="nw-h2s nw-hl"><?= nw_hl($b['title']) ?></h2>
  <div class="nw-steps__grid"><?php foreach ($b['items'] ?? [] as $s): ?><div><p class="n"><?= esc($s['number']) ?></p><h3><?= esc($s['title']) ?></h3><p class="t"><?= esc($s['text']) ?></p></div><?php endforeach ?></div>
</section>
