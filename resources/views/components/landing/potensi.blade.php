@props(['items' => []])
@php
  $items = collect($items)->values();
  $repeated = $items->countBy('category');
  $open = $items->search(fn (array $item): bool => str_contains(mb_strtolower($item['category']), 'wisata')) ?: 0;
@endphp
<section id="potensi" class="lp lp-potensi">
  <div class="lp-x">
    <div class="lp-kepala">
      <h2 class="lp-m">Potensi Desa</h2>
      <p class="lp-m" style="--i: 1">Wisata, usaha warga, hasil bumi, dan budaya yang menjadi kekuatan desa.</p>
    </div>
    <div class="lp-pilih">
      <div class="lp-layar lp-m" aria-hidden="true">
        @foreach($items as $i => $item)
          @if(filled($item['image']))<img src="{{ $item['image'] }}" alt="" loading="lazy" data-layar="{{ $i }}" @class(['on' => $i === $open])>@endif
        @endforeach
      </div>
      <ul class="lp-daftar lp-m" style="--i: 1">
        @foreach($items as $i => $item)
          @php
            $byTitle = $item['category'] === '—' || $repeated[$item['category']] > 1;
            $detail = $byTitle ? $item['category'] : $item['title'];
          @endphp
          <li @class(['on' => $i === $open])>
            <h3><button type="button" aria-expanded="{{ $i === $open ? 'true' : 'false' }}" aria-controls="lp-potensi-{{ $i }}"><span class="lp-daftar-judul">{{ $byTitle ? $item['title'] : $item['category'] }}</span></button></h3>
            <div class="lp-daftar-isi" id="lp-potensi-{{ $i }}">
              <div>
                @if(filled($item['image']))<img src="{{ $item['image'] }}" alt="" loading="lazy">@endif
                @if($detail !== '—')<p class="lp-daftar-nama">{{ $detail }}</p>@endif
                @if($item['text'] !== '—')<p>{{ $item['text'] }}</p>@endif
              </div>
            </div>
          </li>
        @endforeach
      </ul>
    </div>
  </div>
</section>
