@props(['tabel', 'nama'])
@php(['titik' => $titik, 'ringkas' => $ringkas] = ['titik' => \App\Jadwal\Waktu::titik(...), 'ringkas' => \App\Jadwal\Waktu::ringkas(...)])
<table class="imsakiyah">
<caption class="sr-only">Imsakiyah {{ $nama }}</caption>
<thead><tr><th scope="col">Tanggal</th><th scope="col">Imsak</th><th scope="col">Subuh</th><th scope="col" class="lebar">Zuhur</th><th scope="col" class="lebar">Asar</th><th scope="col">Magrib</th><th scope="col" class="lebar">Isya</th></tr></thead>
<tbody>
@foreach($tabel as $tanggal => $w)
<tr data-tanggal="{{ $tanggal }}"><th scope="row"><span class="inline-block w-7.5 font-bold">{{ $loop->iteration }}</span>{{ $ringkas($tanggal) }}</th><td class="tebal">{{ $titik($w[0]) }}</td><td>{{ $titik($w[1]) }}</td><td class="lebar">{{ $titik($w[4]) }}</td><td class="lebar">{{ $titik($w[5]) }}</td><td class="magrib">{{ $titik($w[6]) }}</td><td class="lebar">{{ $titik($w[7]) }}</td></tr>
@endforeach
</tbody>
</table>
