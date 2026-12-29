import './image-fallback.js';

const $ = (s, c = document) => c.querySelector(s);
const $$ = (s, c = document) => [...c.querySelectorAll(s)];

// Navbar: solid after scroll or while the mobile menu is open
const nav = $('#navbar'), menu = $('#mobile-menu'), toggle = $('#nav-toggle');
if (nav) {
  const sync = () => nav.classList.toggle('solid', scrollY > 40 || !menu.classList.contains('hidden') || nav.dataset.solid !== undefined);
  sync(); addEventListener('scroll', sync, { passive: true });
  const setMenu = open => {
    menu.classList.toggle('hidden', !open);
    toggle.setAttribute('aria-expanded', open);
    sync();
  };
  toggle.addEventListener('click', () => setMenu(menu.classList.contains('hidden')));
  $$('a', menu).forEach(a => a.addEventListener('click', () => setMenu(false)));
  addEventListener('resize', () => { if (innerWidth >= 1024) setMenu(false); });
}

// Active nav link
const links = $$('[data-nav]');
const spy = new IntersectionObserver(es => es.forEach(e => {
  if (e.isIntersecting) links.forEach(l => l.classList.toggle('active', l.getAttribute('href') === '#' + e.target.id));
}), { rootMargin: '-40% 0px -55% 0px' });
$$('section[id]').forEach(s => spy.observe(s));

// Scroll reveal
const rv = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); rv.unobserve(e.target); } }), { threshold: .12 });
$$('.reveal').forEach(el => rv.observe(el));

// Gallery filter + lightbox
$$('[data-filter]').forEach(b => b.addEventListener('click', () => {
  $$('[data-filter]').forEach(x => x.setAttribute('aria-pressed', x === b));
  $$('.gal-item').forEach(i => i.classList.toggle('hidden', b.dataset.filter !== 'all' && i.dataset.cat !== b.dataset.filter));
}));
const box = $('#lightbox'), boxImg = $('#lightbox-img');
if (box) {
  $$('.gal-item').forEach(i => i.addEventListener('click', () => {
    boxImg.src = i.dataset.full; boxImg.alt = i.dataset.alt; box.showModal();
  }));
  box.addEventListener('click', e => { if (e.target === box || e.target.closest('[data-close]')) box.close(); });
}

// Charts: load Chart.js only on pages that have a [data-chart] canvas, then hand the helpers to page scripts
if ($('[data-chart]')) {
  import('./charts.js').then(charts => {
    window.sipadesCharts = charts;
    window.dispatchEvent(new CustomEvent('charts:ready', { detail: charts }));
  });
}

// Subtle hero parallax: only the photo moves (transform only), off when reduced motion is requested
const heroMedia = document.getElementById('heroMedia');
if (heroMedia) {
  const still = matchMedia('(prefers-reduced-motion: reduce)');
  let ticking = false;
  const paint = () => {
    ticking = false;
    const height = heroMedia.parentElement.offsetHeight;
    heroMedia.style.transform = still.matches || scrollY > height ? heroMedia.style.transform : `translate3d(0, ${scrollY * 0.2}px, 0)`;
    if (still.matches) heroMedia.style.transform = '';
  };
  addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(paint); } }, { passive: true });
  still.addEventListener('change', paint);
  paint();
}
