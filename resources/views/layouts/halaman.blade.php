@php
  $setting = \App\Models\VillageSetting::query()->find(1);
  $name = $setting?->name ?: 'Desa';
  $logo = $setting?->logo ?: 'images/logo.png';
  $contact = [
    'address' => $setting?->address ?: config('village.contact.address'),
    'phone' => $setting?->phone,
    'email' => $setting?->email,
  ];
  $active = match (true) {
    request()->routeIs('apbdes', 'realisasi', 'pembangunan', 'dokumen') => 'layanan',
    request()->routeIs('berita', 'berita.show') => 'informasi',
    request()->routeIs('profil-desa') => 'profil',
    default => null,
  };
  $menu = ['beranda' => 'Beranda', 'profil' => 'Profil Desa', 'potensi' => 'Potensi Desa', 'pemerintahan' => 'Pemerintahan', 'layanan' => 'Anggaran Desa', 'informasi' => 'Informasi', 'kontak' => 'Kontak'];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title') — {{ $name }}</title>
  @hasSection('meta-description')
    <meta name="description" content="@yield('meta-description')">
  @endif
  <script>document.documentElement.classList.add('js')</script>
  @fonts(['prata', 'manrope'])
  @vite(['resources/css/landing.css', 'resources/css/halaman.css', 'resources/js/halaman.js'])
</head>
<body>
<x-landing.header :name="$name" :logo="$logo" :menu="$menu" :home="url('/')" :urls="['layanan' => route('apbdes')]" :active="$active" />

<main id="main">
@yield('content')
</main>

<x-landing.footer :name="$name" :logo="$logo" :transparency="config('village.transparency', [])" :contact="$contact" />
</body>
</html>
