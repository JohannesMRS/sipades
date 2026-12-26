@php
  $v = $v ?? ['name' => 'Desa', 'logo' => 'images/logo.png', 'stats' => [], 'officials' => [], 'news' => [], 'potentials' => [], 'transparency' => [], 'gallery' => [], 'contact' => ['address' => '—', 'phone' => '—', 'email' => '—', 'hours' => '—', 'map_embed' => null, 'map_link' => '#'], 'images' => ['profile' => 'images/desa.jpg']];
  $menu = ['beranda' => 'Beranda', 'layanan' => 'Anggaran Desa', 'profil' => 'Profil Desa', 'pemerintahan' => 'Pemerintahan', 'informasi' => 'Informasi', 'potensi' => 'Potensi Desa', 'kontak' => 'Kontak'];
  $cats = collect($v['gallery'])->pluck('cat')->unique();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $v['name'] }}</title>
  <meta name="description" content="Informasi, potensi, dan layanan {{ $v['name'] }} dalam satu platform digital.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@500;600;700;800&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet">
  <script>document.documentElement.classList.add('js')</script>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<a href="#main" class="skip-link">Langsung ke isi</a>
<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:z-50 focus:bg-white focus:p-3">Lewati ke konten</a>

{{-- NAVBAR --}}
<header id="navbar" class="fixed inset-x-0 top-0 z-40">
  <div class="container-x flex items-center justify-between h-16 lg:h-[4.5rem] gap-4">
    <a href="#beranda" class="flex items-center gap-2.5" aria-label="{{ $v['name'] }}">
      <span class="flex rounded-md bg-white p-1"><img src="{{ asset($v['logo']) }}" alt="Logo {{ $v['name'] }}" class="h-8 w-auto"></span>
      <span class="brand font-display font-bold truncate max-w-[11rem] sm:max-w-none">{{ $v['name'] }}</span>
    </a>
    <nav class="hidden lg:flex gap-5 xl:gap-7" aria-label="Utama">
      @foreach($menu as $id => $label)<a data-nav href="#{{ $id }}" class="nav-link">{{ $label }}</a>@endforeach
    </nav>
    <button id="nav-toggle" class="burger lg:hidden grid place-items-center size-11 -mr-2" aria-expanded="false" aria-controls="mobile-menu" aria-label="Buka menu">
      <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
    </button>
  </div>
  <div id="mobile-menu" class="hidden lg:hidden bg-surface border-t border-[var(--line)] shadow-lg">
    <nav class="container-x py-2 grid" aria-label="Seluler">
      @foreach($menu as $id => $label)
        <a href="#{{ $id }}" class="py-3.5 font-display font-medium text-ink border-b border-[var(--line)] last:border-0">{{ $label }}</a>
      @endforeach
    </nav>
  </div>
</header>

<main id="main">
{{-- HERO --}}
<section id="beranda" class="relative isolate min-h-[70svh] md:min-h-[100svh] flex items-end text-white">
  <div class="absolute inset-0 -z-10 overflow-hidden">
    <img id="heroMedia" src="{{ asset('images/desa.jpg') }}" alt="Pemandangan {{ $v['name'] }}" class="absolute inset-x-0 -top-[12%] h-[124%] w-full object-cover will-change-transform" fetchpriority="high">
  </div>
  <div class="absolute inset-0 -z-10 hero-shade"></div>
  <div class="container-x pt-24 pb-12 md:pt-32 md:pb-36">
    <div class="max-w-2xl">
      <p class="text-white/85 mb-3">Selamat datang di website resmi {{ $v['name'] }}</p>
      <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold">Dana Desa, Terbuka untuk Semua Warga.</h1>
      <p class="mt-5 text-base sm:text-lg text-white/85 max-w-xl">Lihat dari mana dana desa berasal, untuk apa dipakai, dan pembangunan yang sedang berjalan.</p>
      <div class="mt-8 flex flex-col sm:flex-row gap-3">
        <a href="{{ route('apbdes') }}" class="btn btn-light">Lihat Anggaran Desa</a>
        <a href="#informasi" class="btn btn-outline-light">Berita &amp; Pengumuman</a>
      </div>
    </div>
  </div>
</section>

{{-- Di HP statistik penduduk tampil setelah ringkasan anggaran, agar angka anggaran masuk layar pertama; di layar lebar kartu statistik tetap menumpuk di bawah hero --}}
<div class="flex flex-col">
{{-- STATISTIK --}}
<section aria-label="Statistik desa" class="order-2 md:order-1 relative z-10 bg-surface pb-12 md:bg-transparent md:pb-0 md:-mt-16">
  <div class="container-x">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-px bg-[var(--line)] rounded-lg overflow-hidden border border-[var(--line)] shadow-sm">
      @foreach($v['stats'] as $s)
        <div class="bg-surface p-4 sm:p-6 flex items-center gap-3 sm:gap-4">
          <span class="text-primary-deep shrink-0 hidden sm:block"><x-icon :name="$s['icon']" class="size-7"/></span>
          <div>
            <p class="font-display text-xl sm:text-3xl font-extrabold text-primary leading-none">{{ $s['value'] }}</p>
            <p class="mt-1 text-sm text-muted">{{ $s['label'] }}</p>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

{{-- LAYANAN & TRANSPARANSI --}}
<section id="layanan" class="order-1 md:order-2 section !pt-8 md:!pt-[clamp(3rem,8vw,5.5rem)] bg-surface md:!mt-16">
  <div class="container-x">
    <div class="grid lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)] gap-10 lg:gap-16 items-start">
      <div class="reveal">
        <x-section-heading title="Layanan & Transparansi Publik" text="Ringkasan anggaran desa tahun berjalan, langsung dari data APBDes." text-class="hidden md:block" />
        @if($v['budget'] ?? null)
          @php $b = $v['budget']; @endphp
          <a href="{{ route('realisasi') }}" class="group block tabular-nums rounded-lg -m-4 p-4 hover:bg-[var(--bg)] transition-colors motion-reduce:transition-none">
            <p class="text-muted">Belanja desa yang sudah terealisasi, tahun anggaran {{ $b['year'] }}</p>
            <p class="font-display font-extrabold leading-none text-primary text-[clamp(3.5rem,8vw,5.5rem)]">{{ str_replace('.', ',', (string) $b['percent']) }}%</p>
            <div class="mt-5 h-3 rounded-full bg-tint overflow-hidden" role="img" aria-label="{{ str_replace(".", ",", (string) $b["percent"]) }} persen belanja terealisasi"><div class="h-full rounded-full bg-primary" style="width: {{ min($b['percent'], 100) }}%"></div></div>
            <dl class="mt-7 grid sm:grid-cols-3 gap-4">
              @foreach([['Pendapatan', 'income'], ['Belanja', 'expense'], ['Terealisasi', 'realized']] as [$label, $key])
                <div><dt class="text-sm text-muted">{{ $label }}</dt><dd class="font-display font-bold text-lg text-primary-deep whitespace-nowrap">{{ $b[$key] }}</dd></div>
              @endforeach
            </dl>
            <p class="mt-4 text-sm text-muted"><span class="font-semibold text-[var(--ink)]">Realisasi:</span> dana yang sudah dibayarkan.</p>
            @if($b['has_gap'])
              <p class="mt-1 text-sm text-muted">Selisih belanja ditutup dari pembiayaan desa.</p>
            @endif
            @if($b['updated'])
              <p class="mt-1 text-sm text-muted">Data diperbarui {{ $b['updated'] }} oleh Pemerintah Desa.</p>
            @endif
          </a>
        @endif
      </div>
      <ul class="border-t border-[var(--line)] reveal">
        @foreach($v['transparency'] as $t)
          <li class="border-b border-[var(--line)]">
            <a href="{{ url($t['url']) }}" class="group flex items-center justify-between gap-6 py-5 sm:py-6 text-[var(--ink)]">
              <span>
                <span class="block font-display font-bold text-xl text-primary-deep group-hover:text-primary transition-colors">{{ $t['title'] }}</span>
                <span class="block text-muted">{{ $t['text'] }}</span>
              </span>
              <svg viewBox="0 0 24 24" class="size-6 shrink-0 text-primary transition-transform group-hover:translate-x-1 motion-reduce:transition-none" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
          </li>
        @endforeach
      </ul>
    </div>
  </div>
</section>
</div>

{{-- PROFIL --}}
<section id="profil" class="section bg-[var(--bg)]">
  <div class="container-x grid md:grid-cols-2 gap-10 md:gap-16 items-center">
    <div class="relative order-2 md:order-1 reveal">
      <div class="relative aspect-[9/7] overflow-hidden rounded-md bg-tint">
        <img class="img-cover" loading="lazy" src="{{ $v['profile']['image'] ?? '/images/desa.jpg' }}" alt="Suasana {{ $v['name'] }}">
      </div>
    </div>
    <div class="order-1 md:order-2 reveal">
      <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-primary-deep">Mengenal Lebih Dekat Desa Kami</h2>
      @if(filled($v['profile']['description'] ?? null))
        <p class="mt-4 text-muted">{{ $v['profile']['description'] }}</p>
      @endif
      @if($v['profile']['has_content'] ?? false)
        <a href="{{ route('profil-desa') }}" class="btn btn-primary mt-6 w-full sm:w-auto">Selengkapnya Tentang Desa</a>
      @endif
    </div>
  </div>
  @if(filled($v['profile']['vision'] ?? null) || filled($v['profile']['missions'] ?? []))
    <div class="container-x mt-14 md:mt-20 pt-10 md:pt-12 border-t border-[var(--line)] grid md:grid-cols-[10rem_minmax(0,1fr)] gap-x-12 gap-y-6 reveal">
      @if(filled($v['profile']['vision'] ?? null))
        <h3 class="font-semibold text-primary">Visi</h3>
        <blockquote class="font-display font-medium text-[clamp(1.3rem,2.4vw,1.75rem)] leading-snug text-primary-deep max-w-3xl whitespace-pre-line">{{ $v['profile']['vision'] }}</blockquote>
      @endif
      @if(filled($v['profile']['missions'] ?? []))
        <h3 class="font-semibold text-primary md:mt-4">Misi</h3>
        <ol class="grid gap-5 max-w-3xl md:mt-4">
          @foreach($v['profile']['missions'] as $mission)
            <li class="grid grid-cols-[3rem_minmax(0,1fr)] items-baseline"><span class="font-display font-bold text-xl text-primary tabular-nums" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><span>{{ $mission }}</span></li>
          @endforeach
        </ol>
      @endif
    </div>
  @endif
</section>

{{-- PEMERINTAHAN --}}
<section id="pemerintahan" class="section bg-surface">
  <div class="container-x">
    <x-section-heading class="reveal" title="Pemerintahan Desa" text="Perangkat desa yang melayani masyarakat." />
    @php
      $orgLevels = collect($v['officials'])->groupBy(fn ($o) => str_contains(strtolower($o['role']), 'kepala desa') ? 0 : (str_contains(strtolower($o['role']), 'sekretaris') ? 1 : 2))->sortKeys()->values();
    @endphp
    <div class="org reveal">
      @foreach($orgLevels as $depth => $people)
        <div class="org-row {{ $loop->first ? '' : ($people->count() > 1 ? 'many' : 'single') }}" style="--depth: {{ $depth }}; --n: {{ min($people->count(), 4) }}">
          @foreach($people as $o)
            <figure class="person {{ $loop->parent->first ? 'lead' : '' }}">
              <div class="person-photo"><img class="img-cover" loading="lazy" src="{{ $o['photo'] }}" alt="Foto {{ $o['role'] }}"></div>
              <figcaption>
                <p class="font-display font-bold leading-snug text-primary-deep">{{ $o['name'] }}</p>
                <p class="text-sm text-muted">{{ $o['role'] }}</p>
              </figcaption>
            </figure>
          @endforeach
        </div>
      @endforeach
    </div>
  </div>
</section>

{{-- INFORMASI & BERITA --}}
<section id="informasi" class="section bg-[var(--bg)]">
  <div class="container-x">
    <div class="flex flex-wrap items-end justify-between gap-x-6">
      <x-section-heading class="reveal" title="Informasi & Berita" text="Kabar terbaru, pengumuman penting, dan informasi publik." />
      <a href="{{ route('berita') }}" class="btn btn-ghost mb-8 md:mb-10 hidden sm:inline-flex">Lihat Semua Berita</a>
    </div>
    @php
      $notices = collect($v['news'])->where('category', 'Pengumuman');
      $stories = collect($v['news'])->where('category', '!=', 'Pengumuman');
    @endphp
    <div class="grid {{ $notices->isNotEmpty() && $stories->isNotEmpty() ? 'lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)]' : '' }} gap-8 lg:gap-14 items-start">
      @if($notices->isNotEmpty())
        <div class="notice-board reveal">
          <h3 class="font-display font-bold text-lg text-[var(--warn-text)]">Pengumuman</h3>
          @foreach($notices as $n)
            <article class="mt-5">
              <a href="{{ $n['url'] ?? '#' }}" class="group block">
                <time @if($n['datetime'] ?? null) datetime="{{ $n['datetime'] }}" @endif class="block text-sm text-[var(--warn-text)]">{{ $n['date'] }}</time>
                <h4 class="mt-1 font-display font-bold text-xl leading-snug text-primary-deep group-hover:underline">{{ $n['title'] }}</h4>
              </a>
              @if(filled($n['excerpt'] ?? null))<p class="mt-2 text-muted">{{ $n['excerpt'] }}</p>@endif
            </article>
          @endforeach
        </div>
      @endif
      @if($stories->isNotEmpty())
        <ul class="reveal">
          @foreach($stories as $n)
            <li class="border-b border-[var(--line)] first:border-t">
              <a href="{{ $n['url'] ?? '#' }}" class="group grid grid-cols-[4rem_minmax(0,1fr)] sm:grid-cols-[4.5rem_minmax(0,1fr)_7rem] gap-4 sm:gap-5 py-5 items-start">
                <time @if($n['datetime'] ?? null) datetime="{{ $n['datetime'] }}" @endif class="text-center rounded-md border border-[var(--line)] bg-surface py-1.5">
                  <span class="block font-display font-bold text-2xl leading-tight text-primary-deep">{{ $n['day'] ?? '—' }}</span>
                  <span class="block text-sm text-muted">{{ $n['month'] ?? '' }}</span>
                </time>
                <span class="min-w-0">
                  <span class="text-sm font-semibold text-primary">{{ $n['category'] }}</span>
                  <h4 class="font-display font-semibold leading-snug text-primary-deep group-hover:underline">{{ $n['title'] }}</h4>
                  @if(filled($n['excerpt'] ?? null))<p class="mt-1 text-muted line-clamp-2">{{ $n['excerpt'] }}</p>@endif
                </span>
                @if(filled($n['image'] ?? null))
                  <img class="hidden sm:block w-28 aspect-[4/3] object-cover rounded-md" loading="lazy" src="{{ $n['image'] }}" alt="">
                @endif
              </a>
            </li>
          @endforeach
        </ul>
      @endif
    </div>
    <a href="{{ route('berita') }}" class="btn btn-ghost mt-8 w-full sm:hidden">Lihat Semua Berita</a>
  </div>
</section>

{{-- POTENSI --}}
<section id="potensi" class="section bg-primary-deep text-white">
  <div class="container-x">
    <x-section-heading class="reveal" :light="true" title="Potensi Desa" text="Wisata, usaha warga, hasil bumi, dan budaya yang menjadi kekuatan desa." />
    <div class="grid grid-cols-2 md:grid-cols-3 auto-rows-[14rem] md:auto-rows-[15rem] gap-3">
      @foreach($v['potentials'] as $i => $p)
        @php
          $span = match($i) { 0 => 'col-span-2 md:row-span-2', 3 => 'col-span-2', 4 => 'col-span-2 md:col-span-1', default => '' };
        @endphp
        <article class="relative overflow-hidden rounded-md bg-primary {{ $span }}">
          <img class="img-cover absolute inset-0" loading="lazy" src="{{ $p['image'] }}" alt="">
          <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/10 to-transparent"></div>
          <div class="absolute inset-x-0 bottom-0 p-4 sm:p-5">
            <p class="text-sm text-white/80">{{ $p['category'] }}</p>
            <h3 class="mt-0.5 font-bold text-lg {{ $i === 0 ? 'sm:text-2xl' : '' }}">{{ $p['title'] }}</h3>
            <p class="mt-1 text-sm text-white/85 {{ $i === 0 ? '' : 'hidden sm:block' }}">{{ $p['text'] }}</p>
          </div>
        </article>
      @endforeach
    </div>
  </div>
</section>

{{-- GALERI --}}
<section id="galeri" class="section bg-[var(--bg)]">
  <div class="container-x">
    <x-section-heading class="reveal" title="Galeri Desa" text="Potret kegiatan dan lingkungan desa." />
    @if($cats->count() > 1)
    <div class="flex flex-wrap gap-2 mb-6" role="group" aria-label="Filter galeri">
      <button data-filter="all" aria-pressed="true" class="chip">Semua</button>
      @foreach($cats as $c)<button data-filter="{{ $c }}" aria-pressed="false" class="chip">{{ $c }}</button>@endforeach
    </div>
    @endif
    <div class="grid grid-cols-2 md:grid-cols-3 gap-2 sm:gap-3">
      @foreach($v['gallery'] as $g)
        <button class="gal-item aspect-[4/3] rounded-md overflow-hidden bg-primary" data-cat="{{ $g['cat'] }}" data-full="{{ $g['src'] }}" data-alt="{{ $g['alt'] }}" aria-label="Perbesar: {{ $g['alt'] }}">
          <img class="img-cover" loading="lazy" src="{{ $g['src'] }}" alt="{{ $g['alt'] }}">
        </button>
      @endforeach
    </div>
  </div>
</section>

{{-- KONTAK --}}
<section id="kontak" class="section bg-surface">
  <div class="container-x">
    <div class="grid lg:grid-cols-2 overflow-hidden rounded-xl bg-primary-deep text-white reveal">
      <div class="p-6 sm:p-10">
        <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold">Kontak & Lokasi</h2>
        @php
          $phoneDigits = preg_replace('/[^0-9+]/', '', (string) ($v['contact']['phone'] ?? ''));
          $email = (string) ($v['contact']['email'] ?? '');
          $contactLinks = [
              'phone' => $phoneDigits !== '' ? 'tel:'.$phoneDigits : null,
              'email' => filter_var($email, FILTER_VALIDATE_EMAIL) ? 'mailto:'.$email : null,
          ];
          $contactAction = $contactLinks['phone'] ?? $contactLinks['email'];
        @endphp
        <ul class="mt-6 grid gap-5">
          @foreach([['pin','Alamat','address'],['phone','Telepon','phone'],['mail','Email','email'],['clock','Jam Operasional','hours']] as [$ic,$lb,$k])
            <li class="flex gap-4">
              <span class="mt-0.5 text-[var(--primary-soft)]"><x-icon :name="$ic" class="size-6"/></span>
              <div><p class="font-display font-semibold text-sm">{{ $lb }}</p>
                @if(($contactLinks[$k] ?? null))
                  <a href="{{ $contactLinks[$k] }}" class="inline-flex items-center min-h-11 text-white/80 underline underline-offset-4 decoration-white/40 hover:text-white">{{ $v['contact'][$k] }}</a>
                @else
                  <p class="text-white/80">{{ $v['contact'][$k] }}</p>
                @endif
              </div>
            </li>
          @endforeach
        </ul>
        @if($contactAction)
          <a href="{{ $contactAction }}" class="btn btn-light mt-8 w-full sm:w-auto">Hubungi Pemerintah Desa</a>
        @endif
      </div>
      <div class="relative min-h-72 lg:min-h-0 bg-primary">
        @if($v['contact']['map_embed'])
          <iframe src="{{ $v['contact']['map_embed'] }}" title="Peta lokasi kantor desa" class="absolute inset-0 size-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
          <a href="{{ $v['contact']['map_link'] }}" target="_blank" rel="noopener" class="btn btn-light !min-h-10 text-sm absolute bottom-3 left-3 shadow">Buka di Google Maps</a>
        @else
          <div class="h-full min-h-72 grid place-items-center text-center p-6 text-white/80">
            <div><x-icon name="map" class="size-8 mx-auto text-[var(--primary-soft)]"/><p class="mt-2 text-sm">Peta Google Maps akan ditampilkan di sini.</p></div>
          </div>
        @endif
      </div>
    </div>
  </div>
</section>
</main>

{{-- FOOTER --}}
<x-site-footer :name="$v['name']" :logo="$v['logo']" :menu="$menu" :transparency="$v['transparency']" :contact="$v['contact']" />

<dialog id="lightbox" aria-label="Pratinjau gambar">
  <button data-close class="absolute right-3 top-3 btn btn-primary !min-h-0 !p-2 size-10" aria-label="Tutup">✕</button>
  <img id="lightbox-img" class="block w-full max-h-[85vh] object-contain" src="" alt="">
</dialog>
</body>
</html>
