<?php
/**
 * One section card in the page editor.
 * @var array  $block  id, type, hidden, data
 * @var string $key    form key (or __B__ in templates)
 * @var bool   $open
 */
use App\Libraries\BlockLibrary;
use App\Libraries\SiteData;

$def = BlockLibrary::type($block['type']);
$data = BlockLibrary::withDefaults($block['type'], $block['data'] ?? []);
$prefix = 'blocks[' . $key . ']';
$summary = $data[$def['summary'] ?? ''] ?? '';
if (is_array($summary)) {
    $summary = array_is_list($summary) ? implode(', ', array_map(static fn ($w) => is_array($w) ? (string) reset($w) : (string) $w, $summary)) : ($summary['label'] ?? '');
}
$counts = [];
foreach ($def['fields'] as $f) {
    if ($f['type'] === 'list') $counts[] = count($data[$f['key']] ?? []) . ' ' . mb_strtolower($f['label']);
}
$source = $def['source'] ?? null;
$sourceInfo = $source ? BlockLibrary::COLLECTIONS[$source] : null;
$hidden = ! empty($block['hidden']);
?>
<article class="st-block<?= $hidden ? ' is-hidden' : '' ?>" data-block data-type="<?= esc($block['type'], 'attr') ?>" data-summary-name="<?= esc($prefix . '[data][' . ($def['summary'] ?? '') . ']', 'attr') ?>">
  <input type="hidden" name="<?= $prefix ?>[id]" value="<?= esc($block['id'], 'attr') ?>">
  <input type="hidden" name="<?= $prefix ?>[type]" value="<?= esc($block['type'], 'attr') ?>">
  <input type="hidden" name="<?= $prefix ?>[hidden]" value="<?= $hidden ? '1' : '0' ?>" data-hidden-input>
  <div class="st-block__head">
    <button type="button" class="st-block__toggle" data-toggle aria-expanded="<?= $open ? 'true' : 'false' ?>">
      <span class="st-block__type"><?= esc($def['label']) ?></span>
      <span class="st-block__summary" data-summary><?= esc(mb_strimwidth(trim(str_replace(['*', "\n"], ['', ' '], (string) $summary)), 0, 90, '…')) ?></span>
      <span class="st-block__meta">
        <?php foreach ($counts as $c): ?><span class="st-badge"><?= esc($c) ?></span><?php endforeach ?>
        <?php if ($sourceInfo): ?><span class="st-badge st-badge--source">From <?= esc($sourceInfo['label']) ?> · <?= count(SiteData::items($source)) ?> published</span><?php endif ?>
        <span class="st-badge st-badge--hidden" data-hidden-badge<?= $hidden ? '' : ' hidden' ?>>Hidden</span>
      </span>
    </button>
    <span class="st-tools">
      <button type="button" data-move="-1" title="Move up" aria-label="Move section up">↑</button>
      <button type="button" data-move="1" title="Move down" aria-label="Move section down">↓</button>
      <button type="button" data-hide title="Hide or show on the website" aria-label="Hide or show section"><?= $hidden ? 'Show' : 'Hide' ?></button>
      <button type="button" data-remove title="Remove section" aria-label="Remove section">✕</button>
    </span>
  </div>
  <div class="st-block__body"<?= $open ? '' : ' hidden' ?>>
    <p class="st-block__desc"><?= esc($def['description']) ?></p>
    <?php if ($sourceInfo): ?>
      <p class="st-source">The items in this section come from the <b><?= esc($sourceInfo['label']) ?></b> collection, in the order set there. <a href="<?= site_url('admin/pages?tab=' . $sourceInfo['tab']) ?>" target="_blank" rel="noopener">Manage <?= esc(mb_strtolower($sourceInfo['label'])) ?> →</a></p>
    <?php endif ?>
    <?php foreach ($def['fields'] as $field): ?>
      <?= view('admin/fields/field', ['field' => $field, 'value' => $data[$field['key']] ?? null, 'name' => $prefix . '[data][' . $field['key'] . ']', 'depth' => 0], ['saveData' => false]) ?>
    <?php endforeach ?>
  </div>
</article>
