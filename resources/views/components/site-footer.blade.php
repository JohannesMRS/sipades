@props(['name', 'logo', 'menu' => [], 'transparency' => [], 'contact' => [], 'menuBase' => '', 'backLink' => false])
<footer class="bg-primary-deep text-white">
  <div class="container-x py-12 grid sm:grid-cols-2 lg:grid-cols-4 gap-10 text-sm">
    <div>
      <div class="flex items-center gap-2.5">
        <span class="flex rounded-md bg-white p-1.5"><img src="{{ asset($logo) }}" alt="Logo {{ $name }}" class="h-8 w-auto"></span>
        <span class="font-display font-bold">{{ $name }}</span>
      </div>
      <p class="mt-4 text-white/75 max-w-xs">Website resmi pemerintah desa untuk informasi dan layanan masyarakat.</p>
    </div>
    <div><h3 class="font-bold mb-4">Tautan Cepat</h3><ul class="grid gap-2 text-white/75">
      @foreach($menu as $id => $label)<li><a class="hover:text-white inline-block py-0.5" href="{{ $menuBase }}#{{ $id }}">{{ $label }}</a></li>@endforeach</ul></div>
    <div><h3 class="font-bold mb-4">Informasi Publik</h3><ul class="grid gap-2 text-white/75">
      @foreach($transparency as $t)<li><a class="hover:text-white inline-block py-0.5" href="{{ url($t['url']) }}">{{ $t['title'] }}</a></li>@endforeach</ul></div>
    <div><h3 class="font-bold mb-4">Kontak</h3><ul class="grid gap-2 text-white/75">
      <li>{{ $contact['address'] ?? '—' }}</li><li>{{ $contact['phone'] ?? '—' }}</li><li>{{ $contact['email'] ?? '—' }}</li></ul></div>
  </div>
  <div class="border-t border-white/15">
    <div class="container-x py-5 flex flex-wrap justify-between gap-3 text-xs text-white/70">
      <p>© {{ date('Y') }} {{ $name }}. Hak cipta dilindungi.</p>
      <p>Ini adalah proyek mata kuliah semata, kesamaan nama, alamat, dan lain-lain merupakan ketidaksengajaan</p>
      @if($backLink)<a href="{{ url('/') }}" class="hover:text-white">← Kembali ke beranda</a>@endif
      <p class="flex gap-4"><a href="#" class="hover:text-white">Kebijakan Privasi</a><a href="#" class="hover:text-white">Syarat Layanan</a></p>
    </div>
  </div>
</footer>
