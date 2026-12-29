@props(['vision' => null, 'missions' => []])
@php
  $groups = collect([
      'Visi' => collect(preg_split('/\R+/', (string) $vision))->map(fn (string $line): string => trim($line))->filter()->values(),
      'Misi' => collect($missions),
  ])->filter->isNotEmpty();
@endphp
@if($groups->isNotEmpty())
<section class="lp lp-krem lp-visi" aria-label="{{ $groups->keys()->join(' dan ') }}" data-lebar>
  <div class="lp-x">
    @foreach($groups as $title => $lines)
      <h2 class="lp-m">{{ $title }}</h2>
      <ul>
        @foreach($lines as $line)<li class="lp-m" style="--i: {{ $loop->index }}">{{ $line }}</li>@endforeach
      </ul>
    @endforeach
  </div>
</section>
@endif
