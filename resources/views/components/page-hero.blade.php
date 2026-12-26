@props(['title', 'text', 'tabs' => true, 'crumb' => 'Anggaran Desa', 'crumbUrl' => null])
@php
  $crumbUrl = $crumbUrl ?? route('apbdes');
  $tabList = [['apbdes', 'APBDes'], ['realisasi-anggaran', 'Realisasi Anggaran'], ['informasi-pembangunan', 'Informasi Pembangunan'], ['dokumen-publik', 'Dokumen Publik']];
@endphp
<section class="bg-photo text-white pt-10 pb-10 md:pb-12">
  <div class="container-x">
    <nav class="text-sm text-white/75" aria-label="Breadcrumb">
      <a href="{{ $crumbUrl }}" class="inline-block py-3 -my-3 hover:text-white">{{ $crumb }}</a> <span aria-hidden="true">/</span> <span class="text-white">{{ \Illuminate\Support\Str::limit($title, 40) }}</span>
    </nav>
    <h1 class="mt-3 text-3xl sm:text-4xl md:text-5xl font-extrabold">{{ $title }}</h1>
    <p class="mt-3 max-w-2xl text-white/85">{{ $text }}</p>
    @if($tabs)
      <nav class="mt-7 grid grid-cols-2 gap-x-6 sm:flex sm:gap-6 sm:border-b sm:border-white/20" aria-label="Halaman layanan">
        @foreach($tabList as [$path, $label])
          <a href="{{ url('/' . $path) }}" class="tab shrink-0" @if(request()->is($path)) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
      </nav>
    @endif
  </div>
</section>
