@props(['items' => []])
@php
  $items = collect($items)->filter(fn (array $item): bool => filled($item['src']))->values();
  $categories = $items->pluck('cat')->unique()->values();
@endphp
@if($items->isNotEmpty())
<section id="galeri" class="lp lp-galeri">
  <div class="lp-x lp-galeri-kepala lp-m">
    <h2>Galeri Desa</h2>
    <p>Potret kegiatan dan lingkungan desa.</p>
  </div>
  @if($items->count() === 1)
    @php $photo = $items->first(); @endphp
    <button type="button" class="lp-foto lp-galeri-tunggal" data-foto="{{ $photo['src'] }}" aria-label="Perbesar: {{ $photo['alt'] }}">
      <span class="lp-geser" data-geser=".08"><img src="{{ $photo['src'] }}" alt="{{ $photo['alt'] }}" loading="lazy"></span>
    </button>
  @else
    <div class="lp-x">
      @if($categories->count() > 1)
        <div class="lp-saring" role="group" aria-label="Filter galeri">
          <button type="button" data-filter="all" aria-pressed="true">Semua</button>
          @foreach($categories as $category)<button type="button" data-filter="{{ $category }}" aria-pressed="false">{{ $category }}</button>@endforeach
        </div>
      @endif
      <ul class="lp-galeri-isi lp-m">
        @foreach($items as $photo)
          <li data-kategori="{{ $photo['cat'] }}">
            <button type="button" data-foto="{{ $photo['src'] }}" aria-label="Perbesar: {{ $photo['alt'] }}"><img src="{{ $photo['src'] }}" alt="{{ $photo['alt'] }}" loading="lazy"></button>
          </li>
        @endforeach
      </ul>
    </div>
  @endif
  <dialog class="lp-lightbox" aria-label="Pratinjau gambar">
    <button type="button" class="lp-lightbox-tutup" aria-label="Tutup"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 5l14 14M19 5L5 19"/></svg></button>
    <img alt="">
  </dialog>
</section>
@endif
