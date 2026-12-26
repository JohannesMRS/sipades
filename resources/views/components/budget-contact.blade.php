@php
  $setting = \App\Models\VillageSetting::query()->find(1);
  $phone = $setting?->phone;
  $email = $setting?->email;
@endphp
{{-- Siapa yang bisa ditanya: kontak pemerintah desa dari pengaturan desa, tidak tampil bila keduanya kosong --}}
@if($phone || $email)
  <p {{ $attributes->merge(['class' => 'text-muted']) }}>
    Ada pertanyaan tentang anggaran desa? Hubungi Pemerintah Desa di
    @if($phone)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="link">{{ $phone }}</a>@endif
    @if($phone && $email) atau @endif
    @if($email)<a href="mailto:{{ $email }}" class="link">{{ $email }}</a>@endif.
  </p>
@endif
