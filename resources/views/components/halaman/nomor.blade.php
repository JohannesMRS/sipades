@props(['paginator', 'noun'])
{{-- Nomor halaman: ‹ 1 2 3 … 8 › dan "Menampilkan a–b dari n" --}}
@if($paginator->total() > 0)
  @php
    $page = $paginator->currentPage();
    $last = $paginator->lastPage();
    $numbers = $last <= 7
        ? range(1, $last)
        : collect([1, $last, $page - 1, $page, $page + 1])->filter(fn (int $n): bool => $n >= 1 && $n <= $last)->unique()->sort()->values()->all();
    $arrows = ['sebelumnya' => ['M15 6l-6 6 6 6', $paginator->previousPageUrl()], 'berikutnya' => ['M9 6l6 6-6 6', $paginator->nextPageUrl()]];
  @endphp
  <nav class="lp-halaman" aria-label="Halaman">
    <p data-hasil>Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} {{ $noun }}</p>
    @if($last > 1)
      <ul>
        @foreach($arrows as $direction => [$path, $url])
          @if($direction === 'berikutnya')
            @foreach($numbers as $index => $number)
              @if($index > 0 && $number - $numbers[$index - 1] > 1)<li aria-hidden="true">…</li>@endif
              <li><a href="{{ $paginator->url($number) }}" aria-label="Halaman {{ $number }}"@if($number === $page) aria-current="page"@endif>{{ $number }}</a></li>
            @endforeach
          @endif
          <li>
            <a @if($url) href="{{ $url }}" @else aria-disabled="true" @endif aria-label="Halaman {{ $direction }}"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="{{ $path }}"/></svg></a>
          </li>
        @endforeach
      </ul>
    @endif
  </nav>
@endif
