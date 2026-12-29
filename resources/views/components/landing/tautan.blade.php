@props(['links'])
{{-- Daftar tautan besar ke halaman lain; setiap tautan berisi url, title, dan text --}}
<ul class="lp-tautan">
  @foreach($links as $link)
    <li class="lp-m" style="--i: {{ $loop->index }}">
      <a href="{{ url($link['url']) }}">
        <span><span class="lp-tautan-judul">{{ $link['title'] }}</span><span>{{ $link['text'] }}</span></span>
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M4 12h16M14 6l6 6-6 6"/></svg>
      </a>
    </li>
  @endforeach
</ul>
