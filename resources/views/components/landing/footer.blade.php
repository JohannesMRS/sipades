@props(['name', 'logo', 'transparency' => [], 'contact' => []])
@php
  $details = collect(['address', 'phone', 'email'])->map(fn (string $key): ?string => $contact[$key] ?? null)->reject(fn (?string $value): bool => blank($value) || $value === '—');
@endphp
<footer class="lp lp-footer">
  <div class="lp-x">
    <div class="lp-footer-kolom">
      <div>
        <div class="lp-footer-nama">
          <span class="lp-logo"><img src="{{ asset($logo) }}" alt="" loading="lazy"></span>
          <p>{{ $name }}</p>
        </div>
        <p class="lp-footer-ket">Website resmi pemerintah desa untuk informasi dan layanan masyarakat.</p>
      </div>
      <nav aria-labelledby="lp-footer-informasi">
        <h2 id="lp-footer-informasi">Informasi Publik</h2>
        <ul>
          @foreach($transparency as $t)<li><a href="{{ url($t['url']) }}">{{ $t['title'] }}</a></li>@endforeach
        </ul>
      </nav>
      @if($details->isNotEmpty())
        <div>
          <h2>Kontak</h2>
          <ul class="lp-footer-kontak">
            @foreach($details as $detail)<li>{{ $detail }}</li>@endforeach
          </ul>
        </div>
      @endif
    </div>
    <div class="lp-catatan">
      <p>© {{ date('Y') }} {{ $name }}. Hak cipta dilindungi.</p>
      <p>Ini adalah proyek mata kuliah semata, kesamaan nama, alamat, dan lain-lain merupakan ketidaksengajaan</p>
    </div>
  </div>
</footer>
