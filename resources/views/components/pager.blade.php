@props(['paginator', 'noun'])
{{-- Server-side numbered pagination, same look as the JS pagerHtml() in layouts/page: ‹ 1 2 3 … 8 › plus "Menampilkan a–b dari n" --}}
@if($paginator->total() > 0 && $paginator->lastPage() > 1)
  @php
    $page = $paginator->currentPage();
    $last = $paginator->lastPage();
    $numbers = $last <= 7
        ? range(1, $last)
        : collect([1, $last, $page - 1, $page, $page + 1])->filter(fn (int $n): bool => $n >= 1 && $n <= $last)->unique()->sort()->values()->all();
  @endphp
  <nav class="mt-6 flex flex-wrap items-center justify-between gap-3 text-sm" aria-label="Halaman">
    <p class="text-muted">Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} {{ $noun }}</p>
    <ul class="flex flex-wrap gap-1.5">
      <li>
        @if($paginator->onFirstPage())
          <span class="page-btn opacity-40" aria-hidden="true"><svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M15 6l-6 6 6 6"/></svg></span>
        @else
          <a class="page-btn" href="{{ $paginator->previousPageUrl() }}" aria-label="Halaman sebelumnya"><svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg></a>
        @endif
      </li>
      @foreach($numbers as $i => $n)
        @if($i > 0 && $n - $numbers[$i - 1] > 1)
          <li class="self-center px-1 text-muted" aria-hidden="true">…</li>
        @endif
        <li><a class="page-btn" href="{{ $paginator->url($n) }}" aria-label="Halaman {{ $n }}" @if($n === $page) aria-current="page" @endif>{{ $n }}</a></li>
      @endforeach
      <li>
        @if($paginator->hasMorePages())
          <a class="page-btn" href="{{ $paginator->nextPageUrl() }}" aria-label="Halaman berikutnya"><svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg></a>
        @else
          <span class="page-btn opacity-40" aria-hidden="true"><svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M9 6l6 6-6 6"/></svg></span>
        @endif
      </li>
    </ul>
  </nav>
@endif
