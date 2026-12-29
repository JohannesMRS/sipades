@props(['name', 'profile' => [], 'stats' => []])
@php
  $image = $profile['image'] ?? '/images/desa.jpg';
  $paragraphs = collect(preg_split('/\R+/', (string) ($profile['description'] ?? '')))->map(fn (string $line): string => trim($line))->filter();
  $facts = collect($stats)->reject(fn (array $stat): bool => blank($stat['value']) || $stat['value'] === '—')->values();
@endphp
<section id="profil" class="lp lp-profil">
  <div class="lp-x">
    <div class="lp-profil-isi">
      <div>
        <h2 class="lp-m">Mengenal Lebih Dekat Desa Kami</h2>
        @if($paragraphs->isNotEmpty())
          <div class="lp-profil-teks lp-m" style="--i: 1">
            @foreach($paragraphs as $paragraph)<p>{{ $paragraph }}</p>@endforeach
          </div>
        @endif
        @if($profile['has_content'] ?? false)
          <a class="lp-link lp-m" style="--i: 2" href="{{ route('profil-desa') }}">Selengkapnya Tentang Desa</a>
        @endif
      </div>
      <div class="lp-foto lp-m" style="--i: 1">
        <div class="lp-geser" data-geser=".07">
          @if($image === '/images/desa.jpg')
            <x-landing.foto :src="$image" alt="Suasana {{ $name }}" srcset="{{ asset('images/desa-1200.webp') }} 1200w" sizes="(max-width: 53.75em) 110vw, 70vw" />
          @else
            <x-landing.foto :src="$image" alt="Suasana {{ $name }}" sizes="(max-width: 53.75em) 110vw, 70vw" />
          @endif
        </div>
      </div>
    </div>
    @if($facts->isNotEmpty())
      <dl class="lp-angka" style="--n: {{ $facts->count() }}">
        @foreach($facts as $stat)
          <div class="lp-m" style="--i: {{ $loop->index }}"><dt>{{ $stat['label'] }}</dt><dd>{{ $stat['value'] }}</dd></div>
        @endforeach
      </dl>
    @endif
  </div>
</section>
