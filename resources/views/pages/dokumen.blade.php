@extends('layouts.page')
@section('title', 'Dokumen Publik')
@section('content')
<x-page-hero title="Dokumen Publik" text="Tempat warga mencari dan mengunduh dokumen resmi pemerintah desa, seperti peraturan desa, laporan keuangan, dan rencana kerja." />

<section class="section bg-[var(--bg)]">
  <div class="container-x">
    <form id="doc-filter" method="get" action="{{ route('dokumen') }}" role="search" class="grid sm:grid-cols-2 lg:grid-cols-[minmax(0,1.4fr)_1fr_1fr_auto] gap-3">
      <div class="flex gap-2">
        <input id="dq" name="q" type="search" value="{{ $search }}" class="field min-w-0" placeholder="Cari dokumen" aria-label="Cari dokumen">
        <button type="submit" class="btn btn-primary">Cari</button>
      </div>
      <select id="dc" name="category" class="field" aria-label="Kategori dokumen">
        <option value="">Semua kategori</option>
        @foreach($categories as $c)<option value="{{ $c }}" @selected($category === $c)>{{ $c }}</option>@endforeach
      </select>
      <select id="dy" name="year" class="field" aria-label="Tahun">
        <option value="">Semua tahun</option>
        @foreach($years as $y)<option value="{{ $y }}" @selected($year === (string) $y)>{{ $y }}</option>@endforeach
      </select>
      @if($search || $category || $year)<a href="{{ route('dokumen') }}" class="btn btn-ghost">Hapus filter</a>@endif
    </form>

    @if($documents->isNotEmpty())
      <div class="mt-6 grid sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
        @foreach($documents as $dokumen)
          <article class="panel p-5 flex flex-col gap-3">
            <div class="flex items-center gap-3">
              <span class="grid place-items-center size-12 rounded-md bg-primary-soft text-primary-deep"><x-icon name="doc" class="size-6"/></span>
              <div><p class="text-sm text-muted flex flex-wrap gap-x-3"><span>{{ $dokumen->category }}</span> <span>{{ $dokumen->year }}</span></p><h2 class="font-bold leading-snug text-primary-deep">{{ $dokumen->title }}</h2></div>
            </div>
            @if($dokumen->description)<p class="text-sm text-muted line-clamp-3">{{ $dokumen->description }}</p>@endif
            <a href="{{ route('dokumen.download', $dokumen) }}" class="btn btn-primary mt-auto">Unduh Dokumen</a>
          </article>
        @endforeach
      </div>
    @else
      <div class="panel mt-6 px-6 py-16 text-center">
        <span class="mx-auto grid place-items-center size-20 rounded-full bg-primary-soft text-primary-deep"><x-icon name="doc" class="size-10"/></span>
        <h2 id="et" class="mt-6 text-2xl font-bold text-primary-deep">{{ $search || $category || $year ? 'Dokumen Tidak Ditemukan' : 'Belum Ada Dokumen' }}</h2>
        <p id="ep" class="mt-2 mx-auto max-w-md text-muted">{{ $search || $category || $year ? 'Belum ada dokumen yang cocok dengan pencarian atau filter Anda. Coba ubah kata kunci atau pilih "Semua".' : 'Dokumen publik desa belum tersedia saat ini. Silakan kunjungi kembali halaman ini untuk mendapatkan informasi dan dokumen terbaru.' }}</p>
        <a href="{{ route('apbdes') }}" class="btn btn-ghost mt-6">Kembali ke Anggaran Desa</a>
      </div>
    @endif
  </div>
</section>
@endsection

@push('scripts')
<script>
// Search submits on Enter (no reload while typing); category and year apply as soon as they change
qa('#doc-filter select').forEach(select => select.addEventListener('change', () => q('#doc-filter').requestSubmit()));
</script>
@endpush
