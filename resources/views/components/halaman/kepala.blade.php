@props(['title', 'text' => null, 'crumb', 'crumbUrl', 'image' => null, 'imageAlt' => '', 'tall' => false])
{{-- Kepala halaman dalam. Tanpa :image, foto sawah beranda yang dipakai. --}}
<section @class(['lp', 'lp-judul', 'lp-judul-tinggi' => $tall])>
  <div class="lp-judul-foto">
    @if($image)
      <img src="{{ $image }}" alt="{{ $imageAlt }}" fetchpriority="high">
    @else
      <img src="{{ asset('images/hero-sawah-1600.webp') }}"
        srcset="{{ asset('images/hero-sawah-1280.webp') }} 1280w, {{ asset('images/hero-sawah-1600.webp') }} 1600w"
        sizes="100vw" width="1600" height="1066" fetchpriority="high" alt="">
    @endif
  </div>
  <div class="lp-x">
    <nav class="lp-remah" aria-label="Breadcrumb">
      <a href="{{ $crumbUrl }}">{{ $crumb }}</a> <span aria-hidden="true">/</span> <span aria-current="page">{{ \Illuminate\Support\Str::limit($title, 40) }}</span>
    </nav>
    <h1>{{ $title }}</h1>
    @if(filled($text))<p class="lp-judul-teks">{{ $text }}</p>@endif
  </div>
</section>
