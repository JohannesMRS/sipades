@props(['budget', 'realized'])
{{-- Tiga sel angka tabel anggaran; data-l menjadi label di layar kecil --}}
<td data-l="Anggaran">{{ \App\Support\Rupiah::full($budget) }}</td>
<td data-l="Realisasi">{{ \App\Support\Rupiah::full($realized) }}</td>
<td data-l="%">{{ \App\Support\Rupiah::percent($realized, $budget) }}</td>
