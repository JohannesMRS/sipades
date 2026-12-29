@extends('layouts.halaman')
@section('title', 'APBDes')
@section('meta-description', 'Anggaran Pendapatan dan Belanja Desa: dari mana dana desa berasal dan untuk apa dana tersebut digunakan.')
@section('content')
@php
  use App\Support\Rupiah;

  $meanings = [
    'Pendapatan Asli Desa (PADes)' => 'Pendapatan dari desa sendiri, misalnya hasil usaha dan sewa aset desa.',
    'Pendapatan Transfer' => 'Dana dari pemerintah, seperti Dana Desa dan Alokasi Dana Desa.',
  ];
  $gap = $expense['budget'] - $income['budget'];
  $largestIncome = $incomeGroups->flatten(1)->max('budget');
  $largestField = $fields->max('budget');
@endphp
<x-halaman.kepala title="APBDes" text="Anggaran Pendapatan dan Belanja Desa: dari mana dana desa berasal dan untuk apa dana tersebut digunakan." crumb="Anggaran Desa" :crumb-url="route('apbdes')" tabs />

@if($year === null)
  <section class="lp lp-bagian">
    <div class="lp-x">
      <h2>Data anggaran belum tersedia.</h2>
      <x-halaman.tanya />
    </div>
  </section>
@else
  {{-- halaman.js mengganti isi setiap [data-isi] saat tahun diganti --}}
  <section class="lp lp-bagian" aria-label="Ringkasan APBDes">
    <div class="lp-x">
      <div class="lp-atas">
        <x-halaman.kunci />
        <x-halaman.tahun :years="$years" :year="$year" />
      </div>
      <p class="lp-baca" role="status" data-kabar></p>
      <div data-isi="ringkasan">
        <p class="lp-baca" data-hasil>Data anggaran tahun {{ $year }}</p>
        <dl class="lp-besar">
          @foreach([
            ['Pendapatan', 'Uang yang diterima desa dalam satu tahun.', $income],
            ['Belanja', 'Uang yang dipakai desa untuk kegiatan dan pembangunan.', $expense],
          ] as [$term, $meaning, $total])
            <div>
              <dt>{{ $term }}</dt>
              <dd class="lp-arti">{{ $meaning }}</dd>
              <dd class="lp-nominal">{{ Rupiah::full($total['budget']) }}</dd>
              <dd>
                <x-halaman.batang :budget="$total['budget']" :realized="$total['realized']" />
                <span class="lp-apit"><span>Realisasi {{ Rupiah::compact($total['realized']) }}</span> <span>{{ Rupiah::percent($total['realized'], $total['budget']) }}</span></span>
              </dd>
            </div>
          @endforeach
        </dl>
        <dl class="lp-biaya">
          <div>
            <dt>Pembiayaan (Netto)</dt>
            <dd class="lp-arti">Dana di luar pendapatan dan belanja, misalnya sisa dana tahun lalu atau penyertaan modal ke BUMDes; netto berarti penerimaan dikurangi pengeluarannya.</dd>
          </div>
          <div class="lp-biaya-angka">
            <dd class="lp-biaya-nominal">{{ Rupiah::compact($financing['net']) }}</dd>
            <dd>Penerimaan {{ Rupiah::compact($financing['in']) }} − pengeluaran {{ Rupiah::compact($financing['out']) }}</dd>
            <dd>Realisasi {{ Rupiah::compact($financing['net_realized']) }}</dd>
          </div>
        </dl>
        <div class="lp-catat">
          @if($gap > 0)<p>Belanja lebih besar {{ Rupiah::compact($gap) }}; selisihnya ditutup dari pembiayaan.</p>@endif
          @if($updated)<p class="lp-redup">Data diperbarui {{ $updated }} oleh Pemerintah Desa.</p>@endif
        </div>
      </div>
    </div>
  </section>

  <section class="lp lp-krem lp-bagian">
    <div class="lp-x">
      <div class="lp-kepala lp-m">
        <div>
          <h2>Rincian Pendapatan Desa</h2>
          <p>Dari mana dana desa <span data-isi="tahun">{{ $year }}</span> berasal</p>
        </div>
        <x-halaman.kunci />
      </div>
      <div data-isi="pendapatan">
        <table class="lp-tabel">
          <thead><tr><th scope="col">Uraian</th><th scope="col">Anggaran</th><th scope="col">Realisasi</th><th scope="col">%</th></tr></thead>
          @foreach($incomeGroups as $group => $rows)
            <tbody>
              <tr class="lp-kelompok">
                <th colspan="4" scope="rowgroup">
                  <span class="lp-kelompok-nama">{{ $group }}</span>
                  @isset($meanings[$group])<small>{{ $meanings[$group] }}</small>@endisset
                </th>
              </tr>
              @foreach($rows as $row)
                <tr>
                  <th scope="row">
                    {{ $row['name'] }}
                    <x-halaman.batang :budget="$row['budget']" :realized="$row['realized']" :max="$largestIncome" />
                    <small>{{ $income['budget'] ? round($row['budget'] / $income['budget'] * 100) : 0 }}% dari pendapatan</small>
                  </th>
                  <x-halaman.sel :budget="$row['budget']" :realized="$row['realized']" />
                </tr>
              @endforeach
            </tbody>
          @endforeach
          <tfoot><tr><th scope="row">Jumlah</th><x-halaman.sel :budget="$income['budget']" :realized="$income['realized']" /></tr></tfoot>
        </table>
      </div>
    </div>
  </section>

  <section class="lp lp-bagian lp-gelap">
    <div class="lp-x">
      <div class="lp-kepala lp-m">
        <h2>Rincian Belanja Desa</h2>
        <x-halaman.kunci />
      </div>
      <div data-isi="belanja">
        <table class="lp-tabel">
          <thead><tr><th scope="col">Bidang</th><th scope="col">Anggaran</th><th scope="col">Realisasi</th><th scope="col">%</th></tr></thead>
          <tbody>
            @foreach($fields as $field)
              <tr>
                <th scope="row">
                  <a href="{{ route('realisasi', ['tahun' => $year, 'bidang' => $field['code']]) }}#kegiatan">{{ $field['name'] }}</a>
                  <x-halaman.batang :budget="$field['budget']" :realized="$field['realized']" :max="$largestField" />
                </th>
                <x-halaman.sel :budget="$field['budget']" :realized="$field['realized']" />
              </tr>
            @endforeach
          </tbody>
          <tfoot><tr><th scope="row">Jumlah Belanja</th><x-halaman.sel :budget="$expense['budget']" :realized="$expense['realized']" /></tr></tfoot>
        </table>
      </div>
      <x-halaman.tanya />
    </div>
  </section>
@endif
@endsection
