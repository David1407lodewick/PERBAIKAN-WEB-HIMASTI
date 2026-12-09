/* Website HIMASTI — interaksi dasar (tanpa library)
   - Menu mobile (publik) & sidebar (admin)
   - Tab (role="tablist")
   - Filter chip:  <div data-filter="nama"> chip[data-value]  →  item[data-cat] di dalam [data-filter-items="nama"]
   - Pencarian tabel: <input data-search="idTabel">
   - Editor butir misi (admin profil)
*/
(function () {
  'use strict';

  // ---- Menu mobile / sidebar ----
  document.querySelectorAll('[data-nav-toggle]').forEach(function (btn) {
    var target = document.getElementById(btn.getAttribute('aria-controls'));
    var scrim = document.querySelector('.scrim');
    if (!target) return;
    function set(open) {
      target.classList.toggle('open', open);
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (scrim) scrim.classList.toggle('show', open);
    }
    btn.addEventListener('click', function () { set(!target.classList.contains('open')); });
    if (scrim) scrim.addEventListener('click', function () { set(false); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') set(false); });
  });

  // ---- Tab ----
  document.querySelectorAll('[role="tablist"]').forEach(function (list) {
    var tabs = Array.prototype.slice.call(list.querySelectorAll('[role="tab"]'));
    function select(tab) {
      tabs.forEach(function (t) {
        var on = t === tab;
        t.setAttribute('aria-selected', on ? 'true' : 'false');
        t.tabIndex = on ? 0 : -1;
        var p = document.getElementById(t.getAttribute('aria-controls'));
        if (p) p.hidden = !on;
      });
    }
    tabs.forEach(function (t, i) {
      t.addEventListener('click', function () { select(t); });
      t.addEventListener('keydown', function (e) {
        var d = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0;
        if (!d) return;
        var n = tabs[(i + d + tabs.length) % tabs.length];
        n.focus(); select(n);
      });
    });
  });

  // ---- Filter chip ----
  document.querySelectorAll('[data-filter]').forEach(function (group) {
    var name = group.getAttribute('data-filter');
    var items = document.querySelectorAll('[data-filter-items="' + name + '"] [data-cat]');
    group.querySelectorAll('.chip').forEach(function (chip) {
      chip.addEventListener('click', function () {
        group.querySelectorAll('.chip').forEach(function (c) { c.setAttribute('aria-pressed', c === chip ? 'true' : 'false'); });
        var v = chip.getAttribute('data-value');
        items.forEach(function (it) {
          var cats = it.getAttribute('data-cat').split('|');
          it.hidden = !(v === 'semua' || cats.indexOf(v) !== -1);
        });
      });
    });
  });

  // ---- Pencarian sederhana (tabel atau grid kartu) ----
  document.querySelectorAll('[data-search]').forEach(function (input) {
    var scope = document.getElementById(input.getAttribute('data-search'));
    if (!scope) return;
    var rows = scope.querySelectorAll('tbody tr, [data-cat]');
    input.addEventListener('input', function () {
      var q = input.value.trim().toLowerCase();
      rows.forEach(function (r) { r.hidden = q && r.textContent.toLowerCase().indexOf(q) === -1; });
    });
  });

  // ---- Editor butir misi ----
  var misi = document.getElementById('misi-list');
  if (misi) {
    function renumber() {
      misi.querySelectorAll('.misi-row').forEach(function (row, i) {
        row.querySelector('.no').textContent = i + 1;
        row.querySelector('textarea').setAttribute('aria-label', 'Misi ' + (i + 1));
      });
    }
    misi.addEventListener('click', function (e) {
      var btn = e.target.closest('button');
      if (!btn) return;
      var row = btn.closest('.misi-row');
      if (btn.dataset.act === 'hapus') row.remove();
      if (btn.dataset.act === 'naik' && row.previousElementSibling) misi.insertBefore(row, row.previousElementSibling);
      renumber();
    });
    var add = document.getElementById('misi-add');
    if (add) add.addEventListener('click', function () {
      var tpl = misi.querySelector('.misi-row');
      var row = tpl.cloneNode(true);
      row.querySelector('textarea').value = '';
      misi.appendChild(row);
      renumber();
      row.querySelector('textarea').focus();
    });
  }

  // ---- Formulir demo: cegah reload ----
  document.querySelectorAll('form[data-demo]').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      e.preventDefault();
      toast(f.getAttribute('data-demo') || 'Prototipe: data belum dikirim. Hubungkan formulir ini ke backend/API.');
    });
  });

  // ---- Toast ----
  function toast(msg) {
    var t = document.createElement('div');
    t.className = 'toast'; t.setAttribute('role', 'status'); t.textContent = msg;
    document.body.appendChild(t);
    setTimeout(function () { t.remove(); }, 3200);
  }
  window.himaToast = toast;

  // ---- Hitung mundur: <div class="countdown" data-countdown="2026-12-01T23:59:00+07:00"> ----
  document.querySelectorAll('[data-countdown]').forEach(function (el) {
    var end = new Date(el.getAttribute('data-countdown')).getTime();
    var parts = el.querySelectorAll('b');
    function tick() {
      var d = Math.max(0, end - Date.now());
      var v = [Math.floor(d / 864e5), Math.floor(d / 36e5) % 24, Math.floor(d / 6e4) % 60, Math.floor(d / 1e3) % 60];
      parts.forEach(function (p, i) { p.textContent = String(v[i]).padStart(2, '0'); });
    }
    tick(); setInterval(tick, 1000);
  });

  // ---- Keranjang merchandise ----
  var count = document.querySelector('.cart-count');
  document.querySelectorAll('[data-add-cart]').forEach(function (b) {
    b.addEventListener('click', function () {
      if (count) count.textContent = String((parseInt(count.textContent, 10) || 0) + 1);
      toast(b.getAttribute('data-add-cart') + ' ditambahkan ke keranjang');
    });
  });

  // ---- Aspirasi anonim: sembunyikan identitas ----
  document.querySelectorAll('[data-toggle-hide]').forEach(function (cb) {
    var target = document.getElementById(cb.getAttribute('data-toggle-hide'));
    function upd() { if (target) target.hidden = cb.checked; }
    cb.addEventListener('change', upd); upd();
  });

  // ---- Cek status (aspirasi / oprec) ----
  document.querySelectorAll('form[data-check]').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      e.preventDefault();
      var out = document.getElementById(f.getAttribute('data-check'));
      if (out) { out.hidden = false; out.focus(); }
    });
  });

  // ---- Formulir bertahap: <form data-wizard> berisi <fieldset data-step> ----
  document.querySelectorAll('form[data-wizard]').forEach(function (f) {
    var steps = f.querySelectorAll('[data-step]');
    var label = f.querySelector('[data-step-label]');
    var i = 0;
    function show() {
      steps.forEach(function (s, k) { s.hidden = k !== i; });
      if (label) label.textContent = 'Langkah ' + (i + 1) + ' dari ' + steps.length;
      f.querySelectorAll('[data-prev]').forEach(function (b) { b.hidden = i === 0; });
      f.querySelectorAll('[data-next]').forEach(function (b) { b.hidden = i === steps.length - 1; });
      f.querySelectorAll('[type=submit]').forEach(function (b) { b.hidden = i !== steps.length - 1; });
    }
    f.addEventListener('click', function (e) {
      if (e.target.closest('[data-next]')) { i = Math.min(i + 1, steps.length - 1); show(); steps[i].querySelector('input,select,textarea') && steps[i].querySelector('input,select,textarea').focus(); }
      if (e.target.closest('[data-prev]')) { i = Math.max(i - 1, 0); show(); }
    });
    show();
  });
})();
