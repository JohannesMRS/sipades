@props(['contact' => []])
@php
  $phone = preg_replace('/[^0-9+]/', '', (string) ($contact['phone'] ?? ''));
  $email = (string) ($contact['email'] ?? '');
  $links = array_filter([
      'phone' => $phone !== '' ? 'tel:'.$phone : null,
      'email' => filter_var($email, FILTER_VALIDATE_EMAIL) ? 'mailto:'.$email : null,
  ]);
  $details = collect(['address' => 'Alamat', 'phone' => 'Telepon', 'email' => 'Email', 'hours' => 'Jam Operasional'])
      ->reject(fn (string $label, string $key): bool => blank($contact[$key] ?? null) || $contact[$key] === '—');
@endphp
<section id="kontak" class="lp lp-kontak">
  <div class="lp-x">
    <div class="lp-m">
      <h2>Kontak &amp; Lokasi</h2>
      <dl>
        @foreach($details as $key => $label)
          <div>
            <dt>{{ $label }}</dt>
            <dd>@if(isset($links[$key]))<a href="{{ $links[$key] }}">{{ $contact[$key] }}</a>@else{{ $contact[$key] }}@endif</dd>
          </div>
        @endforeach
      </dl>
      @if($links)
        <a class="lp-btn lp-btn-utama" href="{{ reset($links) }}">Hubungi Pemerintah Desa</a>
      @endif
    </div>
    @if(filled($contact['map_embed'] ?? null))
      <div class="lp-peta lp-m" style="--i: 1">
        <iframe src="{{ $contact['map_embed'] }}" title="Peta lokasi kantor desa" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
        <a class="lp-link" href="{{ $contact['map_link'] }}" target="_blank" rel="noopener">Buka di Google Maps</a>
      </div>
    @endif
  </div>
</section>
