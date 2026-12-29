@extends('layouts.halaman')
@section('title', 'Informasi & Berita')
@section('meta-description', 'Kabar terbaru, pengumuman penting, dan informasi publik dari desa.')
@section('content')
<x-halaman.kepala title="Informasi & Berita" text="Kabar terbaru, pengumuman penting, dan informasi publik dari desa." crumb="Informasi" :crumb-url="url('/').'#informasi'" plain />

{{-- halaman.js mengganti isi setiap [data-isi] saat kategori, pencarian, atau nomor halaman berubah --}}
<section class="lp lp-krem lp-bagian" aria-labelledby="daftar-judul">
  <div class="lp-x" id="daftar">
    <h2 class="lp-baca" id="daftar-judul" tabindex="-1">Daftar berita</h2>
    <div class="lp-atas">
      <nav class="lp-saring" aria-label="Filter kategori" data-isi="kategori">
        <a href="{{ route('berita', array_filter(['q' => $search])) }}" data-muat @if($category === '') aria-current="page" @endif>Semua</a>
        @foreach($categories as $option)
          <a href="{{ route('berita', array_filter(['q' => $search, 'kategori' => $option->slug])) }}" data-muat @if($category === $option->slug) aria-current="page" @endif>{{ $option->name }}</a>
        @endforeach
      </nav>
      <form method="get" action="{{ route('berita') }}" role="search" class="lp-cari" data-saring>
        <input type="hidden" name="kategori" value="{{ $category }}">
        <label class="lp-isian">Cari berita
          <input name="q" type="search" value="{{ $search }}" autocomplete="off">
        </label>
        <button class="lp-btn lp-btn-utama">Cari</button>
        <span data-isi="hapus">@if($search !== '' || $category !== '')<a class="lp-btn" href="{{ route('berita') }}" data-muat="q">Hapus filter</a>@endif</span>
      </form>
    </div>
    <div data-isi="berita">
      @if($items->isEmpty())
        <p data-hasil>Tidak ada berita yang cocok dengan pencarian atau filter Anda.</p>
      @else
        <x-halaman.kabar :news="$items" featured />
      @endif
      <x-halaman.nomor :paginator="$items" noun="berita" />
    </div>
    <p class="lp-baca" role="status" data-kabar></p>
  </div>
</section>
@endsection
