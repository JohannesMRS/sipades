@props(['title', 'text' => null, 'crumb', 'crumbUrl', 'image' => null, 'imageAlt' => '', 'tall' => false, 'tabs' => false, 'plain' => false, 'article' => false])
{{-- Kepala halaman dalam. Tanpa :image, foto sawah beranda yang dipakai. :tabs menampilkan navigasi antarhalaman anggaran. :plain tanpa foto. :article untuk isi berita: tanpa foto dan judul lebih kecil. --}}
<section @class(['lp', 'lp-judul', 'lp-judul-tinggi' => $tall, 'lp-judul-polos' => $plain || $article, 'lp-judul-berita' => $article])>
  @unless($plain || $article)
  <div class="lp-judul-foto">
    @if($image)
      <img src="{{ $image }}" alt="{{ $imageAlt }}" fetchpriority="high">
    @else
      <img src="{{ asset('images/hero-sawah-1600.webp') }}"
        srcset="{{ asset('images/hero-sawah-1280.webp') }} 1280w, {{ asset('images/hero-sawah-1600.webp') }} 1600w"
        sizes="100vw" width="1600" height="1066" fetchpriority="high" alt="">
    @endif
  </div>
  @endunless
  <div class="lp-x">
    <nav class="lp-remah" aria-label="Breadcrumb">
      <a href="{{ $crumbUrl }}">{{ $crumb }}</a> <span aria-hidden="true">/</span> <span aria-current="page">{{ \Illuminate\Support\Str::limit($title, 40) }}</span>
    </nav>
    <h1>{{ $title }}</h1>
    @if(filled($text))<p class="lp-judul-teks">{{ $text }}</p>@endif
    @if($tabs)
      <nav class="lp-tab" aria-label="Halaman layanan">
        @foreach(['apbdes' => 'APBDes', 'realisasi' => 'Realisasi Anggaran', 'pembangunan' => 'Informasi Pembangunan', 'dokumen' => 'Dokumen Publik'] as $route => $label)
          <a href="{{ route($route) }}"@if(request()->routeIs($route)) aria-current="page"@endif>{{ $label }}</a>
        @endforeach
      </nav>
    @endif
  </div>
</section>
