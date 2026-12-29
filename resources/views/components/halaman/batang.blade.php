@props(['budget', 'realized', 'max' => null])
{{-- Batang anggaran: panjangnya mengikuti anggaran (dibanding :max), bagian terisi adalah realisasi. Angkanya selalu tertulis di dekatnya. --}}
@php
  $length = $max ? $budget / $max : 1;
  $filled = $budget ? min($realized / $budget, 1) : 0;
@endphp
<span {{ $attributes->class('lp-batang') }} style="--l: {{ round($length, 4) }}; --isi: {{ round($filled, 4) }}" aria-hidden="true"><i></i></span>
