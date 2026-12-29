@props(['items' => []])
@php
  $items = collect($items)->values();
@endphp
<section id="informasi" class="lp lp-krem lp-berita" data-lebar>
  <div class="lp-x">
    <div class="lp-kepala">
      <div class="lp-m">
        <h2>Informasi &amp; Berita</h2>
        <p>Kabar terbaru, pengumuman penting, dan informasi publik.</p>
      </div>
      <a class="lp-link lp-m" style="--i: 1" href="{{ route('berita') }}">Lihat Semua Berita</a>
    </div>
    {{-- 1 berita: satu kolom. 2: berdampingan. 3 atau lebih: yang pertama besar, sisanya bertumpuk di kanan --}}
    <ul @class(['lp-berita-isi', 'lp-berita-satu' => $items->count() === 1, 'lp-berita-banyak' => $items->count() > 2]) style="--sisa: {{ max($items->count() - 1, 1) }}">
      @foreach($items as $item)
        <li class="lp-m" style="--i: {{ $loop->index }}">
          <a href="{{ $item['url'] ?? route('berita') }}">
            @if(filled($item['image'] ?? null))
              <div class="lp-berita-foto"><x-landing.foto :src="$item['image']" alt="" sizes="(max-width: 53.75em) 100vw, 55vw" /></div>
            @endif
            <div class="lp-berita-teks">
              <p class="lp-berita-info"><span @class(['lp-pengumuman' => $item['category'] === 'Pengumuman'])>{{ $item['category'] }}</span>, <time @if($item['datetime'] ?? null) datetime="{{ $item['datetime'] }}" @endif>{{ $item['date'] }}</time></p>
              <h3>{{ $item['title'] }}</h3>
              @if(filled($item['excerpt'] ?? null))<p class="lp-berita-ringkas">{{ $item['excerpt'] }}</p>@endif
            </div>
          </a>
        </li>
      @endforeach
    </ul>
  </div>
</section>
