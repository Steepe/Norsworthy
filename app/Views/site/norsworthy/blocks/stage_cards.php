<section class="nw-stages" id="<?= esc($block['id'], 'attr') ?>">
  <p class="nw-kicker"><?= esc($b['eyebrow']) ?></p><h2 class="nw-h2s nw-hl"><?= nw_hl($b['title']) ?></h2>
  <div class="nw-stages__grid">
    <?php foreach ($b['items'] ?? [] as $c): ?><div><div class="nw-stages__img" style="<?= nw_bg($c['image']) ?>" <?= nw_role_img($c['image']) ?>></div><p class="l"><?= esc($c['label']) ?></p><h3><?= esc($c['title']) ?></h3><p class="t"><?= esc($c['text']) ?></p></div><?php endforeach ?>
  </div>
</section>
