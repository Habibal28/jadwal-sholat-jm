@php
$angka = fn ($n) => number_format($n, 0, ',', '.');
$lama = fn ($d) => $d >= 3600 ? $angka(intdiv($d, 3600)).' jam '.intdiv($d % 3600, 60).' mnt' : ($d >= 60 ? intdiv($d, 60).' mnt' : $d.' dtk');
@endphp
<x-tata-letak judul="Statistik" deskripsi="Statistik pengunjung" robots="noindex, nofollow">
<x-kepala judul="Statistik" />
<main id="isi" class="flex-1 bg-kertas">
<div class="wadah py-5 md:py-9">
<nav aria-label="Rentang waktu" class="flex gap-2">
@foreach([7, 30, 90] as $n)
<x-tombol :varian="$n === $jumlah ? 'biru' : 'garis'" :href="'/statistik?hari='.$n" :aria-current="$n === $jumlah ? 'true' : null">{{ $n }} hari</x-tombol>
@endforeach
</nav>
<dl class="mt-5 grid grid-cols-2 gap-3 md:grid-cols-4 md:gap-4">
@foreach([
    ['Pembaca Alquran', $angka($total['pembaca']), $total['pengunjung'] ? round($total['pembaca'] / $total['pengunjung'] * 100).'% dari pengunjung' : 'Membaca minimal 3 ayat'],
    ['Ayat dibaca', $angka($total['ayat']), $lama($total['detik_quran']).' membaca'],
    ['Pengunjung', $angka($total['pengunjung']), $total['dibuka'] ? round($total['hp'] / $total['dibuka'] * 100).'% dibuka dari HP' : 'Belum ada kunjungan'],
    ['Halaman dibuka', $angka($total['dibuka']), $total['dibuka'] ? 'Rata-rata aktif '.$lama(intdiv($total['detik'], $total['dibuka'])) : 'Belum ada kunjungan'],
] as [$label, $nilai, $catatan])
<div class="kartu flex flex-col p-5"><dt class="text-sm text-redup">{{ $label }}</dt><dd class="mt-1 text-[34px]/10 font-semibold">{{ $nilai }}</dd><dd class="text-sm text-redup">{{ $catatan }}</dd></div>
@endforeach
</dl>
<div class="mt-4 grid gap-4 lg:grid-cols-2">
<x-grafik-harian judul="Pembaca Alquran" :hari="$hari" kunci="pembaca" satuan="pembaca" />
<x-grafik-harian judul="Pengunjung" :hari="$hari" kunci="pengunjung" satuan="pengunjung" />
<section class="kartu p-5 md:p-7">
<h2 class="judul text-2xl/7.5">Surah paling dibaca</h2>
@if($surah->isEmpty())<p class="mt-2 text-redup">Belum ada surah yang dibuka.</p>@else
<table class="angka"><thead><tr><th scope="col">Surah</th><th scope="col">Dibuka</th><th scope="col">Dibaca</th><th scope="col">Ayat</th></tr></thead><tbody>
@foreach($surah as $s)<tr><th scope="row">{{ $s['nama'] }}</th><td>{{ $angka($s['dibuka']) }}</td><td>{{ $angka($s['dibaca']) }}</td><td>{{ $angka($s['ayat']) }}</td></tr>@endforeach
</tbody></table>@endif
</section>
<section class="kartu p-5 md:p-7">
<h2 class="judul text-2xl/7.5">Halaman lain</h2>
@if($lain->isEmpty())<p class="mt-2 text-redup">Belum ada halaman yang dibuka.</p>@else
<table class="angka"><thead><tr><th scope="col">Halaman</th><th scope="col">Dibuka</th><th scope="col">Rata-rata aktif</th></tr></thead><tbody>
@foreach($lain as $s)<tr><th scope="row">{{ $s['nama'] }}</th><td>{{ $angka($s['dibuka']) }}</td><td>{{ $s['dibuka'] ? $lama(intdiv($s['detik'], $s['dibuka'])) : '–' }}</td></tr>@endforeach
</tbody></table>@endif
</section>
<section class="kartu p-5 md:p-7">
<h2 class="judul text-2xl/7.5">Datang dari</h2>
@if(!$sumber)<p class="mt-2 text-redup">Belum ada kunjungan dari situs lain. Yang mengetik alamat atau membuka dari WhatsApp biasanya tidak membawa nama asal.</p>@else
<table class="angka"><thead><tr><th scope="col">Situs</th><th scope="col">Kunjungan</th></tr></thead><tbody>
@foreach($sumber as $s => $n)<tr><th scope="row">{{ $s }}</th><td>{{ $angka($n) }}</td></tr>@endforeach
</tbody></table>@endif
</section>
<section class="kartu p-5 md:p-7">
<h2 class="judul text-2xl/7.5">Cara menghitung</h2>
<p class="mt-2 text-redup">Sebuah ayat dihitung dibaca kalau pengunjung berhenti di sana cukup lama untuk panjang ayatnya. Pembaca adalah pengunjung yang membaca minimal 3 ayat dalam satu surah, atau seluruh surah kalau lebih pendek.</p>
<p class="mt-2 text-redup">Tab yang disembunyikan, layar yang didiamkan lebih dari 1 menit, dan robot tidak dihitung. Orang yang datang di dua hari dihitung dua kali. Bacaan saat offline tidak tercatat.</p>
<p class="mt-2 text-redup">Perangkat ini tidak ikut dihitung karena pernah membuka halaman statistik.</p>
</section>
</div>
<details class="kartu mt-4 p-5 md:p-7"><summary class="cursor-pointer font-semibold">Tabel harian</summary>
<table class="angka"><thead><tr><th scope="col">Tanggal</th><th scope="col">Pengunjung</th><th scope="col">Pembaca</th><th scope="col">Ayat</th></tr></thead><tbody>
@foreach(array_reverse($hari, true) as $t => $h)<tr><th scope="row">{{ \App\Jadwal\Waktu::ringkas($t) }}</th><td>{{ $angka($h['pengunjung']) }}</td><td>{{ $angka($h['pembaca']) }}</td><td>{{ $angka($h['ayat']) }}</td></tr>@endforeach
</tbody></table></details>
</div>
</main>
</x-tata-letak>
