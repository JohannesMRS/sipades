@props(['name', 'hasProfile' => false, 'hasNews' => false])
<section id="beranda" class="lp lp-hero">
  <div class="lp-hero-foto">
    <div class="lp-geser" data-geser=".22">
      <img src="{{ asset('images/hero-sawah-1600.webp') }}"
        srcset="{{ asset('images/hero-sawah-1280.webp') }} 1280w, {{ asset('images/hero-sawah-1600.webp') }} 1600w"
        sizes="max(100vw, 150vh)" width="1600" height="1066" fetchpriority="high"
        alt="Petani di tengah sawah hijau dengan pohon kelapa dan pegunungan">
    </div>
  </div>
  <div class="lp-x">
    <h1>
      @foreach(['Mengenal Desa,', 'Membangun Masa', 'Depan Bersama.'] as $line)
        <span class="lp-baris"><span style="--i: {{ $loop->index }}">{{ $line }}</span></span>
      @endforeach
    </h1>
    <p>Selamat datang di website resmi {{ $name }}</p>
    <div class="lp-aksi">
      @if($hasProfile)
        <a class="lp-btn lp-btn-utama" href="{{ route('profil-desa') }}">Selengkapnya Tentang Desa</a>
      @else
        <a class="lp-btn lp-btn-utama" href="#profil">Profil Desa</a>
      @endif
      @if($hasNews)<a class="lp-btn" href="#informasi">Berita &amp; Pengumuman</a>@endif
    </div>
  </div>
</section>
