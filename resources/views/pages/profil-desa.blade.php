@extends('layouts.halaman')
@section('title', 'Profil Desa')
@if(filled($setting?->deskripsi_singkat))
  @section('meta-description', $setting->deskripsi_singkat)
@endif
@section('content')
@php
  $visions = collect(preg_split('/\R+/', (string) $setting?->visi))->map(fn (string $line): string => trim($line))->filter()->values();
@endphp
<x-halaman.kepala title="Profil Desa" :text="$heroText" crumb="Beranda" :crumb-url="url('/')" :image="$photoUrl" :image-alt="'Foto profil '.$villageName" :tall="$photoUrl !== null" />

@if($hasProfileContent)
  @if(filled($setting?->deskripsi_singkat) || $summary->isNotEmpty())
    <section class="lp lp-bagian" aria-label="Tentang desa">
      <div class="lp-x">
        @if(filled($setting?->deskripsi_singkat))
          <div class="lp-dua">
            <h2 class="lp-pembuka-judul lp-m">Mengenal Lebih Dekat {{ $villageName }}</h2>
            <p class="lp-pembuka lp-m" style="--i: 1">{{ $setting->deskripsi_singkat }}</p>
          </div>
        @endif
        @if($summary->isNotEmpty())
          <dl class="lp-angka" style="--n: {{ $summary->count() }}" aria-label="Data Ringkas">
            @foreach($summary as $label => $value)
              <div class="lp-m" style="--i: {{ $loop->index }}"><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
            @endforeach
          </dl>
        @endif
      </div>
    </section>
  @endif

  @if($hasHistory)
    <section class="lp lp-krem lp-bagian lp-sejarah" data-lebar>
      <div class="lp-x lp-dua">
        <h2>Sejarah Desa</h2>
        <div class="lp-prosa lp-m">{!! $history !!}</div>
      </div>
    </section>
  @endif

  @if($visions->isNotEmpty() || $missions->isNotEmpty())
    <section class="lp lp-bagian" aria-label="Visi dan misi">
      <div class="lp-x lp-tekad">
        @foreach(['Visi Desa' => $visions, 'Misi Desa' => $missions] as $heading => $lines)
          @if($lines->isNotEmpty())
            <div class="lp-dua">
              <h2 class="lp-m">{{ $heading }}</h2>
              <ul>
                @foreach($lines as $line)<li class="lp-m" style="--i: {{ $loop->index }}">{{ $line }}</li>@endforeach
              </ul>
            </div>
          @endif
        @endforeach
      </div>
    </section>
  @endif

  <section class="lp lp-bagian lp-gelap" aria-label="Letak dan perangkat desa">
    <div class="lp-x">
      @if($hasGeographicLocation || $boundaries->isNotEmpty())
        <div class="lp-letak">
          <div class="lp-m">
            <h2>Letak Geografis</h2>
            @if($hasGeographicLocation)<div class="lp-prosa">{!! $geographicLocation !!}</div>@endif
          </div>
          @if($boundaries->isNotEmpty())
            <div class="lp-m" style="--i: 1">
              <div class="lp-angin">
                <dl>
                  @foreach($boundaries as $direction => $neighbor)
                    <div class="lp-angin-{{ strtolower($direction) }}"><dt>Sebelah {{ $direction }}</dt><dd>{{ $neighbor }}</dd></div>
                  @endforeach
                </dl>
                <div class="lp-angin-foto"><img src="{{ asset('images/hero-sawah-1280.webp') }}" alt="" loading="lazy"></div>
              </div>
            </div>
          @endif
        </div>
      @endif
      <p class="lp-penutup"><a class="lp-btn" href="{{ url('/') }}#pemerintahan">Lihat Perangkat Desa</a></p>
    </div>
  </section>
@else
  <section class="lp lp-bagian">
    <div class="lp-x">
      <div class="lp-kosong">
        <h2>Profil lengkap desa belum tersedia.</h2>
        <p>Informasi profil desa akan ditampilkan setelah dilengkapi.</p>
        <a class="lp-btn lp-btn-utama" href="{{ url('/') }}">Kembali ke Beranda</a>
      </div>
    </div>
  </section>
@endif
@endsection
