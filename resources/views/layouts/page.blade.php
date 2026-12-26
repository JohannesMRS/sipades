@php
  $setting = \App\Models\VillageSetting::query()->find(1);
  $v = [
    'name' => $setting?->name ?: 'Desa',
    'logo' => $setting?->logo ?: 'images/logo.png',
    'transparency' => config('village.transparency', []),
    'contact' => [
      'address' => $setting?->address ?: config('village.contact.address', '—'),
      'phone' => $setting?->phone ?: '—',
      'email' => $setting?->email ?: '—',
    ],
  ];
  $activeMenu = match (true) {
    request()->routeIs('apbdes', 'realisasi', 'pembangunan', 'dokumen') => 'layanan',
    request()->routeIs('berita', 'berita.show') => 'informasi',
    request()->routeIs('profil-desa') => 'profil',
    default => null,
  };
  $menu = ['beranda' => 'Beranda', 'layanan' => 'Anggaran Desa', 'profil' => 'Profil Desa', 'pemerintahan' => 'Pemerintahan', 'informasi' => 'Informasi', 'potensi' => 'Potensi Desa', 'kontak' => 'Kontak'];
  $menuUrl = fn (string $id): string => $id === 'layanan' ? route('apbdes') : url('/').'#'.$id;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title') — {{ $v['name'] }}</title>
  @hasSection('meta-description')
    <meta name="description" content="@yield('meta-description')">
  @endif
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@500;600;700;800&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<a href="#isi" class="skip-link">Langsung ke isi</a>
<header id="navbar" data-solid class="sticky top-0 z-40">
  <div class="container-x flex items-center justify-between h-16 lg:h-[4.5rem] gap-4">
    <a href="{{ url('/') }}" class="flex items-center gap-2.5" aria-label="{{ $v['name'] }}">
      <span class="flex rounded-md bg-white p-1"><img src="{{ asset($v['logo']) }}" alt="Logo {{ $v['name'] }}" class="h-8 w-auto"></span>
      <span class="brand font-display font-bold truncate max-w-[11rem] sm:max-w-none">{{ $v['name'] }}</span>
    </a>
    <nav class="hidden lg:flex gap-5 xl:gap-7" aria-label="Utama">
      @foreach($menu as $id => $label)<a href="{{ $menuUrl($id) }}" @class(['nav-link', 'active' => $activeMenu === $id]) @if($activeMenu === $id) aria-current="page" @endif>{{ $label }}</a>@endforeach
    </nav>
    <button id="nav-toggle" class="burger lg:hidden grid place-items-center size-11 -mr-2" aria-expanded="false" aria-controls="mobile-menu" aria-label="Buka menu">
      <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
    </button>
  </div>
  <div id="mobile-menu" class="hidden lg:hidden bg-surface border-t border-[var(--line)] shadow-lg">
    <nav class="container-x py-2 grid" aria-label="Seluler">
      @foreach($menu as $id => $label)<a href="{{ $menuUrl($id) }}" @class(['py-3.5 font-display font-medium border-b border-[var(--line)] last:border-0', 'text-primary' => $activeMenu === $id]) @if($activeMenu === $id) aria-current="page" @endif>{{ $label }}</a>@endforeach
    </nav>
  </div>
</header>

<main id="isi" tabindex="-1">@yield('content')</main>

<x-site-footer :name="$v['name']" :logo="$v['logo']" :menu="$menu" :transparency="$v['transparency']" :contact="$v['contact']" :menu-base="url('/')" :back-link="true" />

<div id="tip" hidden></div>
<dialog id="lightbox" aria-label="Pratinjau gambar">
  <button data-close class="absolute right-3 top-3 btn btn-primary !min-h-0 !p-2 size-10" aria-label="Tutup">✕</button>
  <img id="lightbox-img" class="block w-full max-h-[85vh] object-contain" src="" alt="">
</dialog>

<script>
const rp = n => 'Rp\u00A0' + Math.round(n).toLocaleString('id-ID');
const cm = n => n >= 1e9 ? (n / 1e9).toLocaleString('id-ID', { maximumFractionDigits: 2 }) + ' miliar' : Math.round(n / 1e6).toLocaleString('id-ID') + ' juta';
const pc = (r, b) => b ? Math.round(r / b * 1000) / 10 : 0;
// Percentage text with one decimal, the same rounding everywhere (68,1%)
const pcText = (r, b) => pc(r, b).toLocaleString('id-ID') + '%';
const sum = (a, f) => a.reduce((s, x) => s + f(x), 0);
const q = s => document.querySelector(s);
// Escapes text from the database before it goes into innerHTML templates (admin input must never become markup)
const esc = v => String(v ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const qa = s => [...document.querySelectorAll(s)];
// Projects store "Akan Dilaksanakan"; the public site shows it as "Belum Dimulai", like budget activities
const statusText = s => s === 'Akan Dilaksanakan' ? 'Belum Dimulai' : s;
// Status of an activity or project: a coloured dot plus the status text, same size as the table text
const statusLabel = s => `<span class="status ${s === 'Selesai' ? 'status-done' : s === 'Sedang Berjalan' ? 'status-running' : 'status-idle'}">${esc(statusText(s))}</span>`;
// Percentage with a small progress bar
const progressCell = p => `<span class="progress-cell"><span>${p.toLocaleString('id-ID')}%</span><span class="progress-track"><i style="width:${Math.min(p, 100)}%"></i></span></span>`;
// Numbered pagination: ‹ 1 2 3 … 8 › plus "Menampilkan a–b dari n"; buttons carry data-go for the page's click handler
function pagerHtml({ page, pages, start, shown, total, noun }) {
  if (!total) return '';
  const icon = d => `<svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="${d}"/></svg>`;
  const list = pages <= 7 ? Array.from({ length: pages }, (_, i) => i + 1)
    : [...new Set([1, pages, page - 1, page, page + 1].filter(n => n >= 1 && n <= pages))].sort((a, b) => a - b)
        .flatMap((n, i, all) => i && n - all[i - 1] > 1 ? ['…', n] : [n]);
  const btn = (n, label, content, extra = '') => `<li><button type="button" class="page-btn" data-go="${n}" aria-label="${label}" ${extra}>${content}</button></li>`;
  return `<p class="text-muted">Menampilkan ${start + 1}–${start + shown} dari ${total} ${noun}</p>
    <ul class="flex flex-wrap gap-1.5" aria-label="Halaman">
      ${btn(page - 1, 'Halaman sebelumnya', icon('M15 6l-6 6 6 6'), page === 1 ? 'disabled' : '')}
      ${list.map(n => n === '…' ? '<li class="self-center px-1 text-muted" aria-hidden="true">…</li>' : btn(n, `Halaman ${n}`, n, n === page ? 'aria-current="page"' : '')).join('')}
      ${btn(page + 1, 'Halaman berikutnya', icon('M9 6l6 6-6 6'), page === pages ? 'disabled' : '')}
    </ul>`;
}
// Runs fn with the chart helpers from resources/js/charts.js once they are loaded
const whenCharts = fn => window.sipadesCharts ? fn(window.sipadesCharts) : addEventListener('charts:ready', e => fn(e.detail), { once: true });

// Tooltip
const tip = q('#tip');
document.addEventListener('mouseover', e => { const t = e.target.closest('[data-tip]'); if (t) { tip.textContent = t.dataset.tip; tip.hidden = false; } else tip.hidden = true; });
document.addEventListener('mousemove', e => { tip.style.left = Math.min(e.clientX + 12, innerWidth - tip.offsetWidth - 8) + 'px'; tip.style.top = e.clientY + 16 + 'px'; });
document.addEventListener('focusin', e => { const t = e.target.closest('[data-tip]'); if (!t) return; const r = t.getBoundingClientRect(); tip.textContent = t.dataset.tip; tip.hidden = false; tip.style.left = Math.max(8, r.left) + 'px'; tip.style.top = r.bottom + 8 + 'px'; });
document.addEventListener('focusout', () => tip.hidden = true);
</script>
@stack('scripts')
</body>
</html>
