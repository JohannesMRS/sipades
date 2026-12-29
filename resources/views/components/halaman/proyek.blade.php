@props(['project', 'label'])
{{-- Detail satu proyek. halaman.js membukanya sebagai dialog; tanpa JavaScript isinya tampil di bawah daftar --}}
@php
  $facts = array_filter([
    'Lokasi' => $project['location'],
    'Total dana' => \App\Support\Rupiah::full($project['budget']),
    'Sumber dana' => $project['source'],
    'Pelaksana' => $project['executor'],
    'Tanggal mulai' => $project['start'],
    'Estimasi selesai' => $project['end'],
    'Status' => $label,
    'Bidang' => $project['category'],
  ], filled(...));
@endphp
<dialog id="proyek-{{ $project['id'] }}" class="lp lp-krem lp-dialog" aria-labelledby="proyek-{{ $project['id'] }}-judul">
  <button type="button" class="lp-dialog-tutup" data-tutup aria-label="Tutup"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 5l14 14M19 5L5 19"/></svg></button>
  @if($project['photo'])<div class="lp-dialog-foto"><img src="{{ $project['photo'] }}" alt="" loading="lazy"></div>@endif
  <div class="lp-dialog-isi">
    <x-halaman.status :status="$label" />
    <h2 id="proyek-{{ $project['id'] }}-judul">{{ $project['name'] }}</h2>
    @if(filled($project['description']))<p>{{ $project['description'] }}</p>@endif
    <dl>
      @foreach($facts as $term => $fact)<div><dt>{{ $term }}</dt><dd>{{ $fact }}</dd></div>@endforeach
    </dl>
    <p class="lp-apit"><span>Persentase progres</span> <span>{{ $project['progress'] }}%</span></p>
    <x-halaman.batang :budget="100" :realized="$project['progress']" />
    <h3>Dokumentasi Progres</h3>
    @if($project['documentation']->isEmpty())
      <p>Dokumentasi belum tersedia karena proyek belum dimulai.</p>
    @else
      <div class="lp-tahap">
        @foreach($project['documentation'] as $item)
          <figure>
            <h4>{{ $item['stage'] }}</h4>
            <button type="button" data-foto="{{ $item['photo'] }}" aria-label="Perbesar: {{ $item['caption'] }}"><img src="{{ $item['photo'] }}" alt="{{ $item['caption'] }}" loading="lazy"></button>
            <figcaption>@if($item['date'])<span class="lp-redup">{{ $item['date'] }}</span><br>@endif{{ $item['caption'] }}</figcaption>
          </figure>
        @endforeach
      </div>
    @endif
  </div>
</dialog>
