@props(['logo'])
{{-- Ikon tab: logo dari admin, atau versi persegi logo bawaan --}}
<link rel="icon" href="{{ asset(asset($logo) === asset('images/logo.png') ? 'favicon.ico' : $logo) }}">
