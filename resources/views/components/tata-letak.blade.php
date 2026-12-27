@props(['judul', 'deskripsi', 'kanonik' => null, 'awal' => null, 'menu' => null, 'robots' => null, 'arab' => false])
@php($font = Vite::asset('node_modules/@fontsource-variable/albert-sans/files/albert-sans-latin-wght-normal.woff2'))
<!doctype html>
<html lang="id" @if(app()->isLocal()) data-uji @endif>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>{{ $judul }}</title>
<meta name="description" content="{{ $deskripsi }}">
<meta name="theme-color" content="#10183A">
@if($robots)<meta name="robots" content="{{ $robots }}">@endif
@if($kanonik)
<link rel="canonical" href="{{ $kanonik }}">
<meta property="og:title" content="{{ $judul }}">
<meta property="og:description" content="{{ $deskripsi }}">
<meta property="og:url" content="{{ $kanonik }}">
<meta property="og:type" content="website">
<meta property="og:locale" content="id_ID">
@endif
<link rel="manifest" href="/manifest.webmanifest">
<link rel="apple-touch-icon" href="/ikon/apple-180.png">
<meta name="apple-mobile-web-app-title" content="Jadwal Salat">
<link rel="icon" href="{{ asset('ikon.svg') }}" type="image/svg+xml">
@if($awal)<script type="application/json" id="awal">{!! json_encode($awal, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) !!}</script>@endif
<script>{!! \App\Jadwal\SkripAwal::isi() !!}</script>
@if($font)<link rel="preload" href="{{ $font }}" as="font" type="font/woff2" crossorigin>@endif
<link rel="preload" href="{{ Vite::asset('node_modules/@fontsource/marcellus/files/marcellus-latin-400-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
@if($arab)<link rel="preload" href="{{ Vite::asset('node_modules/@fontsource/scheherazade-new/files/scheherazade-new-arabic-400-normal.woff2') }}" as="font" type="font/woff2" crossorigin>@endif
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-dvh flex-col">
<a href="#isi" class="sr-only focus:not-sr-only focus:absolute focus:z-40 focus:bg-white focus:p-3">Langsung ke isi</a>
{{ $slot }}
<x-kaki :quran="$menu === 'quran'" />
@isset($bawah){{ $bawah }}@else<x-menu :aktif="$menu" posisi="bawah" />@endisset
</body>
</html>
