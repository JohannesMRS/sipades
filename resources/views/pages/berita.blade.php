@extends('layouts.page')
@section('title', 'Informasi & Berita')
@section('content')
@php
  $items = collect($items->items())->map(function ($berita) {
      return [
          'category' => $berita->category?->name ?? 'Berita',
          'category_slug' => $berita->category?->slug ?? '',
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
    <input id="bq" type="search" class="field sm:max-w-md" placeholder="Cari berita" aria-label="Cari berita">
    <div class="mt-4 flex gap-2 overflow-x-auto pb-1" id="bc" role="group" aria-label="Filter kategori">
      <button data-c="" aria-pressed="{{ $category === '' ? 'true' : 'false' }}" class="btn btn-ghost shrink-0 aria-pressed:!bg-[var(--primary)] aria-pressed:!text-white">Semua</button>
      @foreach($cats as $c)<button data-c="{{ $c->slug }}" aria-pressed="{{ $category === $c->slug ? 'true' : 'false' }}" class="btn btn-ghost shrink-0 aria-pressed:!bg-[var(--primary)] aria-pressed:!text-white">{{ $c->name }}</button>@endforeach
    </div>

    <div class="mt-6 grid sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
      @foreach($items as $n)
        <article class="news-item panel overflow-hidden" data-cat="{{ $n['category_slug'] }}" data-t="{{ Str::lower($n['title'].' '.$n['excerpt']) }}">
          <a href="{{ $n['href'] }}" class="group flex flex-col h-full">
            <div class="aspect-[16/10] overflow-hidden bg-tint"><img class="img-cover" loading="lazy" src="{{ $n['image'] }}" alt=""></div>
            <div class="p-5 flex flex-col gap-1.5 flex-1">
              <p class="text-xs font-semibold flex flex-wrap gap-x-3 {{ $n['category'] === 'Pengumuman' ? 'text-[var(--warn-text)]' : 'text-primary' }}"><span>{{ $n['category'] }}</span> <time class="text-muted font-normal">{{ $n['date'] }}</time></p>
              <h2 class="font-bold text-lg leading-snug group-hover:underline">{{ $n['title'] }}</h2>
              <p class="text-sm text-muted line-clamp-3">{{ $n['excerpt'] }}</p>
              <span class="link mt-auto pt-2">Baca Selengkapnya</span>
            </div>
          </a>
        </article>
      @endforeach
    </div>
    <p id="empty" class="hidden text-center text-muted py-12">Tidak ada berita yang cocok dengan pencarian atau filter Anda.</p>
    <div id="pager" class="mt-6 flex flex-wrap items-center justify-between gap-3 text-sm"></div>
  </div>
</section>
@endsection

@push('scripts')
<script>
const PER = 6, st = { p: 1, c: @js($category), s: '' };
function render() {
  const all = qa('.news-item');
  const m = all.filter(el => (!st.c || el.dataset.cat === st.c) && (!st.s || el.dataset.t.includes(st.s)));
  const pages = Math.max(1, Math.ceil(m.length / PER));
  st.p = Math.min(st.p, pages);
  const a = (st.p - 1) * PER;
  all.forEach(el => el.classList.add('hidden'));
  m.slice(a, a + PER).forEach(el => el.classList.remove('hidden'));
  q('#empty').classList.toggle('hidden', m.length > 0);
  q('#pager').innerHTML = pages > 1 ? pagerHtml({ page: st.p, pages, start: a, shown: Math.min(PER, m.length - a), total: m.length, noun: 'berita' }) : '';
}
q('#bq').addEventListener('input', e => { st.s = e.target.value.trim().toLowerCase(); st.p = 1; render(); });
q('#bc').addEventListener('click', e => {
  const b = e.target.closest('[data-c]'); if (!b) return;
  qa('#bc button').forEach(x => x.setAttribute('aria-pressed', x === b));
  st.c = b.dataset.c; st.p = 1; render();
});
q('#pager').addEventListener('click', e => {
  const b = e.target.closest('[data-go]'); if (!b || b.disabled) return;
  st.p = +b.dataset.go; render(); window.scrollTo({ top: 0, behavior: 'smooth' });
});
render();
</script>
@endpush
