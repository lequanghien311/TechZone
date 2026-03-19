/* ════════════════════════════════════════════════════════
   TechZone – Main JavaScript
   ════════════════════════════════════════════════════════ */

/* ── Toast notifications ────────────────────────────── */
function showToast(msg, type = 'success') {
  let c = document.getElementById('toast-container');
  if (!c) { c = document.createElement('div'); c.id = 'toast-container'; document.body.appendChild(c); }
  const t = document.createElement('div');
  const icon = type === 'success' ? '✅' : '❌';
  t.className = `toast ${type === 'error' ? 'error' : ''}`;
  t.innerHTML = `<span>${icon}</span><span>${msg}</span>`;
  c.appendChild(t);
  setTimeout(() => { t.style.transition = '.3s'; t.style.opacity = '0'; setTimeout(() => t.remove(), 350); }, 3000);
}

/* ── Hero Banner Slider ─────────────────────────────── */
(function initSlider() {
  const sliderEl = document.querySelector('.slides');
  if (!sliderEl) return;
  const slides  = sliderEl.querySelectorAll('.slide');
  const dots    = document.querySelectorAll('.hero-dot');
  let current   = 0;
  let timer;

  function goTo(n) {
    current = (n + slides.length) % slides.length;
    sliderEl.style.transform = `translateX(-${current * 100}%)`;
    dots.forEach((d, i) => d.classList.toggle('active', i === current));
  }

  function next() { goTo(current + 1); }
  function prev() { goTo(current - 1); }

  function autoPlay() { timer = setInterval(next, 4500); }
  function pausePlay() { clearInterval(timer); }

  sliderEl.closest('#hero')?.addEventListener('mouseenter', pausePlay);
  sliderEl.closest('#hero')?.addEventListener('mouseleave', autoPlay);

  document.querySelector('.hero-next')?.addEventListener('click', () => { pausePlay(); next(); autoPlay(); });
  document.querySelector('.hero-prev')?.addEventListener('click', () => { pausePlay(); prev(); autoPlay(); });
  dots.forEach((d, i) => d.addEventListener('click', () => { pausePlay(); goTo(i); autoPlay(); }));

  // Touch swipe
  let touchX = 0;
  sliderEl.addEventListener('touchstart', e => { touchX = e.touches[0].clientX; }, { passive: true });
  sliderEl.addEventListener('touchend', e => {
    const dx = e.changedTouches[0].clientX - touchX;
    if (Math.abs(dx) > 40) { dx < 0 ? next() : prev(); }
  });

  goTo(0);
  autoPlay();
})();

/* ── Flash Sale Countdown ───────────────────────────── */
(function initCountdown() {
  const cdh = document.getElementById('cd-h');
  const cdm = document.getElementById('cd-m');
  const cds = document.getElementById('cd-s');
  if (!cdh) return;

  // 3 hours 30 minutes from page load
  let total = parseInt(cdh.dataset.total || '12600', 10);

  function tick() {
    if (total <= 0) { clearInterval(iv); return; }
    total--;
    const h = Math.floor(total / 3600);
    const m = Math.floor((total % 3600) / 60);
    const s = total % 60;
    cdh.textContent = String(h).padStart(2, '0');
    cdm.textContent = String(m).padStart(2, '0');
    cds.textContent = String(s).padStart(2, '0');
  }
  const iv = setInterval(tick, 1000);
  tick();
})();

/* ── Add To Cart (AJAX) ─────────────────────────────── */
document.addEventListener('click', function (e) {
  const btn = e.target.closest('[data-add-cart]');
  if (!btn) return;
  e.preventDefault();

  const pid = btn.dataset.addCart;
  const qty = btn.closest('[data-qty]')?.dataset.qty || '1';

  btn.disabled = true;
  const original = btn.innerHTML;
  btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i>';

  const fd = new FormData();
  fd.append('cart_action', 'add');
  fd.append('pid', pid);
  fd.append('qty', qty);
  fd.append('ajax', '1');

  fetch('config.php', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(data => {
      // Update badge
      const badge = document.getElementById('cart-count');
      if (badge) badge.textContent = data.count;
      if (data.count > 0 && badge) badge.style.display = 'flex';
      showToast('Đã thêm vào giỏ hàng!');
    })
    .catch(() => showToast('Có lỗi xảy ra, thử lại!', 'error'))
    .finally(() => { btn.disabled = false; btn.innerHTML = original; });
});

/* ── Quantity controls (cart page) ─────────────────── */
document.addEventListener('click', function (e) {
  const btn = e.target.closest('.qty-btn');
  if (!btn) return;
  const input = btn.closest('.qty-control')?.querySelector('.qty-input');
  if (!input) return;
  let v = parseInt(input.value) || 1;
  if (btn.dataset.dir === 'up') v = Math.min(99, v + 1);
  else v = Math.max(1, v - 1);
  input.value = v;
  // auto-submit if form present
  const form = btn.closest('form');
  if (form) form.submit();
});

/* ── Mobile nav toggle ──────────────────────────────── */
(function initMobileNav() {
  const toggle  = document.querySelector('.nav-toggle');
  const navList = document.querySelector('.nav-list');
  const overlay = document.getElementById('nav-overlay');
  if (!toggle || !navList) return;

  toggle.addEventListener('click', () => {
    navList.classList.toggle('open');
    overlay?.classList.toggle('show');
  });

  overlay?.addEventListener('click', () => {
    navList.classList.remove('open');
    overlay.classList.remove('show');
  });

  // sub-dropdown toggle on mobile
  navList.querySelectorAll('.nav-link[data-dropdown]').forEach(link => {
    link.addEventListener('click', e => {
      if (window.innerWidth <= 900) {
        e.preventDefault();
        const dd = link.nextElementSibling;
        if (dd) { dd.classList.toggle('open'); }
      }
    });
  });
})();

/* ── Product Detail – Thumbnails ────────────────────── */
(function initGallery() {
  const thumbs  = document.querySelectorAll('.thumb');
  const mainImg = document.getElementById('main-product-img');
  if (!thumbs.length || !mainImg) return;

  thumbs.forEach(th => {
    th.addEventListener('click', () => {
      thumbs.forEach(t => t.classList.remove('active'));
      th.classList.add('active');
      const src = th.querySelector('img')?.src;
      if (src) mainImg.src = src;
    });
  });
})();

/* ── Product Detail – Tabs ──────────────────────────── */
(function initTabs() {
  const tabBtns     = document.querySelectorAll('.tab-btn');
  const tabContents = document.querySelectorAll('.tab-content');
  if (!tabBtns.length) return;

  tabBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      tabBtns.forEach(b => b.classList.remove('active'));
      tabContents.forEach(c => c.classList.remove('active'));
      btn.classList.add('active');
      const target = document.getElementById(btn.dataset.tab);
      if (target) target.classList.add('active');
    });
  });
})();

/* ── Auth Tabs (login/register) ─────────────────────── */
(function initAuthTabs() {
  const tabs  = document.querySelectorAll('.auth-tab');
  const forms = document.querySelectorAll('.auth-form');
  if (!tabs.length) return;

  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      tabs.forEach(t => t.classList.remove('active'));
      forms.forEach(f => f.classList.remove('active'));
      tab.classList.add('active');
      const target = document.getElementById(tab.dataset.form);
      if (target) target.classList.add('active');
    });
  });
})();

/* ── Filter sidebar price range ─────────────────────── */
(function initPriceFilter() {
  const form = document.getElementById('filter-form');
  if (!form) return;

  form.addEventListener('submit', e => {
    e.preventDefault();
    const params = new URLSearchParams(new FormData(form));
    window.location = 'products.php?' + params.toString();
  });

  // Active sort buttons
  document.querySelectorAll('.sort-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.sort-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const url = new URL(window.location.href);
      url.searchParams.set('sort', btn.dataset.sort);
      window.location = url.toString();
    });
  });

  // Sort select
  const sortSel = document.getElementById('sort-select');
  sortSel?.addEventListener('change', () => {
    const url = new URL(window.location.href);
    url.searchParams.set('sort', sortSel.value);
    window.location = url.toString();
  });
})();

/* ── Scroll reveal (lightweight) ───────────────────── */
(function initScrollReveal() {
  const els = document.querySelectorAll('.product-card, .cat-item, .banner-item, .brand-card');
  if (!('IntersectionObserver' in window)) return;

  const obs = new IntersectionObserver((entries) => {
    entries.forEach(en => {
      if (en.isIntersecting) {
        en.target.style.opacity = '1';
        en.target.style.transform = 'translateY(0)';
        obs.unobserve(en.target);
      }
    });
  }, { threshold: 0.08 });

  els.forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(16px)';
    el.style.transition = 'opacity .45s ease, transform .45s ease';
    obs.observe(el);
  });
})();

/* ── Wishlist toggle (local) ────────────────────────── */
(function initWishlist() {
  const stored = JSON.parse(localStorage.getItem('tz_wishlist') || '[]');

  document.addEventListener('click', e => {
    const btn = e.target.closest('.btn-wishlist');
    if (!btn) return;
    const pid = btn.dataset.pid;
    const idx = stored.indexOf(pid);
    const icon = btn.querySelector('i');
    if (idx === -1) {
      stored.push(pid);
      if (icon) { icon.classList.remove('fa-regular'); icon.classList.add('fa-solid'); }
      btn.style.background = '#fee2e2';
      btn.style.color = '#dc2626';
      showToast('Đã thêm vào yêu thích ❤️');
    } else {
      stored.splice(idx, 1);
      if (icon) { icon.classList.remove('fa-solid'); icon.classList.add('fa-regular'); }
      btn.style.background = '';
      btn.style.color = '';
    }
    localStorage.setItem('tz_wishlist', JSON.stringify(stored));
  });

  // Restore state
  stored.forEach(pid => {
    const btn = document.querySelector(`.btn-wishlist[data-pid="${pid}"]`);
    const icon = btn?.querySelector('i');
    if (btn && icon) {
      icon.classList.remove('fa-regular'); icon.classList.add('fa-solid');
      btn.style.background = '#fee2e2';
      btn.style.color = '#dc2626';
    }
  });
})();

/* ── Checkout- Payment highlight ────────────────────── */
(function initPayment() {
  document.querySelectorAll('.payment-opt').forEach(opt => {
    opt.addEventListener('click', () => {
      document.querySelectorAll('.payment-opt').forEach(o => o.style.setProperty('border-color', ''));
      opt.style.borderColor = 'var(--primary)';
    });
  });
})();

/* ── Search suggestions (simple filter) ─────────────── */
(function initSearch() {
  const inp = document.getElementById('search-input');
  const wrap = inp?.closest('.search-wrap');
  if (!inp) return;

  let ul;

  function clearSuggestions() {
    if (ul) ul.remove();
    ul = null;
  }

  inp.addEventListener('input', () => {
    clearSuggestions();
    const q = inp.value.trim();
    if (q.length < 2) return;

    const suggestions = [
      'iPhone 15 Pro Max', 'Samsung Galaxy S24 Ultra', 'MacBook Pro M3',
      'Sony WH-1000XM5', 'LG OLED TV', 'iPad Pro M4',
      'ASUS ROG Zephyrus G14', 'AirPods Pro', 'Dell XPS 15',
      'Tủ lạnh Samsung', 'Máy giặt LG', 'Điều hòa Daikin'
    ].filter(s => s.toLowerCase().includes(q.toLowerCase())).slice(0, 5);

    if (!suggestions.length) return;

    ul = document.createElement('ul');
    ul.style.cssText = `position:absolute;top:calc(100% + 4px);left:0;right:0;background:#fff;border-radius:10px;box-shadow:0 8px 24px rgba(0,0,0,.13);z-index:999;padding:6px 0;list-style:none;`;
    suggestions.forEach(s => {
      const li = document.createElement('li');
      li.textContent = s;
      li.style.cssText = `padding:10px 18px;font-size:.9rem;cursor:pointer;transition:.15s;`;
      li.addEventListener('mouseenter', () => li.style.background = '#e8f0ff');
      li.addEventListener('mouseleave', () => li.style.background = '');
      li.addEventListener('click', () => { inp.value = s; clearSuggestions(); inp.form?.submit(); });
      ul.appendChild(li);
    });
    wrap.style.position = 'relative';
    wrap.appendChild(ul);
  });

  document.addEventListener('click', e => { if (!wrap?.contains(e.target)) clearSuggestions(); });
})();
