// Ruang Rasa — front-end interactions
(function () {
  'use strict';

  // --- Quantity stepper (product detail) ---
  document.addEventListener('click', function (e) {
    const dec = e.target.closest('[data-qty-dec]');
    const inc = e.target.closest('[data-qty-inc]');
    if (!dec && !inc) return;
    const wrap = e.target.closest('.qty');
    const input = wrap && wrap.querySelector('input');
    if (!input) return;
    let v = parseInt(input.value || '1', 10);
    const max = parseInt(input.max || '999', 10);
    if (inc) v = Math.min(max, v + 1);
    if (dec) v = Math.max(1, v - 1);
    input.value = v;
  });

  // --- Quick view (tekan produk -> tampil detail) ---
  const qv = document.getElementById('quickview');
  if (qv) {
    const set = function (id, val) { var el = document.getElementById(id); if (el) el.textContent = val; };
    const show = function (id, on) { var el = document.getElementById(id); if (el) el.style.display = on ? '' : 'none'; };

    const openQv = function (card) {
      var d = card.dataset;
      set('qvCat', d.cat || '');
      set('qvName', d.name || '');
      set('qvRating', '★ ' + (d.rating || '0.0'));
      set('qvSold', (d.sold || '0') + ' terjual · ' + (d.rcount || '0') + ' penilaian');
      set('qvPrice', 'Rp' + (d.price || '0'));

      var old = document.getElementById('qvOld');
      var disc = document.getElementById('qvDisc');
      if (d.old) { old.textContent = 'Rp' + d.old; show('qvOld', true); disc.textContent = '-' + d.disc + '%'; show('qvDisc', true); }
      else { show('qvOld', false); show('qvDisc', false); }

      var img = document.getElementById('qvImg');
      img.innerHTML = d.img ? '<img src="' + d.img + '" alt="">' : '<span>☕</span>';

      var tags = document.getElementById('qvTags');
      tags.innerHTML = '<span class="tag">' + (d.roast || '') + '</span>' +
        (d.origin ? '<span class="tag">📍 ' + d.origin + '</span>' : '') +
        '<span class="tag">' + (d.weight || '') + ' gram</span>';

      set('qvDesc', d.desc || '');
      var detail = document.getElementById('qvDetail');
      if (detail) detail.href = d.detail || '#';

      var form = document.getElementById('qvForm');
      var add = document.getElementById('qvAdd');
      var oos = document.getElementById('qvOos');
      var qty = document.getElementById('qvQty');
      var stock = parseInt(d.stock || '0', 10);
      if (form) form.action = d.add || '#';
      if (qty) qty.max = stock > 0 ? stock : 1;
      if (stock > 0) { if (add) add.style.display = ''; if (oos) oos.style.display = 'none'; }
      else { if (add) add.style.display = 'none'; if (oos) oos.style.display = ''; }

      qv.classList.add('open');
      qv.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
    };

    const closeQv = function () {
      qv.classList.remove('open');
      qv.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
    };

    // klik gambar/thumb produk -> buka quick view (tanpa pindah halaman)
    document.addEventListener('click', function (e) {
      var thumb = e.target.closest('.pcard .thumb');
      if (thumb) {
        var card = thumb.closest('[data-qv]');
        if (card) { e.preventDefault(); openQv(card); return; }
      }
      if (e.target.closest('[data-qv-close]') || e.target === qv) closeQv();
    });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeQv(); });
  }

  // --- Notification badge polling ---
  const badge = document.querySelector('[data-notif-badge]');
  const countUrl = badge && badge.getAttribute('data-url');
  if (badge && countUrl) {
    const refresh = () => {
      fetch(countUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(r => r.ok ? r.json() : null)
        .then(d => {
          if (!d) return;
          if (d.count > 0) { badge.textContent = d.count; badge.style.display = 'flex'; }
          else { badge.style.display = 'none'; }
        }).catch(() => {});
    };
    refresh();
    setInterval(refresh, 20000);
  }

  // --- Live chat polling ---
  const chat = document.querySelector('[data-chat]');
  if (chat) {
    const thread = chat.querySelector('[data-chat-thread]');
    const pollUrl = chat.getAttribute('data-poll');
    let lastId = parseInt(chat.getAttribute('data-last') || '0', 10);

    const scrollBottom = () => { if (thread) thread.scrollTop = thread.scrollHeight; };
    scrollBottom();

    const append = (m) => {
      const div = document.createElement('div');
      div.className = 'bubble ' + (m.role === 'customer' ? 'mine' : 'theirs');
      div.innerHTML = '';
      div.appendChild(document.createTextNode(m.body));
      const t = document.createElement('span'); t.className = 't'; t.textContent = m.time;
      div.appendChild(t);
      thread.appendChild(div);
    };

    const poll = () => {
      fetch(pollUrl + '?after=' + lastId, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(r => r.ok ? r.json() : [])
        .then(list => {
          if (!Array.isArray(list) || !list.length) return;
          list.forEach(m => { if (m.id > lastId) { append(m); lastId = m.id; } });
          scrollBottom();
        }).catch(() => {});
    };
    if (pollUrl) setInterval(poll, 4000);
  }

  // --- Scroll reveal (dynamic entrance) ---
  const reveals = document.querySelectorAll('.reveal');
  if (reveals.length && 'IntersectionObserver' in window) {
    const io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('show'); io.unobserve(en.target); }
      });
    }, { threshold: 0.08 });
    reveals.forEach(function (el) { io.observe(el); });
  } else {
    reveals.forEach(function (el) { el.classList.add('show'); });
  }

  // --- Navbar shadow on scroll ---
  const navEl = document.querySelector('.nav');
  if (navEl) {
    const onScroll = function () {
      navEl.style.boxShadow = window.scrollY > 10 ? '0 8px 30px -16px rgba(42,23,18,.4)' : 'none';
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  // --- Service worker (web push placeholder) ---
  if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('/sw.js').catch(() => {});
  }
})();
