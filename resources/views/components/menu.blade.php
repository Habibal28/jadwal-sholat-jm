@props(['aktif' => null, 'posisi' => 'bawah'])
<nav aria-label="Menu utama" {{ $attributes->class(['menu-bawah' => $posisi === 'bawah', 'menu-atas' => $posisi === 'atas']) }}>
@foreach(array_filter(['jadwal' => ['beranda', 'Jadwal'], 'quran' => config('quran.aktif') ? ['quran', 'Alquran'] : null, 'imsakiyah' => ['imsakiyah', 'Imsakiyah']]) as $k => [$rute, $teks])
<a href="{{ route($rute) }}" @if($aktif === $k) aria-current="page" @endif>@if($posisi === 'bawah')<x-ikon :nama="$k" />@endif{{ $teks }}</a>
@endforeach
</nav>
