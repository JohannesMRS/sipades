@props(['name', 'logo', 'menu' => []])
<a class="lp lp-skip" href="#main">Langsung ke isi</a>
<header class="lp lp-nav">
  <div class="lp-x">
    <a class="lp-brand" href="#beranda">
      <span class="lp-logo"><img src="{{ asset($logo) }}" alt=""></span>
      <span class="lp-brand-nama">{{ $name }}</span>
    </a>
    <nav aria-label="Utama">
      <button type="button" class="lp-menu" aria-expanded="false" aria-controls="lp-menu-daftar">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 8h18M3 16h18"/></svg>
        Menu
      </button>
      <ul id="lp-menu-daftar">
        @foreach($menu as $id => $label)<li><a href="#{{ $id }}">{{ $label }}</a></li>@endforeach
      </ul>
    </nav>
  </div>
</header>
