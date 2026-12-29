import './landing.js';

const $ = (s, c = document) => c.querySelector(s);
const $$ = (s, c = document) => [...c.querySelectorAll(s)];
const still = matchMedia('(prefers-reduced-motion: reduce)');
const out = 'cubic-bezier(.16, 1, .3, 1)';

// Budget bars fill once, when they come into view
const fill = new IntersectionObserver(es => es.forEach(e => {
  if (e.isIntersecting) { e.target.classList.add('in'); fill.unobserve(e.target); }
}), { threshold: .2 });
$$('.lp-batang').forEach(bar => fill.observe(bar));

// Replace a block; its bars move from their old value to the new one and its large amounts fade in
const swap = (block, next) => {
  const value = bar => bar.style.getPropertyValue('--isi').trim();
  const before = $$('.lp-batang', block).map(value);
  block.innerHTML = next.innerHTML;
  $$('.lp-batang', block).forEach((bar, index) => {
    bar.classList.add('in');
    if (still.matches) return;
    $('i', bar).animate([{ transform: `scaleX(${before[index] ?? 0})` }, { transform: `scaleX(${value(bar)})` }], { duration: 1000, easing: out });
  });
  if (still.matches) return;
  $$('.lp-nominal, .lp-biaya-nominal', block).forEach(amount => amount.animate(
    [{ opacity: 0, transform: 'translateY(14px)' }, { opacity: 1, transform: 'none' }], { duration: 700, easing: out }));
};

// Budget year: fetch the same page for the chosen year and swap every [data-isi]; the address keeps the year
const yearForm = $('[data-tahun]');
if (yearForm) {
  let request;
  yearForm.addEventListener('change', async () => {
    const url = new URL(location.pathname, location.origin);
    url.search = new URLSearchParams(new FormData(yearForm));
    request?.abort();
    const current = request = new AbortController();
    try {
      const response = await fetch(url, { signal: current.signal });
      if (!response.ok) throw new Error(response.status);
      const page = new DOMParser().parseFromString(await response.text(), 'text/html');
      $$('[data-isi]').forEach(block => swap(block, $(`[data-isi="${block.dataset.isi}"]`, page)));
      history.replaceState(null, '', url);
    } catch {
      if (!current.signal.aborted) location.assign(url);
    }
  });
}
