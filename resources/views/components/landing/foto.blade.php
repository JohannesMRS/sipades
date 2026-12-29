@props(['src', 'sizes' => '100vw', 'srcset' => \App\Support\PhotoSizes::srcset($src)])
{{-- Foto dengan beberapa ukuran; browser memilih yang pas. sizes = lebar foto di layar, termasuk bagian yang terpotong bingkai --}}
<img src="{{ $src }}" {{ $attributes }} loading="lazy"@if($srcset) srcset="{{ $srcset }}" sizes="{{ $sizes }}"@endif>
