@extends('layouts.halaman')
@section('title', 'Informasi Pembangunan')
@section('meta-description', 'Proyek pembangunan desa yang sudah selesai, sedang berjalan, dan akan dilaksanakan.')
@section('content')
<x-halaman.kepala title="Informasi Pembangunan" text="Proyek pembangunan desa yang sudah selesai, sedang berjalan, dan akan dilaksanakan." crumb="Anggaran Desa" :crumb-url="route('apbdes')" tabs />

<section class="lp lp-krem lp-bagian" aria-label="Daftar proyek">
  <div class="lp-x">
    {{-- halaman.js mengganti isi setiap [data-isi] saat status dipilih --}}
    <nav class="lp-saring" aria-label="Filter status" data-isi="status">
      @foreach(['' => 'Semua', ...$labels] as $value => $label)
        <a href="{{ route('pembangunan', array_filter(['status' => $value])) }}" data-muat @if($value === (string) $status) aria-current="true"@endif>{{ $label }} ({{ $value === '' ? $total : $counts->get($value, 0) }})</a>
      @endforeach
    </nav>
    <div data-isi="proyek">
      @if($projects->isEmpty())
        <p class="lp-proyek-kosong">Belum ada proyek pada status ini.</p>
      @else
        <ul class="lp-proyek">
          @foreach($projects as $project)
            <li @class(['lp-proyek-polos' => ! $project['photo']])>
              @if($project['photo'])<div class="lp-proyek-foto"><img src="{{ $project['photo'] }}" alt="" loading="lazy"></div>@endif
              <div class="lp-proyek-isi">
                <p class="lp-proyek-atas"><x-halaman.status :status="$labels[$project['status']] ?? $project['status']" /> <span>{{ $project['category'] }}</span></p>
                <h2><a href="#proyek-{{ $project['id'] }}" aria-haspopup="dialog">{{ $project['name'] }}</a></h2>
                <p class="lp-redup">{{ $project['location'] }}</p>
                <dl>
                  <div><dt>Anggaran</dt><dd>{{ \App\Support\Rupiah::full($project['budget']) }}</dd></div>
                  @if($project['start'])<div><dt>Tanggal mulai</dt><dd>{{ $project['start'] }}</dd></div>@endif
                  @if($project['end'])<div><dt>Estimasi selesai</dt><dd>{{ $project['end'] }}</dd></div>@endif
                </dl>
                @if($project['status'] === 'Sedang Berjalan')
                  <div class="lp-proyek-maju">
                    <p class="lp-apit"><span>Progres</span> <span>{{ $project['progress'] }}%</span></p>
                    <x-halaman.batang :budget="100" :realized="$project['progress']" />
                  </div>
                @endif
              </div>
            </li>
          @endforeach
        </ul>
        @foreach($projects as $project)
          <x-halaman.proyek :project="$project" :label="$labels[$project['status']] ?? $project['status']" />
        @endforeach
      @endif
    </div>
    <x-halaman.tanya />
  </div>
</section>

<x-landing.pratinjau />
@endsection
