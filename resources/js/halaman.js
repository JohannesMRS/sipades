import './landing.js';

const $ = (s, c = document) => c.querySelector(s);
const $$ = (s, c = document) => [...c.querySelectorAll(s)];
const still = matchMedia('(prefers-reduced-motion: reduce)');
const out = 'cubic-bezier(.16, 1, .3, 1)';

// Budget bars fill once, when they come into view
const fill = new IntersectionObserver(es => es.forEach(e => {
  if (e.isIntersecting) { e.target.classList.add('in'); fill.unobserve(e.target); }
}), { threshold: .2 });
const blocks = $$('[data-isi]').map(element => ({ element, html: element.innerHTML }));
$$('.lp-batang').forEach(bar => fill.observe(bar));

// Replace a block; its bars move from their old value to the new one and its large amounts fade in
const swap = (block, next) => {
  const value = bar => bar.style.getPropertyValue('--isi').trim();
  const before = $$('.lp-batang', block).map(value);
  block.innerHTML = next.innerHTML;
  $$('.lp-m', block).forEach(element => element.classList.add('in'));
  $$('.lp-batang', block).forEach((bar, index) => {
    bar.classList.add('in');
    if (still.matches) return;
    $('i', bar).animate([{ transform: `scaleX(${before[index] ?? 0})` }, { transform: `scaleX(${value(bar)})` }], { duration: 1000, easing: out });
  });
  if (still.matches) return;
  $$('.lp-nominal, .lp-biaya-nominal, .lp-hasil :is(.lp-persen, dd), .lp-proyek li, .lp-proyek-kosong, .lp-dok li, .lp-kabar li', block).forEach(amount => amount.animate(
    [{ opacity: 0, transform: 'translateY(14px)' }, { opacity: 1, transform: 'none' }], { duration: 700, easing: out }));
};

// Waiting sign, only when the answer takes longer than a moment
const notice = document.createElement('p');
notice.className = 'lp lp-memuat';
notice.setAttribute('role', 'status');
document.body.append(notice);
let waiting;
const showBusy = on => {
  notice.textContent = on ? 'Memuat…' : '';
  $('main').classList.toggle('lp-sibuk', on);
  blocks.forEach(({ element }) => element.setAttribute('aria-busy', on));
};
const setBusy = on => {
  clearTimeout(waiting);
  if (on) waiting = setTimeout(showBusy, 200, true); else showBusy(false);
};
addEventListener('pagehide', () => setBusy(false));

// Year, filters and page numbers: fetch the same page for the new address and swap every [data-isi] that changed
const yearForm = $('[data-tahun]');
const filterForm = $('[data-saring]');
let request;
const load = async url => {
  request?.abort();
  const current = request = new AbortController();
  setBusy(true);
  try {
    const response = await fetch(url, { signal: current.signal });
    if (!response.ok) throw new Error(response.status);
    const page = new DOMParser().parseFromString(await response.text(), 'text/html');
    blocks.forEach(block => {
      const next = $(`[data-isi="${block.element.dataset.isi}"]`, page);
      if (next.innerHTML === block.html) return;
      swap(block.element, next);
      block.html = next.innerHTML;
    });
    setBusy(false);
    const news = $('[data-kabar]');
    if (news) news.textContent = $('[data-hasil]')?.textContent ?? '';
    history.replaceState(null, '', url);
    return true;
  } catch {
    if (!current.signal.aborted) location.assign(url);
    return false;
  }
};

// The chosen year wins over the hidden year in the filter form
const loadForms = () => {
  const url = new URL(location.pathname, location.origin);
  [filterForm, yearForm].filter(Boolean).forEach(form => new FormData(form).forEach((value, key) => {
    if (value.trim()) url.searchParams.set(key, value.trim());
  }));
  load(url);
};

let typing;
[filterForm, yearForm].filter(Boolean).forEach(form => {
  form.addEventListener('input', e => {
    clearTimeout(typing);
    typing = setTimeout(loadForms, e.target.type === 'search' ? 250 : 0);
  });
  form.addEventListener('submit', e => {
    e.preventDefault();
    clearTimeout(typing);
    loadForms();
  });
});

// Filter and page number links work the same way; the filter form, if any, then follows their address
document.addEventListener('click', async e => {
  const link = e.target.closest('a[data-muat], .lp-halaman a[href]');
  if (!link || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
  e.preventDefault();
  clearTimeout(typing);
  const url = new URL(link.href);
  const target = link.dataset.muat, menu = link.closest('.lp-saring');
  if (filterForm) $$('[name]', filterForm).forEach(field => { field.value = url.searchParams.get(field.name) ?? ''; });
  if (!await load(url)) return;
  if (menu) return $('[aria-current]', menu).focus();
  if (target) return filterForm.elements[target].focus();
  const list = $(url.hash);
  $('h2', list).focus({ preventScroll: true });
  list.scrollIntoView();
});

// Project details open as a dialog, also when the address already names a project
const openProject = hash => {
  const dialog = /^#proyek-\d+$/.test(hash) && $(hash);
  if (dialog) dialog.showModal();
  return dialog;
};
openProject(location.hash);
document.addEventListener('click', e => {
  const link = e.target.closest('a[href^="#proyek-"]');
  if (link && !(e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) && openProject(link.hash)) e.preventDefault();
  if (e.target.matches('.lp-dialog')) e.target.close();
  e.target.closest('[data-tutup]')?.closest('dialog').close();
});

$('[data-cetak]')?.addEventListener('click', () => print());
