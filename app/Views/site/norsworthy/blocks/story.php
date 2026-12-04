<section class="nw-story" id="<?= esc($block['id'], 'attr') ?>">
  <div><p class="nw-kicker"><?= esc($b['eyebrow']) ?></p><h2 class="nw-h2s nw-hl"><?= nw_hl($b['title']) ?></h2><?php if (! empty($b['show_bars'])): ?><div class="nw-bars" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span></div><?php endif ?></div>
  <div class="nw-story__body"><?= nw_text($b['body']) ?></div>
</section>
