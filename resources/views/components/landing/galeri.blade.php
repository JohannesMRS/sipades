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
      <span class="lp-geser" data-geser=".08"><x-landing.foto :src="$photo['src']" alt="{{ $photo['alt'] }}" sizes="(max-width: 53.75em) 150vw, 100vw" /></span>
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
            <button type="button" data-foto="{{ $photo['src'] }}" aria-label="Perbesar: {{ $photo['alt'] }}"><x-landing.foto :src="$photo['src']" alt="{{ $photo['alt'] }}" sizes="{{ $loop->first ? '100vw' : '(max-width: 53.75em) 60vw, 45vw' }}" /></button>
          </li>
        @endforeach
      </ul>
    </div>
  @endif
  <x-landing.pratinjau />
</section>
@endif
