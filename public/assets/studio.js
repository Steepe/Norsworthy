/* Studio editor behaviour: open/close, move, remove, hide, add sections and list items, live summaries. */
(function () {
  'use strict';
  var uid = 0;
  function key(prefix) { uid += 1; return prefix + Date.now().toString(36) + uid; }
  function closest(el, sel) { return el && el.closest ? el.closest(sel) : null; }
  function own(container, sel) {
    return Array.prototype.filter.call(container.children, function (c) { return c.matches(sel); });
  }

  // Rewrite placeholder keys in a template's HTML (names, ids, labels) and return the first element.
  function fromTemplate(tpl, replacements) {
    var html = tpl.innerHTML;
    Object.keys(replacements).forEach(function (ph) { html = html.split(ph).join(replacements[ph]); });
    var box = document.createElement('div');
    box.innerHTML = html.trim();
    var el = box.firstElementChild;
    // Make generated ids unique so labels stay linked.
    el.querySelectorAll('[id]').forEach(function (n) {
      var old = n.id, fresh = old + '_' + key('');
      n.id = fresh;
      el.querySelectorAll('label[for="' + old + '"]').forEach(function (l) { l.htmlFor = fresh; });
    });
    return el;
  }

  function cleanText(s) { return String(s || '').replace(/\*/g, '').replace(/\s+/g, ' ').trim(); }
  function clip(s, n) { return s.length > n ? s.slice(0, n - 1) + '…' : s; }

  // The summary in a card head follows the field named in data-summary-name (text, link label or image alt/src).
  function updateSummary(container, el) {
    var name = container.getAttribute('data-summary-name');
    if (!name || !el.name || [name, name + '[label]', name + '[alt]', name + '[src]'].indexOf(el.name) === -1) return;
    var target = container.querySelector(':scope > .st-block__head [data-summary], :scope > .st-item__bar [data-summary]');
    if (target) target.textContent = clip(cleanText(el.value), container.matches('[data-item]') ? 70 : 90);
  }

  function updateCount(list) {
    var count = list.querySelector(':scope > legend [data-count]');
    var items = list.querySelector(':scope > [data-items]');
    if (count && items) count.textContent = own(items, '[data-item]').length;
  }

  function updateMoveButtons(container, sel) {
    var rows = own(container, sel);
    rows.forEach(function (row, i) {
      var tools = row.querySelector(':scope > .st-block__head .st-tools, :scope > .st-item__bar .st-tools');
      if (!tools) return;
      var up = tools.querySelector('[data-move="-1"]'), down = tools.querySelector('[data-move="1"]');
      if (up) up.disabled = i === 0;
      if (down) down.disabled = i === rows.length - 1;
    });
  }

  function refreshAll(scope) {
    (scope || document).querySelectorAll('[data-blocks]').forEach(function (b) { updateMoveButtons(b, '[data-block]'); });
    (scope || document).querySelectorAll('[data-items]').forEach(function (b) { updateMoveButtons(b, '[data-item]'); });
    var blocks = document.querySelector('[data-blocks]'), empty = document.querySelector('[data-blocks-empty]');
    if (blocks && empty) empty.hidden = own(blocks, '[data-block]').length > 0;
  }

  function setThumb(fieldset) {
    var src = fieldset.querySelector('[data-image-src]'), thumb = fieldset.querySelector('[data-thumb]'), focus = fieldset.querySelector('[data-image-focus]');
    if (!src || !thumb) return;
    var v = src.value.trim();
    if (!v) { thumb.removeAttribute('style'); return; }
    var url = /^(https?:)?\/\//.test(v) || v.charAt(0) === '/' ? v : (document.body.dataset.base || '/') + v;
    thumb.style.backgroundImage = 'url("' + url.replace(/"/g, '%22') + '")';
    thumb.style.backgroundPosition = focus ? focus.value : 'center';
  }

  var dirty = false;

  document.addEventListener('click', function (e) {
    var btn = e.target.closest('button');
    if (!btn) return;
    var row = closest(btn, '[data-item]') && closest(btn, '.st-item__bar') ? closest(btn, '[data-item]') : closest(btn, '[data-block]');

    if (btn.hasAttribute('data-toggle')) {
      var holder = closest(btn, '[data-item], [data-block]');
      var body = holder.querySelector(':scope > .st-block__body, :scope > .st-item__body');
      var open = btn.getAttribute('aria-expanded') !== 'true';
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (body) body.hidden = !open;
      return;
    }
    if (btn.hasAttribute('data-move') && row) {
      var dir = parseInt(btn.getAttribute('data-move'), 10);
      var sel = row.matches('[data-item]') ? '[data-item]' : '[data-block]';
      var sib = dir < 0 ? row.previousElementSibling : row.nextElementSibling;
      while (sib && !sib.matches(sel)) sib = dir < 0 ? sib.previousElementSibling : sib.nextElementSibling;
      if (sib) { dir < 0 ? row.parentNode.insertBefore(row, sib) : row.parentNode.insertBefore(sib, row); dirty = true; }
      refreshAll();
      btn.focus();
      return;
    }
    if (btn.hasAttribute('data-remove') && row) {
      var isItem = row.matches('[data-item]');
      var name = isItem ? 'this item' : 'the “' + (row.querySelector('.st-block__type') || {}).textContent + '” section';
      if (!window.confirm('Remove ' + name + '? It is only deleted when you save.')) return;
      var list = closest(row, '[data-list]');
      row.remove();
      if (list) updateCount(list);
      refreshAll();
      dirty = true;
      return;
    }
    if (btn.hasAttribute('data-hide') && row) {
      var input = row.querySelector(':scope > [data-hidden-input]');
      var hidden = input.value !== '1';
      input.value = hidden ? '1' : '0';
      row.classList.toggle('is-hidden', hidden);
      btn.textContent = hidden ? 'Show' : 'Hide';
      var badge = row.querySelector(':scope > .st-block__head [data-hidden-badge]');
      if (badge) badge.hidden = !hidden;
      dirty = true;
      return;
    }
    if (btn.hasAttribute('data-add')) {
      var listEl = closest(btn, '[data-list]');
      var tpl = listEl.querySelector(':scope > template[data-template]');
      var items = listEl.querySelector(':scope > [data-items]');
      var reps = {};
      reps[listEl.getAttribute('data-placeholder')] = key('n');
      var item = fromTemplate(tpl, reps);
      items.appendChild(item);
      updateCount(listEl);
      refreshAll(listEl);
      var first = item.querySelector('input:not([type=hidden]), textarea, select');
      if (first) first.focus();
      dirty = true;
      return;
    }
    if (btn.hasAttribute('data-add-block-button')) {
      var select = document.querySelector('[data-add-block]');
      var type = select && select.value;
      if (!type) { select && select.focus(); return; }
      var t = document.querySelector('template[data-block-template="' + type + '"]');
      if (!t) return;
      var k = key('n');
      var block = fromTemplate(t, { '__B__': k, '__ID__': type.replace(/_/g, '-') + '-' + Math.random().toString(16).slice(2, 8) });
      block.classList.add('is-new');
      document.querySelector('[data-blocks]').appendChild(block);
      refreshAll();
      block.scrollIntoView({ behavior: 'smooth', block: 'start' });
      select.value = '';
      dirty = true;
    }
  });

  document.addEventListener('input', function (e) {
    var el = e.target;
    dirty = true;
    var holder = closest(el, '[data-item], [data-block]');
    while (holder) {
      updateSummary(holder, el);
      holder = closest(holder.parentElement, '[data-item], [data-block]');
    }
    if (el.matches('[data-image-src]')) setThumb(closest(el, '.st-image'));
  });

  document.addEventListener('change', function (e) {
    var el = e.target;
    if (el.matches('[data-image-focus], [data-image-src]')) setThumb(closest(el, '.st-image'));
    if (el.matches('[data-type-select]')) {
      var type = el.value;
      document.querySelectorAll('[data-type-fields]').forEach(function (n) { n.hidden = n.getAttribute('data-type-fields') !== type; });
      document.querySelectorAll('[data-type-show]').forEach(function (n) { n.hidden = n.getAttribute('data-type-show').split(' ').indexOf(type) === -1; });
      var path = el.options[el.selectedIndex].getAttribute('data-path');
      document.querySelectorAll('[data-type-path]').forEach(function (n) { n.textContent = path; });
    }
  });

  document.addEventListener('submit', function (e) {
    if (e.target.matches('[data-studio-form]')) dirty = false;
  });
  window.addEventListener('beforeunload', function (e) {
    if (dirty && document.querySelector('[data-studio-form]')) { e.preventDefault(); e.returnValue = ''; }
  });

  document.addEventListener('DOMContentLoaded', function () {
    refreshAll();
    var sel = document.querySelector('[data-add-block]');
    if (sel) sel.addEventListener('change', function () { if (sel.value) document.querySelector('[data-add-block-button]').click(); });
  });
})();
