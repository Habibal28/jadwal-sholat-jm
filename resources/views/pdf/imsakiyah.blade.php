@php
use App\Jadwal\{Imsakiyah, Waktu};
@endphp
<!doctype html>
<html lang="id"><head><meta charset="utf-8"><title>{{ Imsakiyah::judul() }} {{ $kota['nama'] }}</title>
<style>
@page { margin: 32px 40px; }
body { font-family: Helvetica, sans-serif; color: #000; font-size: 12px; margin: 0; }
table { width: 100%; border-collapse: collapse; }
.kepala td { vertical-align: middle; }
.logo { width: 84px; height: 84px; border: 1px dashed #888; text-align: center; font-size: 10px; color: #555; }
h1 { font-size: 24px; margin: 0 0 4px; }
.kota { font-size: 16px; margin: 0; }
.catatan { margin: 12px 0 0; padding: 7px 10px; border: 1px solid #000; }
.jadwal { margin-top: 12px; }
.jadwal th, .jadwal td { padding: 4.6px 6px; border-bottom: 1px solid #999; text-align: center; font-size: 12.5px; }
.jadwal thead th { border-bottom: 2px solid #000; background: #e4e4e4; }
.jadwal .t { text-align: left; }
.jadwal .b { font-weight: bold; }
.bawah { margin-top: 14px; }
.bawah td { vertical-align: top; }
.nama { border-bottom: 1px solid #000; height: 26px; width: 250px; }
</style></head><body>
<table class="kepala"><tr><td class="logo">Logo masjid</td><td style="padding-left: 18px"><h1>{{ Imsakiyah::judul() }}</h1><p class="kota">{{ $kota['nama'] }}, {{ Imsakiyah::tahun() }}</p></td></tr></table>
@if(Imsakiyah::catatan())<p class="catatan">{{ Imsakiyah::catatan() }}</p>@endif
<table class="jadwal"><thead><tr><th>No.</th><th class="t">Tanggal</th><th>Imsak</th><th>Subuh</th><th>Zuhur</th><th>Asar</th><th>Magrib</th><th>Isya</th></tr></thead><tbody>
@foreach($tabel as $tanggal => $w)
<tr><td>{{ $loop->iteration }}</td><td class="t">{{ Waktu::ringkas($tanggal) }}</td><td class="b">{{ Waktu::titik($w[0]) }}</td><td>{{ Waktu::titik($w[1]) }}</td><td>{{ Waktu::titik($w[4]) }}</td><td>{{ Waktu::titik($w[5]) }}</td><td class="b">{{ Waktu::titik($w[6]) }}</td><td>{{ Waktu::titik($w[7]) }}</td></tr>
@endforeach
</tbody></table>
<table class="bawah"><tr><td>Sumber: Bimas Islam Kemenag, lewat API myQuran.@if(! str_contains(url('/'), 'localhost'))<br>{{ preg_replace('#^https?://#', '', url('/')) }}@endif</td><td style="width: 250px">Masjid / Musala<div class="nama"></div></td></tr></table>
</body></html>
