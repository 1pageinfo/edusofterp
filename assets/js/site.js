/* EdusoftERP — site script (no dependencies). */
(function () {
  var d = document;

  // Mobile menu
  var burger = d.querySelector('.burger'), nav = d.getElementById('nav');
  if (burger && nav) {
    burger.addEventListener('click', function () {
      var open = nav.classList.toggle('open');
      d.body.classList.toggle('nav-open', open);
      burger.setAttribute('aria-expanded', open);
      burger.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    });
  }

  // Dropdowns: click to toggle (touch + keyboard), close on outside click / Escape
  d.querySelectorAll('.dd-btn').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      var li = btn.parentNode, open = !li.classList.contains('open');
      d.querySelectorAll('.dd.open').forEach(function (o) { if (o !== li) { o.classList.remove('open'); o.firstElementChild.setAttribute('aria-expanded', 'false'); } });
      li.classList.toggle('open', open);
      btn.setAttribute('aria-expanded', open);
    });
  });
  d.addEventListener('click', function () { d.querySelectorAll('.dd.open').forEach(function (o) { o.classList.remove('open'); }); });
  d.addEventListener('keydown', function (e) { if (e.key === 'Escape') d.querySelectorAll('.dd.open').forEach(function (o) { o.classList.remove('open'); }); });

  // Enquiry forms -> WhatsApp message to the sales desk (works on any static host)
  d.querySelectorAll('form[data-wa]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!form.reportValidity()) return;
      var lines = ['*' + form.dataset.wa + '*'];
      Array.prototype.forEach.call(form.elements, function (el) {
        if (!el.name || el.type === 'checkbox' || el.type === 'submit' || !el.value.trim()) return;
        var lab = form.querySelector('label[for="' + el.id + '"]');
        lines.push((lab ? lab.textContent.replace('*', '').trim() : el.name) + ': ' + el.value.trim());
      });
      window.open('https://wa.me/919870786783?text=' + encodeURIComponent(lines.join('\n')), '_blank', 'noopener');
      var ok = form.querySelector('.form-ok');
      if (ok) ok.classList.add('show');
      form.reset();
    });
  });

  // Home hero slider: autoplay is driven by the active tab's progress-bar animation,
  // so pausing (hover / focus) freezes both. No autoplay when reduced motion is on.
  var hs = d.getElementById('hero-slider');
  if (hs) {
    var slides = hs.querySelectorAll('.hs-slide'), tabs = hs.querySelectorAll('.hs-tab'), photos = hs.querySelectorAll('.hs-photos img'), cur = 0;
    var go = function (n) {
      n = (n + slides.length) % slides.length;
      if (n === cur) return;
      slides[cur].classList.remove('is-active'); slides[cur].setAttribute('aria-hidden', 'true');
      tabs[cur].classList.remove('is-active'); tabs[cur].setAttribute('aria-selected', 'false');
      cur = n;
      slides[cur].classList.add('is-active'); slides[cur].removeAttribute('aria-hidden');
      tabs[cur].classList.add('is-active'); tabs[cur].setAttribute('aria-selected', 'true');
      photos.forEach(function (p, k) { p.classList.toggle('is-on', k === cur); });
    };
    tabs.forEach(function (t, k) {
      t.addEventListener('click', function () { go(k); });
      t.addEventListener('animationend', function () { if (k === cur) go(cur + 1); });
      t.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') { go(cur + (e.key === 'ArrowRight' ? 1 : -1)); tabs[cur].focus(); }
      });
    });
    hs.querySelectorAll('.hs-arrow').forEach(function (b) { b.addEventListener('click', function () { go(cur + +b.dataset.dir); }); });
    var pause = function () { hs.classList.add('paused'); }, play = function () { hs.classList.remove('paused'); };
    hs.addEventListener('mouseenter', pause); hs.addEventListener('mouseleave', play);
    hs.addEventListener('focusin', pause); hs.addEventListener('focusout', play);
    var x0 = null;
    hs.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
    hs.addEventListener('touchend', function (e) {
      if (x0 === null) return;
      var dx = e.changedTouches[0].clientX - x0; x0 = null;
      if (Math.abs(dx) > 50) go(cur + (dx < 0 ? 1 : -1));
    });
  }

  // Header shadow once the page scrolls
  var hdr = d.getElementById('hdr');
  if (hdr) {
    var onScroll = function () { hdr.classList.toggle('scrolled', window.scrollY > 8); };
    window.addEventListener('scroll', onScroll, { passive: true }); onScroll();
  }
  d.querySelectorAll('.mega').forEach(function (m) { m.addEventListener('click', function (e) { e.stopPropagation(); }); });

  // Tabs: <div data-tabs> with .tab buttons (aria-controls) and .tpanel panels
  d.querySelectorAll('[data-tabs]').forEach(function (box) {
    var btns = box.querySelectorAll('[role=tab]');
    btns.forEach(function (b) {
      b.addEventListener('click', function () {
        btns.forEach(function (x) {
          var on = x === b; x.setAttribute('aria-selected', on);
          var p = d.getElementById(x.getAttribute('aria-controls')); if (p) p.hidden = !on;
        });
      });
    });
  });

  // Blog category filter
  var flt = d.querySelector('[data-filter-group]');
  if (flt) {
    flt.querySelectorAll('[data-filter]').forEach(function (c) {
      c.addEventListener('click', function () {
        var f = c.dataset.filter;
        flt.querySelectorAll('[data-filter]').forEach(function (x) { x.setAttribute('aria-pressed', x === c); });
        d.querySelectorAll('[data-cat]').forEach(function (p) { p.hidden = f !== 'all' && p.dataset.cat !== f; });
      });
    });
  }

  // Site search (Ctrl+K or /). Index: assets/search.json, generated by the build.
  var sd = d.getElementById('srch');
  if (sd) {
    var q = d.getElementById('srch-q'), res = d.getElementById('srch-res'), idx = null, sel = -1, last = null;
    var root = sd.dataset.root;
    var esc = function (s) { return s.replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); };
    var hl = function (s, terms) { s = esc(s); terms.forEach(function (t) { if (t.length > 1) s = s.replace(new RegExp('(' + t.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + ')', 'ig'), '<mark>$1</mark>'); }); return s; };
    var open = function () {
      last = d.activeElement; sd.hidden = false; d.body.style.overflow = 'hidden'; q.value = ''; render(); setTimeout(function () { q.focus(); }, 20);
      if (!idx) fetch(sd.dataset.index).then(function (r) { return r.json(); }).then(function (j) { idx = j; render(); }).catch(function () { idx = []; });
    };
    var close = function () { sd.hidden = true; d.body.style.overflow = ''; if (last) last.focus(); };
    var render = function () {
      var v = q.value.trim().toLowerCase();
      sd.querySelector('.srch-quick').hidden = !!v;
      if (!v) { res.innerHTML = ''; return; }
      if (!idx) { res.innerHTML = '<li class="srch-empty">Loading…</li>'; return; }
      var terms = v.split(/\s+/);
      var scored = idx.map(function (p) {
        var t = p.t.toLowerCase(), h = (p.h || '').toLowerCase(), ds = (p.d || '').toLowerCase(), s = 0;
        for (var k = 0; k < terms.length; k++) {
          var w = terms[k], hit = 0;
          if (t.indexOf(w) > -1) hit += 10; if (h.indexOf(w) > -1) hit += 4; if (ds.indexOf(w) > -1) hit += 2;
          if (!hit) return null; s += hit;
        }
        return { p: p, s: s };
      }).filter(Boolean).sort(function (a, b) { return b.s - a.s; }).slice(0, 8);
      sel = -1;
      res.innerHTML = scored.length ? scored.map(function (r) {
        return '<li><a href="' + root + r.p.u + '"><span class="ico"><svg class="i"><use href="#' + (r.p.i || 'file-text') + '"/></svg></span><span><span class="tagx">' + esc(r.p.c) + '</span><b>' + hl(r.p.t, terms) + '</b><small>' + hl(r.p.d || '', terms) + '</small></span></a></li>';
      }).join('') : '<li class="srch-empty">No results for “' + esc(q.value) + '”. Try “fees”, “attendance” or “pricing”.</li>';
    };
    q.addEventListener('input', render);
    q.addEventListener('keydown', function (e) {
      var links = res.querySelectorAll('a');
      if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
        e.preventDefault(); if (!links.length) return;
        sel = (sel + (e.key === 'ArrowDown' ? 1 : -1) + links.length) % links.length;
        links.forEach(function (a, k) { a.classList.toggle('sel', k === sel); }); links[sel].scrollIntoView({ block: 'nearest' });
      } else if (e.key === 'Enter' && links.length) { e.preventDefault(); (links[sel > -1 ? sel : 0]).click(); }
    });
    d.querySelectorAll('[data-search]').forEach(function (b) { b.addEventListener('click', function (e) { e.preventDefault(); open(); }); });
    sd.addEventListener('click', function (e) { if (e.target === sd || e.target.closest('[data-close]')) close(); });
    d.addEventListener('keydown', function (e) {
      if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); sd.hidden ? open() : close(); }
      else if (e.key === '/' && sd.hidden && !/input|textarea|select/i.test(d.activeElement.tagName)) { e.preventDefault(); open(); }
      else if (e.key === 'Escape' && !sd.hidden) close();
    });
  }

  // Cookie notice
  var c = d.getElementById('cookie');
  if (c) {
    var k = 'esCookieChoice';
    try { if (!localStorage.getItem(k)) c.classList.add('show'); } catch (e) { }
    c.querySelectorAll('[data-cookie]').forEach(function (b) {
      b.addEventListener('click', function () {
        try { localStorage.setItem(k, b.dataset.cookie); } catch (e) { }
        c.classList.remove('show');
      });
    });
  }
})();
