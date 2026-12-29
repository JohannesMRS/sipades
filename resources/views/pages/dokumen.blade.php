@extends('layouts.halaman')
@section('title', 'Dokumen Publik')
@section('meta-description', 'Tempat warga mencari dan mengunduh dokumen resmi pemerintah desa, seperti peraturan desa, laporan keuangan, dan rencana kerja.')
@section('content')
<x-halaman.kepala title="Dokumen Publik" text="Tempat warga mencari dan mengunduh dokumen resmi pemerintah desa, seperti peraturan desa, laporan keuangan, dan rencana kerja." crumb="Anggaran Desa" :crumb-url="route('apbdes')" tabs />

@if($years->isEmpty())
  <section class="lp lp-krem lp-bagian">
    <div class="lp-x lp-belum">
      <div class="lp-m">
        <h2>Belum Ada Dokumen</h2>
        <p>Dokumen publik desa belum tersedia saat ini. Silakan kunjungi kembali halaman ini untuk mendapatkan informasi dan dokumen terbaru.</p>
        <a class="lp-btn" href="{{ route('apbdes') }}">Kembali ke Anggaran Desa</a>
      </div>
      <x-landing.tautan :links="[
        ['url' => route('apbdes'), 'title' => 'APBDes', 'text' => 'Dari mana dana desa berasal dan untuk apa dana tersebut digunakan.'],
        ['url' => route('realisasi'), 'title' => 'Realisasi Anggaran', 'text' => 'Berapa yang direncanakan, berapa yang sudah terpakai, dan berapa yang tersisa.'],
        ['url' => route('pembangunan'), 'title' => 'Informasi Pembangunan', 'text' => 'Proyek pembangunan desa yang sudah selesai, sedang berjalan, dan akan dilaksanakan.'],
      ]" />
    </div>
  </section>
@else
  {{-- halaman.js mengganti isi setiap [data-isi] saat pencarian atau filter berubah --}}
  <section class="lp lp-krem lp-bagian" aria-label="Daftar dokumen">
    <div class="lp-x">
      <form method="get" action="{{ route('dokumen') }}" role="search" class="lp-saringan" data-saring>
        <label class="lp-isian">Cari dokumen
          <input name="q" type="search" value="{{ $search }}" autocomplete="off">
        </label>
        <label class="lp-isian">Kategori dokumen
          <select name="category" autocomplete="off">
            <option value="">Semua kategori</option>
            @foreach($categories as $option)<option value="{{ $option }}" @selected($option === $category)>{{ $option }}</option>@endforeach
          </select>
        </label>
        <label class="lp-isian">Tahun
          <select name="year" autocomplete="off">
            <option value="">Semua tahun</option>
            @foreach($years as $option)<option value="{{ $option }}" @selected((string) $option === $year)>{{ $option }}</option>@endforeach
          </select>
        </label>
        <button class="lp-btn lp-btn-utama">Cari</button>
        <span data-isi="hapus">@if($search !== '' || $category !== '' || $year !== '')<a class="lp-btn" href="{{ route('dokumen') }}" data-muat="q">Hapus filter</a>@endif</span>
      </form>
      <div data-isi="dokumen">
        @if($documents->isEmpty())
          <div class="lp-kosong">
            <h2 data-hasil>Dokumen Tidak Ditemukan</h2>
            <p>Belum ada dokumen yang cocok dengan pencarian atau filter Anda. Coba ubah kata kunci atau pilih "Semua".</p>
            <a class="lp-btn" href="{{ route('apbdes') }}">Kembali ke Anggaran Desa</a>
          </div>
        @else
          <p class="lp-baca" data-hasil>{{ $documents->count() }} dokumen</p>
          <ul class="lp-dok">
            @foreach($documents as $document)
              <li>
                <span class="lp-dok-tahun">{{ $document->year }}</span>
                <div>
                  <h2 id="dokumen-{{ $document->id }}">{{ $document->title }}</h2>
                  <p class="lp-redup">{{ $document->category }}</p>
                  @if(filled($document->description))<p class="lp-dok-ket">{{ $document->description }}</p>@endif
                </div>
                <a class="lp-btn" href="{{ route('dokumen.download', $document) }}" aria-describedby="dokumen-{{ $document->id }}">Unduh Dokumen</a>
              </li>
            @endforeach
          </ul>
        @endif
      </div>
      <p class="lp-baca" role="status" data-kabar></p>
    </div>
  </section>
@endif
@endsection
