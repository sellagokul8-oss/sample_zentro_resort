/* =====================================================
   ZENTRO RESORT — main.js
   UI behaviour: loader, navbar, theme, counters, gallery filter
   ===================================================== */

document.addEventListener('DOMContentLoaded', () => {

  /* ── Page Loader ──────────────────────────────────── */
  const loader = document.getElementById('page-loader');
  window.addEventListener('load', () => {
    setTimeout(() => loader?.classList.add('is-hidden'), 400);
  });

  /* ── Sticky Navbar ────────────────────────────────── */
  const nav = document.getElementById('zNav');
  const onScroll = () => {
    if (!nav) return;
    nav.classList.toggle('is-scrolled', window.scrollY > 60);
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* ── Mobile Drawer ────────────────────────────────── */
  const burger = document.getElementById('zBurger');
  const drawer = document.getElementById('zDrawer');
  burger?.addEventListener('click', () => {
    const open = drawer?.classList.toggle('is-open');
    burger.setAttribute('aria-expanded', open);
    document.body.style.overflow = open ? 'hidden' : '';
  });
  // Close drawer on link click
  drawer?.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', () => {
      drawer.classList.remove('is-open');
      document.body.style.overflow = '';
    });
  });

  /* ── Back to Top ──────────────────────────────────── */
  const btt = document.getElementById('backToTop');
  window.addEventListener('scroll', () => btt?.classList.toggle('show', window.scrollY > 500), { passive: true });
  btt?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

  /* ── Dark / Light Theme Toggle ────────────────────── */
  const themeBtn = document.getElementById('themeToggle');
  const themeIcon = themeBtn?.querySelector('i');
  const applyTheme = (dark) => {
    document.body.classList.toggle('theme-dark', dark);
    if (themeIcon) {
      themeIcon.className = dark ? 'fa-solid fa-sun' : 'fa-regular fa-moon';
    }
  };
  const savedTheme = localStorage.getItem('z-theme');
  applyTheme(savedTheme === 'dark');
  themeBtn?.addEventListener('click', () => {
    const isDark = document.body.classList.contains('theme-dark');
    applyTheme(!isDark);
    localStorage.setItem('z-theme', !isDark ? 'dark' : 'light');
  });

  /* ── AOS Init ─────────────────────────────────────── */
  if (window.AOS) {
    AOS.init({
      duration: 900,
      easing: 'ease-out-cubic',
      once: true,
      offset: 60,
      delay: 0,
    });
  }

  /* ── GLightbox Init ───────────────────────────────── */
  if (window.GLightbox) {
    GLightbox({ selector: '.glightbox', touchNavigation: true, loop: true });
  }

  /* ── Newsletter Form ──────────────────────────────── */
  const newsForm = document.getElementById('newsletterForm');
  newsForm?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = newsForm.querySelector('button');
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';
    try {
      const fd = new FormData(newsForm);
      const r = await fetch(window.APP_URL + '/api/newsletter.php', { method: 'POST', body: fd });
      const j = await r.json();
      btn.innerHTML = j.ok
        ? '<i class="fa-solid fa-check"></i>'
        : '<i class="fa-solid fa-xmark"></i>';
      if (j.ok) newsForm.reset();
      setTimeout(() => { btn.innerHTML = '<i class="fa-solid fa-arrow-right"></i>'; }, 2500);
    } catch {
      btn.innerHTML = '<i class="fa-solid fa-arrow-right"></i>';
    }
  });

  /* ── Animated Counters ─────────────────────────────── */
  document.querySelectorAll('[data-counter]').forEach(el => {
    const target = parseInt(el.dataset.counter, 10);
    const suffix = el.dataset.suffix || '';
    let started = false;

    const io = new IntersectionObserver((entries) => {
      entries.forEach(en => {
        if (en.isIntersecting && !started) {
          started = true;
          let n = 0;
          const duration = 1800;
          const start = performance.now();
          const ease = (t) => t < 0.5 ? 2 * t * t : -1 + (4 - 2 * t) * t;

          const tick = (now) => {
            const elapsed = now - start;
            const progress = Math.min(elapsed / duration, 1);
            n = Math.floor(ease(progress) * target);
            el.textContent = n.toLocaleString('en-IN') + suffix;
            if (progress < 1) requestAnimationFrame(tick);
            else el.textContent = target.toLocaleString('en-IN') + suffix;
          };
          requestAnimationFrame(tick);
          io.disconnect();
        }
      });
    }, { threshold: 0.4 });
    io.observe(el);
  });

  /* ── Gallery Filter ────────────────────────────────── */
  document.querySelectorAll('.chips button').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.chips button').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const cat = btn.dataset.cat || 'all';
      document.querySelectorAll('[data-cat]').forEach(item => {
        const show = cat === 'all' || item.dataset.cat === cat;
        item.style.transition = 'opacity 0.4s, transform 0.4s';
        if (show) {
          item.style.display = '';
          setTimeout(() => { item.style.opacity = '1'; item.style.transform = ''; }, 10);
        } else {
          item.style.opacity = '0';
          item.style.transform = 'scale(0.95)';
          setTimeout(() => { item.style.display = 'none'; }, 400);
        }
      });
    });
  });

  /* ── Smooth scroll for anchor links ───────────────── */
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', (e) => {
      const target = document.querySelector(a.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  /* ── Navbar active link highlight ─────────────────── */
  const path = window.location.pathname.split('/').pop();
  document.querySelectorAll('.z-menu a').forEach(a => {
    if (a.getAttribute('href')?.endsWith(path)) {
      a.classList.add('active');
      a.style.color = 'var(--z-gold)';
    }
  });

});
