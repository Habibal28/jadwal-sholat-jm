@props(['aktif' => null, 'posisi' => 'bawah', 'imsakiyah' => null])
{{-- Menu Alquran ditambahkan di rilis 1.1. --}}
<nav aria-label="Menu utama" {{ $attributes->class(['menu-bawah' => $posisi === 'bawah', 'menu-atas' => $posisi === 'atas']) }}>
<a href="{{ route('beranda') }}" @if($aktif === 'jadwal') aria-current="page" @endif>Jadwal</a>
<a href="{{ route('imsakiyah') }}" @if($aktif === 'imsakiyah') aria-current="page" @endif>Imsakiyah</a>
</nav>
