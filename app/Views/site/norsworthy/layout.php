<?php
/**
 * Norsworthy design layout: header, mobile menu, closing CTA band and footer.
 * @var array $meta    title, description, image, url
 * @var string $segment first URL segment of the current page ('' on the home page)
 * @var bool $lightTop  page does not start with a dark photo header
 * @var bool $showCta   page may show the closing call-to-action band
 */
use App\Libraries\SiteData;

$L = SiteData::settings('layout');
$nav = SiteData::navigation();
$seo = SiteData::settings('seo');
$asset = static fn (string $path): string => base_url($path) . '?v=' . substr((string) @hash_file('sha256', FCPATH . $path), 0, 12);
$segment = $segment ?? '';
$menuLinks = array_values(array_filter($nav['header'] ?? [], static fn ($l) => ($l['label'] ?? '') !== ''));
if (($nav['button']['label'] ?? '') !== '') $menuLinks[] = $nav['button'];
$footerCols = [];
foreach ($nav['footer'] ?? [] as $col) {
    $links = $col['links'] ?? [];
    if (($col['source'] ?? '') !== '') {
        $links = array_map(static fn ($i) => ['label' => $i['title'], 'url' => $i['url']], SiteData::items($col['source']));
    }
    $footerCols[] = ['title' => $col['title'] ?? '', 'links' => $links];
}
$metaTitle = $meta['title'] ?? ($seo['site_name'] ?? '');
$metaDesc = ($meta['description'] ?? '') ?: ($seo['description'] ?? '');
$metaImage = nw_src(($meta['image']['src'] ?? '') ? $meta['image'] : ($seo['share_image'] ?? ''));
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($metaTitle) ?></title>
  <?php if ($metaDesc !== ''): ?><meta name="description" content="<?= esc($metaDesc, 'attr') ?>"><?php endif ?>
  <meta property="og:title" content="<?= esc($metaTitle, 'attr') ?>">
  <?php if ($metaDesc !== ''): ?><meta property="og:description" content="<?= esc($metaDesc, 'attr') ?>"><?php endif ?>
  <?php if ($metaImage !== ''): ?><meta property="og:image" content="<?= esc($metaImage, 'attr') ?>"><?php endif ?>
  <meta property="og:url" content="<?= esc(current_url(), 'attr') ?>">
  <?php if (! empty($meta['noindex'])): ?><meta name="robots" content="noindex"><?php endif ?>
  <link rel="preload" href="<?= base_url('assets/fonts/geist-latin.woff2') ?>" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="<?= esc($asset('assets/norsworthy.css'), 'attr') ?>">
  <?php if (($L['logo']['src'] ?? '') !== ''): ?><link rel="icon" href="<?= esc(nw_src($L['logo']), 'attr') ?>"><?php endif ?>
</head>
<body class="<?= ! empty($lightTop) ? 'nw-light-top' : '' ?>">
<a class="nw-skip" href="#main"><?= esc($L['skip_label']) ?></a>
<div class="nw-page">

<header class="nw-header<?= ! empty($lightTop) ? ' is-solid' : '' ?>">
  <div class="nw-header__bar">
    <a class="nw-brand" href="<?= site_url('/') ?>">
      <?php if (($L['logo']['src'] ?? '') !== ''): ?><img src="<?= esc(nw_src($L['logo']), 'attr') ?>" alt="<?= esc(nw_alt($L['logo']), 'attr') ?>" width="34" height="34"><?php endif ?>
      <span class="nw-brand__name"><?= esc($L['brand_name']) ?><?php if ($L['brand_suffix'] !== ''): ?><span> <?= esc($L['brand_suffix']) ?></span><?php endif ?></span>
    </a>
    <nav class="nw-nav" aria-label="Main">
      <?php foreach ($nav['header'] ?? [] as $link): if (($link['label'] ?? '') === '') continue; $on = nw_is_current($link['url'], $segment); ?>
        <a href="<?= esc(nw_url($link['url']), 'attr') ?>"<?= $on ? ' class="is-active" aria-current="page"' : '' ?>><?= esc($link['label']) ?></a>
      <?php endforeach ?>
    </nav>
    <div class="nw-header__end">
      <?php if (($nav['button']['label'] ?? '') !== ''): ?>
        <a class="nw-header__cta" href="<?= esc(nw_url($nav['button']['url']), 'attr') ?>"><?= esc($nav['button']['label']) ?><span class="nw-arrow" aria-hidden="true">↗</span></a>
      <?php endif ?>
      <button class="nw-menu-btn" type="button" aria-expanded="false" aria-controls="nw-menu" data-open="<?= esc($L['menu_label'], 'attr') ?>" data-close="<?= esc($L['close_label'], 'attr') ?>"><?= esc($L['menu_label']) ?></button>
    </div>
  </div>
</header>

<div class="nw-menu" id="nw-menu">
  <nav aria-label="Mobile">
    <?php foreach ($menuLinks as $i => $link): ?>
      <a href="<?= esc(nw_url($link['url']), 'attr') ?>"><span><?= sprintf('%02d', $i + 1) ?></span><?= esc($link['label']) ?></a>
    <?php endforeach ?>
  </nav>
  <?php if (($L['email'] ?? '') !== ''): ?><a class="nw-menu__email" href="mailto:<?= esc($L['email'], 'attr') ?>"><?= esc($L['email']) ?></a><?php endif ?>
</div>

<main id="main">
<?= $this->renderSection('content') ?>
</main>

<?php if (! empty($showCta) && ! empty($L['cta_show'])): ?>
<section class="nw-cta" aria-label="<?= esc(strip_tags(str_replace('*', '', (string) $L['cta_eyebrow'])), 'attr') ?>">
  <div class="nw-cta__box" data-reveal>
    <div><span class="nw-mono"><?= esc($L['cta_eyebrow']) ?></span><h2 class="nw-hl"><?= nw_hl($L['cta_title']) ?></h2></div>
    <div class="nw-cta__links">
      <?php foreach ($L['cta_links'] ?? [] as $link): if (($link['label'] ?? '') === '') continue; ?>
        <a href="<?= esc(nw_url($link['url']), 'attr') ?>"><?= esc($link['label']) ?><span class="nw-arrow" aria-hidden="true">↗</span></a>
      <?php endforeach ?>
    </div>
  </div>
</section>
<?php endif ?>

<footer class="nw-footer">
  <div class="nw-footer__top">
    <div class="nw-footer__intro">
      <p class="nw-footer__title nw-hl"><?= nw_hl($L['footer_title']) ?></p>
      <?php if (! empty($L['footer_email_show']) && ($L['email'] ?? '') !== ''): ?>
        <a class="nw-footer__mail" href="mailto:<?= esc($L['email'], 'attr') ?>"><?= esc($L['email']) ?><span aria-hidden="true">↗</span></a>
      <?php endif ?>
    </div>
    <div class="nw-footer__cols">
      <?php foreach ($footerCols as $col): if (! $col['links'] && $col['title'] === '') continue; ?>
        <div class="nw-footer__col">
          <span><?= esc($col['title']) ?></span>
          <?php foreach ($col['links'] as $link): if (($link['label'] ?? '') === '') continue; ?>
            <a href="<?= esc(nw_url($link['url']), 'attr') ?>"><?= esc($link['label']) ?></a>
          <?php endforeach ?>
        </div>
      <?php endforeach ?>
    </div>
  </div>
  <div class="nw-footer__base">
    <span><?= esc(nw_tpl($L['copyright'], ['year' => date('Y')])) ?></span>
    <?php if (($L['staff_link']['label'] ?? '') !== ''): ?><a href="<?= esc(nw_url($L['staff_link']['url']), 'attr') ?>" rel="nofollow"><?= esc($L['staff_link']['label']) ?></a><?php endif ?>
  </div>
  <?php if (($L['wordmark'] ?? '') !== ''): ?><div class="nw-footer__word" aria-hidden="true"><?= esc($L['wordmark']) ?></div><?php endif ?>
</footer>
</div>
<script src="<?= esc($asset('assets/norsworthy.js'), 'attr') ?>" defer></script>
</body>
</html>
