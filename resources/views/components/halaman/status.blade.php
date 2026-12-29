@props(['status'])
{{-- Status dengan tanda bentuk dan teks: lingkaran penuh selesai, setengah berjalan, kosong belum dimulai --}}
<span @class(['lp-status', 'lp-status-jalan' => $status === 'Sedang Berjalan', 'lp-status-selesai' => $status === 'Selesai'])><i></i>{{ $status }}</span>
