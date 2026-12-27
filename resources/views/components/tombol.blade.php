@props(['varian' => 'utama', 'href' => null, 'memuat' => false, 'nonaktif' => false])
@php($kelas = 'tombol tombol-'.$varian)
@if($href)
<a href="{{ $href }}" {{ $attributes->class($kelas) }}>{{ $slot }}</a>
@else
<button type="button" @disabled($nonaktif) @if($memuat) aria-busy="true" @endif {{ $attributes->class($kelas) }}>{{ $slot }}</button>
@endif
