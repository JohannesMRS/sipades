@extends('layouts.halaman')
@section('title', $item->title)
@section('meta-description', $item->excerpt)
@section('content')
<x-halaman.kepala :title="$item->title" :text="($item->category?->name ?? 'Berita').', '.$item->published_at->translatedFormat('j F Y')" crumb="Informasi & Berita" :crumb-url="route('berita')" article />

<section class="lp lp-krem lp-bagian">
  <div class="lp-x">
    <article class="lp-artikel">
      @if($item->imageUrl())<div class="lp-artikel-foto"><img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}"></div>@endif
      <div class="lp-prosa">
        @if(filled($item->content))
          {!! \App\Support\NewsHtml::sanitize($item->content) !!}
        @else
          <p>{{ $item->excerpt }}</p>
          <p class="lp-redup">[Isi lengkap berita akan ditampilkan di sini.]</p>
        @endif
      </div>
      <p class="lp-penutup"><a class="lp-btn" href="{{ route('berita') }}">Semua Berita</a></p>
    </article>
    @if($others->isNotEmpty())
      <div class="lp-lainnya">
        <h2>Berita Lainnya</h2>
        <x-halaman.kabar :news="$others" heading="h3" />
      </div>
    @endif
  </div>
</section>
@endsection
