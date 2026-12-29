@php
  $v = $v ?? ['name' => 'Desa', 'logo' => 'images/logo.png', 'stats' => [], 'officials' => [], 'news' => [], 'potentials' => [], 'transparency' => [], 'gallery' => [], 'contact' => ['address' => '—', 'phone' => '—', 'email' => '—', 'hours' => '—', 'map_embed' => null, 'map_link' => '#'], 'images' => ['profile' => 'images/desa.jpg']];
  $menu = array_filter([
      'beranda' => 'Beranda',
      'profil' => 'Profil Desa',
      'potensi' => filled($v['potentials'] ?? []) ? 'Potensi Desa' : null,
      'pemerintahan' => filled($v['officials'] ?? []) ? 'Pemerintahan' : null,
      'layanan' => 'Anggaran Desa',
      'informasi' => filled($v['news'] ?? []) ? 'Informasi' : null,
      'kontak' => 'Kontak',
  ]);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $v['name'] }}</title>
  <meta name="description" content="Informasi, potensi, dan layanan {{ $v['name'] }} dalam satu platform digital.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@500;600;700;800&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet">
  <script>document.documentElement.classList.add('js')</script>
  @fonts(['prata', 'manrope'])
  @vite(['resources/css/app.css', 'resources/css/landing.css', 'resources/js/app.js', 'resources/js/landing.js'])
</head>
<body>
<x-landing.header :name="$v['name']" :logo="$v['logo']" :menu="$menu" />

<main id="main">
<x-landing.hero :name="$v['name']" :has-profile="$v['profile']['has_content'] ?? false" :has-news="isset($menu['informasi'])" />

<x-landing.profil :name="$v['name']" :profile="$v['profile'] ?? []" :stats="$v['stats'] ?? []" />

@if(isset($menu['potensi']))
<x-landing.potensi :items="$v['potentials']" />
@endif

<x-landing.visi :vision="$v['profile']['vision'] ?? null" :missions="$v['profile']['missions'] ?? []" />

@if(isset($menu['pemerintahan']))
<x-landing.pemerintahan :officials="$v['officials']" />
@endif

<x-landing.transparansi :budget="$v['budget'] ?? null" :links="$v['transparency'] ?? []" />

@if(isset($menu['informasi']))
<x-landing.berita :items="$v['news']" />
@endif

<x-landing.galeri :items="$v['gallery'] ?? []" />

<x-landing.kontak :contact="$v['contact']" />
</main>

<x-landing.footer :name="$v['name']" :logo="$v['logo']" :transparency="$v['transparency'] ?? []" :contact="$v['contact']" />
</body>
</html>
