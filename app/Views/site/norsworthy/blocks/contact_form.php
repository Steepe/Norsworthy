<?php
$topics = array_values(array_filter($b['topics'] ?? [], static fn ($t) => ($t['label'] ?? '') !== ''));
$labels = array_column($topics, 'label');
$requested = (string) (old('subject') ?: service('request')->getGet('type'));
$selected = in_array($requested, $labels, true) ? $requested : ($labels[0] ?? '');
$selectedTopic = $topics[array_search($selected, $labels, true) ?: 0] ?? ['placeholder' => ''];
$sent = session('contact_sent');
$error = session('contact_error');
$req = '<span class="nw-req" aria-hidden="true">*</span>';
?>
<section class="nw-contact" id="<?= esc($block['id'], 'attr') ?>">
  <div>
    <p class="nw-kicker"><?= esc($b['eyebrow']) ?></p>
    <h2 class="nw-h2s nw-hl"><?= nw_hl($b['title']) ?></h2>
    <?php if ($b['intro'] !== ''): ?><p class="nw-contact__intro"><?= esc($b['intro']) ?></p><?php endif ?>
    <?php if ($b['details']): ?>
    <div class="nw-cfacts">
      <?php foreach ($b['details'] as $d): ?><div><span><?= esc($d['label']) ?></span><?php if ($d['url'] !== ''): ?><a href="<?= esc(nw_url($d['url']), 'attr') ?>"><?= esc($d['value']) ?></a><?php else: ?><b><?= esc($d['value']) ?></b><?php endif ?></div><?php endforeach ?>
    </div>
    <?php endif ?>
  </div>

  <?php if (is_array($sent)): ?>
  <div class="nw-thanks" role="status" tabindex="-1" id="enquiry-sent">
    <div class="nw-bars" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span></div>
    <h3><?= esc(nw_tpl($b['thanks_title'], ['name' => $sent['first_name'] ?? ''])) ?></h3>
    <p><?= esc(nw_tpl($b['thanks_text'], ['topic' => mb_strtolower((string) ($sent['topic'] ?? '')), 'email' => $sent['email'] ?? ''])) ?></p>
    <a href="<?= esc(current_url(), 'attr') ?>#<?= esc($block['id'], 'attr') ?>"><?= esc($b['again']) ?></a>
  </div>
  <?php else: ?>
  <form class="nw-form" method="post" action="<?= site_url('contact') ?>" novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="return_to" value="<?= esc('/' . trim(service('uri')->getPath(), '/'), 'attr') ?>">
    <input type="hidden" name="block" value="<?= esc($block['id'], 'attr') ?>">
    <input type="hidden" name="page" value="<?= esc((string) ($page['slug'] ?? 'contact'), 'attr') ?>">
    <input type="hidden" name="subject" value="<?= esc($selected, 'attr') ?>">
    <div class="nw-hp" aria-hidden="true"><label>Leave this field empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
    <?php if ($topics): ?>
    <p class="nw-form__q" id="<?= esc($block['id'], 'attr') ?>-topic"><?= esc($b['topic_label']) ?> <?= $req ?></p>
    <div class="nw-chips" role="group" aria-labelledby="<?= esc($block['id'], 'attr') ?>-topic">
      <?php foreach ($topics as $t): $on = $t['label'] === $selected; ?><button type="button" class="nw-chip<?= $on ? ' is-on' : '' ?>" aria-pressed="<?= $on ? 'true' : 'false' ?>" data-topic="<?= esc($t['label'], 'attr') ?>" data-placeholder="<?= esc($t['placeholder'], 'attr') ?>"><?= esc($t['label']) ?></button><?php endforeach ?>
    </div>
    <?php endif ?>
    <div class="nw-form__error" role="alert" data-message="<?= esc($b['error'], 'attr') ?>"<?= $error ? '' : ' hidden' ?>><?= esc((string) $error) ?></div>
    <div class="nw-form__grid">
      <label class="f"><?= esc($b['name_label']) ?> <?= $req ?><input name="name" value="<?= esc((string) old('name'), 'attr') ?>" required autocomplete="name" maxlength="120"></label>
      <label class="f"><?= esc($b['email_label']) ?> <?= $req ?><input type="email" name="email" value="<?= esc((string) old('email'), 'attr') ?>" required autocomplete="email" maxlength="191"></label>
      <label class="f"><?= esc($b['phone_label']) ?><input name="phone" value="<?= esc((string) old('phone'), 'attr') ?>" autocomplete="tel" maxlength="60"></label>
      <label class="f"><?= esc($b['company_label']) ?><input name="company" value="<?= esc((string) old('company'), 'attr') ?>" autocomplete="organization" maxlength="150"></label>
    </div>
    <label class="f"><?= esc($b['message_label']) ?> <?= $req ?><textarea name="message" rows="6" required minlength="10" maxlength="5000" placeholder="<?= esc($selectedTopic['placeholder'] ?? '', 'attr') ?>"><?= esc((string) old('message')) ?></textarea></label>
    <?php if (trim((string) $b['consent']) !== ''): ?><label class="nw-consent"><input type="checkbox" name="consent" value="1" required<?= old('consent') ? ' checked' : '' ?>><span><?= esc($b['consent']) ?></span></label><?php endif ?>
    <button type="submit"><?= esc($b['button']) ?> <span aria-hidden="true">→</span></button>
  </form>
  <?php endif ?>
</section>
