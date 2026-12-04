<?php
/**
 * One Studio field. Recursive for lists.
 * @var array  $field  schema: key, type, label, help, fields (list), options (select)
 * @var mixed  $value
 * @var string $name   input name, e.g. blocks[b_x][data][title]
 * @var int    $depth  list nesting depth (for template placeholders)
 */
use App\Libraries\BlockLibrary;
use App\Libraries\Fields;

$depth = $depth ?? 0;
$value = $value ?? Fields::blank($field);
$id = 'f' . substr(md5($name), 0, 10);
$help = ! empty($field['help']) ? '<small>' . esc($field['help']) . '</small>' : '';
$label = esc($field['label']);
switch ($field['type']):
case 'textarea': case 'heading': case 'html':
    $rows = $field['rows'] ?? ($field['type'] === 'heading' ? 2 : 4); ?>
    <label class="cms-field st-field" for="<?= $id ?>"><?= $label ?> <?= $help ?><textarea id="<?= $id ?>" name="<?= esc($name, 'attr') ?>" rows="<?= (int) $rows ?>" data-summary-source><?= esc((string) $value) ?></textarea></label>
<?php break; case 'number': ?>
    <label class="cms-field st-field st-field--short" for="<?= $id ?>"><?= $label ?> <?= $help ?><input id="<?= $id ?>" type="number" name="<?= esc($name, 'attr') ?>" value="<?= esc((string) $value, 'attr') ?>" min="<?= esc((string) ($field['min'] ?? ''), 'attr') ?>" max="<?= esc((string) ($field['max'] ?? ''), 'attr') ?>" step="<?= esc((string) ($field['step'] ?? 1), 'attr') ?>"></label>
<?php break; case 'toggle': ?>
    <div class="st-field"><input type="hidden" name="<?= esc($name, 'attr') ?>" value="0"><label class="cms-checkbox st-toggle"><input type="checkbox" name="<?= esc($name, 'attr') ?>" value="1"<?= $value ? ' checked' : '' ?>> <?= $label ?></label><?= $help ?></div>
<?php break; case 'select': ?>
    <label class="cms-field st-field" for="<?= $id ?>"><?= $label ?> <?= $help ?><select id="<?= $id ?>" name="<?= esc($name, 'attr') ?>"><?php foreach ($field['options'] as $k => $v): ?><option value="<?= esc((string) $k, 'attr') ?>"<?= (string) $value === (string) $k ? ' selected' : '' ?>><?= esc($v) ?></option><?php endforeach ?></select></label>
<?php break; case 'link': ?>
    <fieldset class="st-group st-field"><legend><?= $label ?></legend><?= $help ?>
      <div class="st-pair">
        <label class="cms-field">Button / link text<textarea rows="1" name="<?= esc($name, 'attr') ?>[label]" data-summary-source><?= esc((string) ($value['label'] ?? '')) ?></textarea></label>
        <label class="cms-field">Goes to <small>/page, full address, mailto: or tel:</small><input name="<?= esc($name, 'attr') ?>[url]" value="<?= esc((string) ($value['url'] ?? ''), 'attr') ?>" list="st-pages"></label>
      </div>
    </fieldset>
<?php break; case 'image': ?>
    <fieldset class="st-group st-field st-image"><legend><?= $label ?></legend><?= $help ?>
      <div class="st-image__row">
        <span class="st-image__thumb" data-thumb style="<?= ($value['src'] ?? '') !== '' ? "background-image:url('" . esc(nw_src($value), 'attr') . "');background-position:" . esc($value['focus'] ?? 'center', 'attr') : '' ?>"></span>
        <div class="st-image__fields">
          <label class="cms-field">Image <small>Pick from Photos &amp; files or type a path.</small><input name="<?= esc($name, 'attr') ?>[src]" value="<?= esc((string) ($value['src'] ?? ''), 'attr') ?>" list="st-media" data-image-src placeholder="assets/media/photo.jpg"></label>
          <label class="cms-field">Image description <small>What the photo shows, for screen readers and search. Leave empty only for purely decorative images.</small><input name="<?= esc($name, 'attr') ?>[alt]" value="<?= esc((string) ($value['alt'] ?? ''), 'attr') ?>" data-image-alt></label>
          <?php if (empty($field['nofocus'])): ?>
          <label class="cms-field st-field--short">Image focus <small>The part of the photo to keep in view when it is cropped.</small><select name="<?= esc($name, 'attr') ?>[focus]" data-image-focus><?php foreach (BlockLibrary::IMAGE_FOCUS as $k => $v): ?><option value="<?= esc($k, 'attr') ?>"<?= ($value['focus'] ?? 'center') === $k ? ' selected' : '' ?>><?= esc($v) ?></option><?php endforeach ?></select></label>
          <?php else: ?><input type="hidden" name="<?= esc($name, 'attr') ?>[focus]" value="center"><?php endif ?>
        </div>
      </div>
    </fieldset>
<?php break; case 'list':
    $ph = '__I' . $depth . '__';
    $itemLabel = $field['item'] ?? 'Item';
    $renderItem = function (string $key, array $item, bool $open) use ($field, $name, $depth, $itemLabel) {
        $summaryKey = $field['summary'] ?? ($field['fields'][0]['key'] ?? '');
        $summary = $item[$summaryKey] ?? '';
        if (is_array($summary)) $summary = $summary['label'] ?? ($summary['alt'] ?? ($summary['src'] ?? ''));
        ob_start(); ?>
        <div class="st-item" data-item data-summary-name="<?= esc($name . '[' . $key . '][' . $summaryKey . ']', 'attr') ?>">
          <div class="st-item__bar">
            <button type="button" class="st-item__toggle" data-toggle aria-expanded="<?= $open ? 'true' : 'false' ?>"><span class="st-item__label"><?= esc($itemLabel) ?></span> <span class="st-item__summary" data-summary><?= esc(mb_strimwidth(trim(str_replace(['*', "\n"], ['', ' '], (string) $summary)), 0, 70, '…')) ?></span></button>
            <span class="st-tools"><button type="button" data-move="-1" title="Move up" aria-label="Move up">↑</button><button type="button" data-move="1" title="Move down" aria-label="Move down">↓</button><button type="button" data-remove title="Remove" aria-label="Remove <?= esc($itemLabel, 'attr') ?>">✕</button></span>
          </div>
          <div class="st-item__body"<?= $open ? '' : ' hidden' ?>>
            <?php foreach ($field['fields'] as $sub): ?>
              <?= view('admin/fields/field', ['field' => $sub, 'value' => $item[$sub['key']] ?? null, 'name' => $name . '[' . $key . '][' . $sub['key'] . ']', 'depth' => $depth + 1], ['saveData' => false]) ?>
            <?php endforeach ?>
          </div>
        </div>
        <?php return ob_get_clean();
    }; ?>
    <fieldset class="st-group st-list st-field" data-list data-placeholder="<?= $ph ?>"><legend><?= $label ?> <span class="st-count" data-count><?= count((array) $value) ?></span></legend><?= $help ?>
      <div class="st-items" data-items>
        <?php foreach (array_values((array) $value) as $i => $item): ?><?= $renderItem('i' . $i, is_array($item) ? $item : [], false) ?><?php endforeach ?>
      </div>
      <template data-template><?= $renderItem($ph, [], true) ?></template>
      <button type="button" class="st-add" data-add>＋ Add <?= esc(mb_strtolower($itemLabel)) ?></button>
    </fieldset>
<?php break; case 'email': ?>
    <label class="cms-field st-field" for="<?= $id ?>"><?= $label ?> <?= $help ?><input id="<?= $id ?>" type="email" name="<?= esc($name, 'attr') ?>" value="<?= esc((string) $value, 'attr') ?>"></label>
<?php break; default: ?>
    <label class="cms-field st-field" for="<?= $id ?>"><?= $label ?> <?= $help ?><input id="<?= $id ?>" name="<?= esc($name, 'attr') ?>" value="<?= esc((string) $value, 'attr') ?>" data-summary-source></label>
<?php endswitch;
