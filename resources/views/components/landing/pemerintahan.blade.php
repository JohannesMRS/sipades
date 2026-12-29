@props(['officials' => []])
@php
  $officials = collect($officials)->values();
  $role = fn (array $official): string => mb_strtolower(trim($official['role']));
  $head = $officials->search(fn (array $official): bool => $role($official) === 'kepala desa');
  $head = $head === false ? $officials->search(fn (array $official): bool => str_contains($role($official), 'kepala desa')) : $head;
  $lead = $officials->get($head ?: 0);
  $others = $officials->except([$head ?: 0])->values();
@endphp
<section id="pemerintahan" class="lp lp-pemdes">
  <div class="lp-x">
    <div class="lp-pemdes-kepala lp-m">
      <h2>Pemerintahan Desa</h2>
      <p>Perangkat desa yang melayani masyarakat.</p>
    </div>
    <div class="lp-pemdes-isi">
      <div class="lp-orang lp-orang-utama lp-m">
        <div class="lp-orang-foto">@if(filled($lead['photo']))<x-landing.foto :src="$lead['photo']" alt="Foto {{ $lead['role'] }}" sizes="(max-width: 53.75em) 100vw, 45vw" />@endif</div>
        <h3>{{ $lead['name'] }}</h3>
        <p>{{ $lead['role'] }}</p>
      </div>
      @if($others->isNotEmpty())
        <ul @class(['lp-pemdes-lain', 'lp-pemdes-banyak' => $others->count() > 4])>
          @foreach($others as $official)
            <li class="lp-orang lp-m" style="--i: {{ $loop->iteration }}">
              <div class="lp-orang-foto">@if(filled($official['photo']))<x-landing.foto :src="$official['photo']" alt="Foto {{ $official['role'] }}" sizes="(max-width: 53.75em) 60vw, 25vw" />@endif</div>
              <h3>{{ $official['name'] }}</h3>
              <p>{{ $official['role'] }}</p>
            </li>
          @endforeach
        </ul>
      @endif
    </div>
  </div>
</section>
