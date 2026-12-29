@extends('layouts.halaman')
@section('title', 'Realisasi Anggaran')
@section('meta-description', 'Pantau penggunaan anggaran desa: berapa yang direncanakan, berapa yang sudah terpakai, dan berapa yang tersisa.')
@section('content')
@php
  use App\Support\Rupiah;

  $largestField = $fields->max('budget');
  $activeFilter = array_filter($filter);
@endphp
<x-halaman.kepala title="Realisasi Anggaran" text="Pantau penggunaan anggaran desa: berapa yang direncanakan, berapa yang sudah terpakai, dan berapa yang tersisa." crumb="Anggaran Desa" :crumb-url="route('apbdes')" tabs />

@if($year === null)
  <section class="lp lp-bagian">
    <div class="lp-x">
      <h2>Data anggaran belum tersedia.</h2>
      <x-halaman.tanya />
    </div>
  </section>
@else
  {{-- halaman.js mengganti isi setiap [data-isi] yang berubah saat tahun, filter, atau nomor halaman dipilih --}}
  <section class="lp lp-bagian" aria-label="Ringkasan realisasi anggaran">
    <div class="lp-x">
      <div class="lp-atas lp-atas-kanan"><x-halaman.tahun :years="$years" :year="$year" /></div>
      <div data-isi="ringkasan">
        <div class="lp-hasil">
          <div>
            <h2>Persentase Realisasi {{ $year }}</h2>
            <p class="lp-persen">{{ Rupiah::percent($total['realized'], $total['budget']) }}</p>
          </div>
          <dl>
            @foreach([
              ['Total Anggaran', 'Target atau batas dana yang direncanakan.', $total['budget']],
              ['Total Realisasi', 'Dana yang sudah dibayarkan.', $total['realized']],
              ['Sisa Anggaran', 'Anggaran dikurangi realisasi.', $total['budget'] - $total['realized']],
            ] as [$term, $meaning, $amount])
              <div>
                <dt>{{ $term }}<span>{{ $meaning }}</span></dt>
                <dd>{{ Rupiah::full($amount) }}</dd>
              </div>
            @endforeach
          </dl>
        </div>
        <x-halaman.batang class="lp-garis" :budget="$total['budget']" :realized="$total['realized']" />
        @if($updated)<p class="lp-catat lp-redup">Data diperbarui {{ $updated }} oleh Pemerintah Desa.</p>@endif
      </div>
    </div>
  </section>

  <section class="lp lp-krem lp-bagian">
    <div class="lp-x">
      <div class="lp-kepala lp-m">
        <div>
          <h2>Anggaran dan Realisasi per Bidang</h2>
          <p>Pilih bidang untuk melihat kegiatannya.</p>
        </div>
        <x-halaman.kunci />
      </div>
      <ul class="lp-bidang" data-isi="bidang">
        @foreach($fields as $field)
          <li>
            <a href="{{ route('realisasi', ['tahun' => $year, 'bidang' => $field['code']]) }}#kegiatan" data-muat>
              <span class="lp-bidang-nama">{{ $field['name'] }}</span>
              <span>
                <x-halaman.batang :budget="$field['budget']" :realized="$field['realized']" :max="$largestField" />
                <span class="lp-apit"><span>{{ Rupiah::full($field['realized']) }} dari {{ Rupiah::full($field['budget']) }}</span> <span>{{ Rupiah::percent($field['realized'], $field['budget']) }}</span></span>
              </span>
            </a>
          </li>
        @endforeach
      </ul>
    </div>
  </section>

  <section class="lp lp-bagian lp-gelap">
    <div class="lp-x" id="kegiatan">
      <div class="lp-kepala lp-m">
        <h2 tabindex="-1">Rincian Realisasi per Kegiatan</h2>
        <div class="lp-unduh">
          <span data-isi="unduh">
            <a class="lp-btn" href="{{ route('realisasi', ['tahun' => $year, ...$activeFilter, 'unduh' => 'excel']) }}">Unduh Excel</a>
            @if($reportPdf)<a class="lp-btn" href="{{ $reportPdf }}" target="_blank" rel="noopener">Unduh Laporan Resmi (PDF)</a>@endif
          </span>
          <button type="button" class="lp-btn" data-cetak>Cetak / Simpan PDF</button>
        </div>
      </div>
      <form method="get" action="{{ route('realisasi') }}#kegiatan" class="lp-saringan" data-saring>
        <input type="hidden" name="tahun" value="{{ $year }}">
        <label class="lp-isian">Cari nama kegiatan
          <input name="q" type="search" value="{{ $filter['q'] }}" autocomplete="off">
        </label>
        <label class="lp-isian">Bidang
          <select name="bidang" autocomplete="off">
            <option value="">Semua bidang</option>
            @foreach($fields as $field)<option value="{{ $field['code'] }}" @selected($field['code'] === $filter['bidang'])>{{ $field['name'] }}</option>@endforeach
          </select>
        </label>
        <label class="lp-isian">Status
          <select name="status" autocomplete="off">
            <option value="">Semua status</option>
            @foreach($statuses as $status)<option @selected($status === $filter['status'])>{{ $status }}</option>@endforeach
          </select>
        </label>
        <noscript><button class="lp-btn">Tampilkan</button></noscript>
        <span data-isi="hapus">@if($activeFilter)<a class="lp-btn" href="{{ route('realisasi', ['tahun' => $year]) }}#kegiatan" data-muat="q">Hapus filter</a>@endif</span>
      </form>
      <div data-isi="kegiatan">
        @if($activities->isEmpty())
          <p class="lp-kosong" data-hasil>Tidak ada kegiatan yang cocok dengan filter.</p>
        @else
          <table class="lp-tabel lp-kegiatan">
            <thead><tr><th scope="col">Nama Kegiatan</th><th scope="col">Anggaran</th><th scope="col">Realisasi</th><th scope="col">Sisa</th><th scope="col">%</th><th scope="col">Status</th></tr></thead>
            <tbody>
              @foreach($activities as $activity)
                <tr>
                  <th scope="row">{{ $activity['name'] }}<small>{{ $activity['field'] }}</small></th>
                  <td data-l="Anggaran">{{ Rupiah::full($activity['budget']) }}</td>
                  <td data-l="Realisasi">{{ Rupiah::full($activity['realized']) }}</td>
                  <td data-l="Sisa">{{ Rupiah::full($activity['budget'] - $activity['realized']) }}</td>
                  <td data-l="%">{{ Rupiah::percent($activity['realized'], $activity['budget']) }}<x-halaman.batang :budget="$activity['budget']" :realized="$activity['realized']" /></td>
                  <td data-l="Status"><x-halaman.status :status="$activity['status']" /></td>
                </tr>
              @endforeach
            </tbody>
          </table>
        @endif
        <x-halaman.nomor :paginator="$activities" noun="kegiatan" />
      </div>
      <p class="lp-baca" role="status" data-kabar></p>
      <x-halaman.tanya />
    </div>
  </section>

  {{-- Hanya tampil di kertas: semua kegiatan yang cocok dengan filter --}}
  <div class="lp-cetak" data-isi="cetak">
    <h1>Laporan Realisasi Anggaran Desa {{ $year }}</h1>
    <table>
      <thead><tr>@foreach(['No', 'Kegiatan', 'Bidang', 'Anggaran', 'Realisasi', 'Sisa', '%', 'Status'] as $heading)<th>{{ $heading }}</th>@endforeach</tr></thead>
      <tbody>
        @foreach($matches as $activity)
          <tr>@foreach([$loop->iteration, $activity['name'], $activity['field'], Rupiah::full($activity['budget']), Rupiah::full($activity['realized']), Rupiah::full($activity['budget'] - $activity['realized']), Rupiah::percent($activity['realized'], $activity['budget']), $activity['status']] as $cell)<td>{{ $cell }}</td>@endforeach</tr>
        @endforeach
      </tbody>
    </table>
  </div>
@endif
@endsection
