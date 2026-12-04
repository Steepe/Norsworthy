<section class="nw-values" id="<?= esc($block['id'], 'attr') ?>">
  <div><p class="nw-kicker"><?= esc($b['eyebrow']) ?></p><h2 class="nw-h2s nw-hl"><?= nw_hl($b['title']) ?></h2></div>
  <div class="nw-values__grid"><?php foreach ($b['items'] ?? [] as $v): ?><div><p class="n"><?= esc($v['number']) ?></p><h3><?= esc($v['title']) ?></h3><p class="t"><?= esc($v['text']) ?></p></div><?php endforeach ?></div>
</section>
