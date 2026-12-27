@props(['nama', 'jam', 'keadaan' => 'nanti', 'indeks' => null])
<li class="waktu" data-keadaan="{{ $keadaan }}" @if($indeks !== null) :data-keadaan="keadaan({{ $indeks }})" @endif>
<x-ikon class="waktu-ikon" :nama="['subuh', 'terbit', 'zuhur', 'asar', 'magrib', 'isya'][$indeks ?? 4]" />
<span class="waktu-nama" @if($indeks !== null) x-text="namaBaris({{ $indeks }})" @endif>{{ $nama }}</span>
<span class="waktu-jam" @if($indeks !== null) x-text="jamBaris({{ $indeks }})" @endif>{{ $jam }}</span>
</li>
