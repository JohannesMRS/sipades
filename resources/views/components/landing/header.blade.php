@props(['name', 'logo', 'menu' => [], 'home' => '', 'urls' => [], 'active' => null])
{{-- Di beranda tautan menuju bagian halaman (#profil); halaman dalam mengisi :home, :urls, dan :active --}}
<a class="lp lp-skip" href="#main">Langsung ke isi</a>
<header class="lp lp-nav">
  <div class="lp-x">
    <a class="lp-brand" href="{{ $home ?: '#beranda' }}">
      <span class="lp-logo"><img src="{{ asset($logo) }}" alt=""></span>
      <span class="lp-brand-nama">{{ $name }}</span>
    </a>
    <nav aria-label="Utama">
      <button type="button" class="lp-menu" aria-label="Menu" aria-expanded="false" aria-controls="lp-menu-daftar">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 8h18"/><path d="M3 16h18"/></svg>
      </button>
      <ul id="lp-menu-daftar">
        @foreach($menu as $id => $label)<li style="--i: {{ $loop->index }}"><a href="{{ $urls[$id] ?? $home.'#'.$id }}"@if($active === $id) class="on" aria-current="page"@endif>{{ $label }}</a></li>@endforeach
      </ul>
    </nav>
  </div>
</header>
