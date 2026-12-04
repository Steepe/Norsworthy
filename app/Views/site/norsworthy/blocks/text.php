<section class="nw-text" id="<?= esc($block['id'], 'attr') ?>">
  <?php if ($b['title'] !== ''): ?><h2 class="nw-h2s nw-hl"><?= nw_hl($b['title']) ?></h2><?php endif ?>
  <?= nw_text($b['body']) ?>
</section>
