/* Norsworthy Farms — site behaviour ported from the Claude Design export. No dependencies. */
(function () {
  'use strict';
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- header: transparent over dark tops, solid once scrolled ---------- */
  var header = $('.nw-header');
  var menu = $('.nw-menu');
  var menuBtn = $('.nw-menu-btn');
  var lightTop = document.body.classList.contains('nw-light-top');
  function paintHeader() {
    if (!header) return;
    var open = menu && menu.classList.contains('is-open');
    header.classList.toggle('is-solid', !open && (lightTop || window.scrollY > 40));
  }
  if (menuBtn && menu) {
    menuBtn.addEventListener('click', function () {
      var open = !menu.classList.contains('is-open');
      menu.classList.toggle('is-open', open);
      document.body.classList.toggle('nw-menu-open', open);
      menuBtn.textContent = open ? menuBtn.getAttribute('data-close') : menuBtn.getAttribute('data-open');
      menuBtn.setAttribute('aria-expanded', String(open));
      paintHeader();
    });
    $$('a', menu).forEach(function (a) { a.addEventListener('click', function () { if (menu.classList.contains('is-open')) menuBtn.click(); }); });
    window.addEventListener('resize', function () { if (window.innerWidth >= 1040 && menu.classList.contains('is-open')) menuBtn.click(); });
  }

  /* ---------- scroll-driven pieces ---------- */
  var journey = $('.nw-journey');
  var track = journey && $('.nw-journey__track', journey);
  var jdots = journey ? $$('.nw-journey__dots > div', journey) : [];
  var raf = null;
  function onScroll() {
    if (raf) return;
    raf = requestAnimationFrame(function () {
      raf = null;
      paintHeader();
      if (journey && track) {
        var r = journey.getBoundingClientRect();
        var span = r.height - window.innerHeight;
        var p = span > 0 ? Math.max(0, Math.min(1, -r.top / span)) : 0;
        track.style.setProperty('--p', p.toFixed(4));
        var n = jdots.length || 1;
        jdots.forEach(function (d, i) {
          var fill = Math.max(0, Math.min(1, p * n - i));
          var bar = d.querySelector('i');
          if (bar) bar.style.width = (fill * 100).toFixed(1) + '%';
          d.classList.toggle('is-on', fill > 0);
        });
      }
    });
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  window.addEventListener('resize', onScroll);
  onScroll();

  /* ---------- home hero ---------- */
  var hero = $('.nw-hero');
  if (hero) {
    var slides = $$('.nw-hero__slide', hero);
    var dots = $$('.nw-hero__dot', hero);
    var ms = Math.max(2, parseFloat(hero.getAttribute('data-interval')) || 6.5) * 1000;
    var cur = 0, timer = null;
    hero.style.setProperty('--dur', ms / 1000 + 's');
    var show = function (i) {
      cur = (i + slides.length) % slides.length;
      slides.forEach(function (s, k) { s.classList.toggle('is-on', k === cur); });
      dots.forEach(function (d, k) {
        d.classList.toggle('is-on', k === cur);
        d.setAttribute('aria-current', k === cur ? 'true' : 'false');
        var b = d.querySelector('b');
        if (b && k === cur) { var c = b.cloneNode(); b.parentNode.replaceChild(c, b); }
      });
    };
    var start = function () { clearInterval(timer); if (slides.length > 1) timer = setInterval(function () { show(cur + 1); }, ms); };
    dots.forEach(function (d, k) { d.addEventListener('click', function () { show(k); start(); }); });
    show(0); start();
    setTimeout(function () { hero.classList.add('is-in'); }, reduce ? 0 : 150);
    setTimeout(function () { hero.classList.add('is-full'); }, reduce ? 0 : 1700);
  }

  /* ---------- services accordion ---------- */
  $$('.nw-acc').forEach(function (acc) {
    var items = $$('.nw-acc__item', acc);
    items.forEach(function (it) {
      var on = function () { items.forEach(function (o) { o.classList.toggle('is-on', o === it); }); };
      it.addEventListener('mouseenter', on);
      it.addEventListener('focus', on);
    });
  });

  /* ---------- projects rail ---------- */
  $$('[data-rail]').forEach(function (sec) {
    var rail = $('.nw-rail', sec);
    $$('[data-rail-dir]', sec).forEach(function (b) {
      b.addEventListener('click', function () { rail.scrollBy({ left: 640 * parseInt(b.getAttribute('data-rail-dir'), 10), behavior: 'smooth' }); });
    });
  });

  /* ---------- filters (projects, news) ---------- */
  $$('[data-filter-group]').forEach(function (group) {
    var scope = group.closest('section') || document;
    var chips = $$('[data-filter]', group);
    chips.forEach(function (chip) {
      chip.addEventListener('click', function () {
        var f = chip.getAttribute('data-filter');
        chips.forEach(function (c) { var on = c === chip; c.classList.toggle('is-on', on); c.setAttribute('aria-pressed', String(on)); });
        $$('[data-category]', scope).forEach(function (card) { card.hidden = f !== '*' && card.getAttribute('data-category') !== f; });
      });
    });
  });

  /* ---------- copy link ---------- */
  $$('[data-copy-link]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      try { navigator.clipboard.writeText(location.href); } catch (e) {}
      var label = btn.textContent;
      btn.textContent = btn.getAttribute('data-copied');
      setTimeout(function () { btn.textContent = label; }, 2000);
    });
  });

  /* ---------- contact form: topic chips, placeholder, validation ---------- */
  $$('.nw-form').forEach(function (form) {
    var input = $('input[name="subject"]', form);
    var msg = $('textarea[name="message"]', form);
    var chips = $$('[data-topic]', form);
    chips.forEach(function (chip) {
      chip.addEventListener('click', function () {
        chips.forEach(function (c) { var on = c === chip; c.classList.toggle('is-on', on); c.setAttribute('aria-pressed', String(on)); });
        if (input) input.value = chip.getAttribute('data-topic');
        if (msg && chip.getAttribute('data-placeholder') !== null) msg.setAttribute('placeholder', chip.getAttribute('data-placeholder'));
      });
    });
    var err = $('.nw-form__error', form);
    form.addEventListener('submit', function (e) {
      var name = ($('input[name="name"]', form) || {}).value || '';
      var email = ($('input[name="email"]', form) || {}).value || '';
      var consent = $('input[name="consent"]', form);
      var bad = !name.trim() || !/^\S+@\S+\.\S+$/.test(email) || (msg && msg.value.trim().length < 10) || (consent && !consent.checked);
      if (bad && err) {
        e.preventDefault();
        err.textContent = err.getAttribute('data-message');
        err.hidden = false;
        err.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'center' });
      }
    });
  });

  /* ---------- reveal on scroll ---------- */
  if ('IntersectionObserver' in window && !reduce) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.remove('nw-pre'); io.unobserve(en.target); }
      });
    }, { rootMargin: '0px 0px -6% 0px', threshold: 0.05 });
    var vh = window.innerHeight;
    $$('[data-reveal]').forEach(function (el) {
      if (el.getBoundingClientRect().top < vh) return;
      el.classList.add('nw-pre');
      // next frame so the hidden state is painted before the transition is enabled
      requestAnimationFrame(function () { el.classList.add('nw-rv'); });
      io.observe(el);
    });
  }
})();
