/* =====================================================
   ZENTRO RESORT — animations.js
   GSAP ScrollTrigger flourishes + Swiper sliders
   ===================================================== */

document.addEventListener('DOMContentLoaded', () => {

  /* ── Swiper Init (runs even without GSAP) ─────────── */
  if (window.Swiper) {
    document.querySelectorAll('.z-swiper').forEach(sw => {
      new Swiper(sw, {
        slidesPerView:  1,
        spaceBetween:   24,
        loop:           true,
        speed:          700,
        autoplay:       { delay: 5000, disableOnInteraction: false },
        pagination:     { el: sw.querySelector('.swiper-pagination'), clickable: true },
        navigation:     {
          nextEl: sw.querySelector('.swiper-button-next'),
          prevEl: sw.querySelector('.swiper-button-prev'),
        },
        breakpoints: {
          768:  { slidesPerView: 2 },
          1100: { slidesPerView: 3 },
        },
        on: {
          slideChangeTransitionStart() {
            this.slides.forEach(s => s.querySelector('img')?.setAttribute('loading', 'eager'));
          },
        },
      });
    });
  }

  /* ── GSAP features ────────────────────────────────── */
  if (!window.gsap) return;
  gsap.registerPlugin(ScrollTrigger);

  /* Hero entrance sequence */
  if (document.querySelector('.hero')) {
    const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });
    tl.from('.hero p.eyebrow',   { y: 30, opacity: 0, duration: 0.8, delay: 0.4 })
      .from('.hero h1',           { y: 60, opacity: 0, duration: 1.1  }, '-=0.5')
      .from('.hero p.lead',       { y: 30, opacity: 0, duration: 0.9  }, '-=0.7')
      .from('.hero .hero-cta',    { y: 20, opacity: 0, duration: 0.8  }, '-=0.6')
      .from('.booking-widget',    { y: 45, opacity: 0, duration: 1.0  }, '-=0.8');
  }

  /* Reveal text on scroll */
  gsap.utils.toArray('.reveal-text').forEach(el => {
    ScrollTrigger.create({
      trigger: el,
      start:   'top 82%',
      onEnter: () => el.classList.add('is-in'),
    });
  });

  /* Parallax hero background image */
  gsap.utils.toArray('.parallax-img').forEach(img => {
    gsap.to(img, {
      yPercent: -18,
      ease:     'none',
      scrollTrigger: {
        trigger:  img.closest('section') || img,
        start:    'top bottom',
        end:      'bottom top',
        scrub:    true,
      },
    });
  });

  /* Feature section image reveals */
  gsap.utils.toArray('.feature-img').forEach((img, i) => {
    gsap.from(img, {
      clipPath:  'inset(0 100% 0 0)',
      duration:  1.2,
      ease:      'power3.inOut',
      scrollTrigger: {
        trigger: img,
        start:   'top 75%',
      },
    });
  });

  /* Section heading animate-in */
  gsap.utils.toArray('.section-head').forEach(head => {
    gsap.from(head, {
      y:       30,
      opacity: 0,
      duration: 0.9,
      ease:    'power2.out',
      scrollTrigger: { trigger: head, start: 'top 80%' },
    });
  });

  /* Stats number entrance */
  gsap.from('.stats h3', {
    scale:    0.75,
    opacity:  0,
    stagger:  0.1,
    duration: 0.8,
    ease:     'back.out(1.4)',
    scrollTrigger: { trigger: '.stats', start: 'top 80%' },
  });

  /* Room cards stagger */
  gsap.utils.toArray('.room-card').forEach((card, i) => {
    gsap.from(card, {
      y:       50,
      opacity: 0,
      duration: 0.85,
      delay:   i * 0.12,
      ease:    'power2.out',
      scrollTrigger: { trigger: card, start: 'top 88%' },
    });
  });

  /* Horizontal marquee on .eyebrow (optional flourish) */
  const navBrand = document.querySelector('.z-brand');
  if (navBrand) {
    gsap.from(navBrand, { x: -20, opacity: 0, duration: 0.7, ease: 'power2.out', delay: 0.1 });
  }

});
