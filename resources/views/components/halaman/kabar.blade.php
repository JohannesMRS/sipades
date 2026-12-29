@props(['news', 'heading' => 'h2', 'featured' => false])
{{-- Daftar berita; dengan :featured berita pertama tampil besar --}}
<ul @class(['lp-kabar', 'lp-kabar-rata' => ! $featured])>
  @foreach($news as $item)
    <li @class(['lp-m', 'lp-kabar-polos' => ! $item->imageUrl()])>
      <a href="{{ route('berita.show', $item->slug) }}">
        @if($item->imageUrl())<div class="lp-kabar-foto"><img src="{{ $item->imageUrl() }}" alt="" @unless($featured && $loop->first) loading="lazy" @endunless></div>@endif
        <div>
          <p class="lp-kabar-info"><span @class(['lp-pengumuman' => $item->category?->name === 'Pengumuman'])>{{ $item->category?->name ?? 'Berita' }}</span>, <time datetime="{{ $item->published_at->toDateString() }}">{{ $item->published_at->translatedFormat('j F Y') }}</time></p>
          <{{ $heading }}>{{ $item->title }}</{{ $heading }}>
          @if(filled($item->excerpt))<p>{{ $item->excerpt }}</p>@endif
        </div>
      </a>
    </li>
  @endforeach
</ul>
