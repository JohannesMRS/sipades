@props(['years', 'year'])
{{-- Pilihan tahun: halaman.js mengganti isi tanpa memuat ulang; tanpa JavaScript tombol Tampilkan mengirim formulir --}}
<form method="get" class="lp-tahun" data-tahun>
  <label class="lp-isian">Tahun anggaran
    <select name="tahun" autocomplete="off">
      @foreach($years as $option)<option value="{{ $option }}" @selected($option === $year)>{{ $option }}</option>@endforeach
    </select>
  </label>
  <noscript><button class="lp-btn">Tampilkan</button></noscript>
</form>
