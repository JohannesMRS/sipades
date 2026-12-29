@php
  $setting = \App\Models\VillageSetting::query()->find(1);
  $phone = $setting?->phone;
  $email = $setting?->email;
@endphp
{{-- Kontak pemerintah desa untuk pertanyaan anggaran; tidak tampil bila keduanya kosong --}}
@if($phone || $email)
  <p {{ $attributes->class('lp-tanya') }}>
    Ada pertanyaan tentang anggaran desa? Hubungi Pemerintah Desa di
    @if($phone)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">{{ $phone }}</a>@endif
    @if($phone && $email) atau @endif
    @if($email)<a href="mailto:{{ $email }}">{{ $email }}</a>@endif.
  </p>
@endif
