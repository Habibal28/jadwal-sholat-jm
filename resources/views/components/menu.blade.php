@props(['aktif' => null, 'posisi' => 'bawah', 'imsakiyah' => null])
<nav aria-label="Menu utama" {{ $attributes->class(['menu-bawah' => $posisi === 'bawah', 'menu-atas' => $posisi === 'atas']) }}>
<a href="{{ route('beranda') }}" @if($aktif === 'jadwal') aria-current="page" @endif>Jadwal</a>
<a href="{{ route('quran') }}" @if($aktif === 'quran') aria-current="page" @endif>Alquran</a>
<a href="{{ route('imsakiyah') }}" @if($aktif === 'imsakiyah') aria-current="page" @endif>Imsakiyah</a>
</nav>
