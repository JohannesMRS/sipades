import './image-fallback.js';

// Too late: the page already switched to its version without JavaScript (components/landing/js.blade.php), so leave it as it is
const root = document.documentElement;
if (!root.classList.contains('js')) throw new Error('Skrip terlambat dimuat; halaman tetap memakai versi tanpa JavaScript.');

const $ = (s, c = document) => c.querySelector(s);
const $$ = (s, c = document) => [...c.querySelectorAll(s)];
const still = matchMedia('(prefers-reduced-motion: reduce)');

// Mobile menu
const nav = $('.lp-nav'), toggle = $('.lp-menu'), links = $$('.lp-nav li a');
const setMenu = open => {
  nav.classList.toggle('buka', open);
  toggle.setAttribute('aria-expanded', open);
};
toggle.addEventListener('click', () => setMenu(!nav.classList.contains('buka')));
links.forEach(a => a.addEventListener('click', () => setMenu(false)));
nav.addEventListener('focusout', e => { if (e.relatedTarget && !nav.contains(e.relatedTarget)) setMenu(false); });
document.addEventListener('keydown', e => {
  if (e.key === 'Escape' && nav.classList.contains('buka')) { setMenu(false); toggle.focus(); }
});

// Mark the menu link of the section in view; inner pages link away and keep the link marked by the server
const inPage = links.some(a => a.getAttribute('href').startsWith('#'));
const spy = new IntersectionObserver(es => es.forEach(e => {
  if (!e.isIntersecting) return;
  links.forEach(a => {
    const on = a.hash === '#' + e.target.id;
    a.classList.toggle('on', on);
    if (on) a.setAttribute('aria-current', 'true'); else a.removeAttribute('aria-current');
  });
}), { rootMargin: '-45% 0px -50% 0px' });
if (inPage) $$('main section[id]').forEach(s => spy.observe(s));

// Potentials: one open row at a time, with its photo in the large frame
const rows = $$('.lp-daftar li'), screens = $$('.lp-layar img');
rows.forEach((row, index) => $('button', row).addEventListener('click', () => {
  rows.forEach(r => {
    r.classList.toggle('on', r === row);
    $('button', r).setAttribute('aria-expanded', r === row);
  });
  screens.forEach(photo => photo.classList.toggle('on', +photo.dataset.layar === index));
}));

// Gallery filter and lightbox
const filters = $$('.lp-saring button'), lightbox = $('.lp-lightbox');
filters.forEach(button => button.addEventListener('click', () => {
  filters.forEach(b => b.setAttribute('aria-pressed', b === button));
  $$('.lp-galeri-isi li').forEach(item => { item.hidden = button.dataset.filter !== 'all' && item.dataset.kategori !== button.dataset.filter; });
}));
if (lightbox) {
  const photo = $('img', lightbox);
  document.addEventListener('click', e => {
    const button = e.target.closest('[data-foto]');
    if (!button) return;
    delete photo.dataset.fb;
    photo.src = button.dataset.foto;
    photo.alt = $('img', button).alt;
    lightbox.showModal();
  });
  lightbox.addEventListener('click', e => { if (e.target === lightbox || e.target.closest('.lp-lightbox-tutup')) lightbox.close(); });
}

// Soft reveal, once per element
const reveal = new IntersectionObserver(es => es.forEach(e => {
  if (e.isIntersecting) { e.target.classList.add('in'); reveal.unobserve(e.target); }
}), { threshold: .12, rootMargin: '0px 0px -6% 0px' });
$$('.lp-m, .lp-meter').forEach(el => reveal.observe(el));

// One scroll handler: solid header, shifting photos [data-geser], widening bands [data-lebar]
const photos = $$('[data-geser]'), bands = $$('[data-lebar]');
const paint = () => {
  const height = innerHeight;
  nav.classList.toggle('solid', scrollY > 60);
  photos.forEach(photo => {
    if (still.matches) { photo.style.transform = ''; return; }
    const frame = photo.parentElement.getBoundingClientRect();
    if (frame.bottom < 0 || frame.top > height) return;
    const y = photo.closest('.lp-hero')
      ? Math.max(0, scrollY) * photo.dataset.geser
      : (frame.top + frame.height / 2 - height / 2) / (height / 2 + frame.height / 2) * -frame.height * photo.dataset.geser;
    photo.style.transform = `translate3d(0, ${y.toFixed(1)}px, 0)`;
  });
  bands.forEach(band => {
    const progress = still.matches ? 1 : Math.min(1, Math.max(0, (height - band.getBoundingClientRect().top) / (height * .7)));
    band.style.clipPath = progress < 1 ? `inset(0 ${((1 - progress) * 5).toFixed(2)}%)` : '';
  });
};
let queued = false;
const requestPaint = () => {
  if (queued) return;
  queued = true;
  requestAnimationFrame(() => { queued = false; paint(); });
};
addEventListener('scroll', requestPaint, { passive: true });
addEventListener('resize', requestPaint);
still.addEventListener('change', requestPaint);
paint();
root.setAttribute('data-siap', '');
