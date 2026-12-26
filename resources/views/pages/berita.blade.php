@extends('layouts.page')
@section('title', 'Informasi & Berita')
@section('content')
@php
  $news = collect($items->items())->map(function ($berita) {
      return [
          'category' => $berita->category?->name ?? 'Berita',
          'date' => $berita->published_at?->translatedFormat('j F Y') ?? '—',
          'title' => $berita->title,
          'excerpt' => $berita->excerpt,
          'image' => $berita->image
              ? (str_starts_with($berita->image, 'http://') || str_starts_with($berita->image, 'https://')
                  ? $berita->image
                  : '/storage/'.ltrim($berita->image, '/'))
              : '',
          'href' => route('berita.show', $berita->slug),
      ];
  });
  $cats = \App\Models\BeritaCategory::query()->orderBy('name')->get();
@endphp
<x-page-hero title="Informasi & Berita" text="Kabar terbaru, pengumuman penting, dan informasi publik dari desa." :tabs="false" crumb="Informasi" :crumb-url="url('/') . '#informasi'" />

<section class="section bg-[var(--bg)]">
  <div class="container-x">
    <form method="get" action="{{ route('berita') }}" role="search" class="flex flex-wrap gap-2">
      @if($category !== '')<input type="hidden" name="kategori" value="{{ $category }}">@endif
      <input id="bq" name="q" type="search" value="{{ $search }}" class="field flex-1 min-w-0 sm:max-w-md" placeholder="Cari berita" aria-label="Cari berita">
      <button type="submit" class="btn btn-primary">Cari</button>
      @if($search !== '' || $category !== '')<a href="{{ route('berita') }}" class="btn btn-ghost">Hapus filter</a>@endif
    </form>
    <nav class="mt-4 flex flex-wrap gap-2" aria-label="Filter kategori">
      <a href="{{ route('berita', array_filter(['q' => $search])) }}" @if($category === '') aria-current="page" @endif class="btn btn-ghost shrink-0 aria-[current=page]:!bg-[var(--primary)] aria-[current=page]:!text-white">Semua</a>
      @foreach($cats as $c)<a href="{{ route('berita', array_filter(['q' => $search, 'kategori' => $c->slug])) }}" @if($category === $c->slug) aria-current="page" @endif class="btn btn-ghost shrink-0 aria-[current=page]:!bg-[var(--primary)] aria-[current=page]:!text-white">{{ $c->name }}</a>@endforeach
    </nav>

    <div class="mt-6 grid sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
      @foreach($news as $n)
        <article class="panel overflow-hidden">
          <a href="{{ $n['href'] }}" class="group flex flex-col h-full">
            <div class="aspect-[16/10] overflow-hidden bg-tint"><img class="img-cover" loading="lazy" src="{{ $n['image'] }}" alt=""></div>
            <div class="p-5 flex flex-col gap-1.5 flex-1">
              <p class="text-sm font-semibold flex flex-wrap gap-x-3 {{ $n['category'] === 'Pengumuman' ? 'text-[var(--warn-text)]' : 'text-primary' }}"><span>{{ $n['category'] }}</span> <time class="text-muted font-normal">{{ $n['date'] }}</time></p>
              <h2 class="font-bold text-lg leading-snug group-hover:underline">{{ $n['title'] }}</h2>
              <p class="text-sm text-muted line-clamp-3">{{ $n['excerpt'] }}</p>
              <span class="link mt-auto pt-2">Baca Selengkapnya</span>
            </div>
          </a>
        </article>
      @endforeach
    </div>
    @if($news->isEmpty())
      <p class="text-center text-muted py-12">Tidak ada berita yang cocok dengan pencarian atau filter Anda.</p>
    @endif
    <x-pager :paginator="$items" noun="berita" />
  </div>
</section>
@endsection
