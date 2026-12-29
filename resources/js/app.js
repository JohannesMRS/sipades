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

// Lightbox: the page script opens it, a click on the backdrop or the close button closes it
const box = $('#lightbox');
if (box) {
  box.addEventListener('click', e => { if (e.target === box || e.target.closest('[data-close]')) box.close(); });
}

// Charts: load Chart.js only on pages that have a [data-chart] canvas, then hand the helpers to page scripts
if ($('[data-chart]')) {
  import('./charts.js').then(charts => {
    window.sipadesCharts = charts;
    window.dispatchEvent(new CustomEvent('charts:ready', { detail: charts }));
  });
}
