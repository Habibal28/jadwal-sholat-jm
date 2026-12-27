@props(['judul', 'hari', 'kunci', 'satuan'])
@php
$nilai = array_column($hari, $kunci);
$puncak = max(1, ...$nilai);
$lebar = 720 / count($nilai);
$batang = min(24, $lebar - 2);
$angka = fn ($n) => number_format($n, 0, ',', '.');
@endphp
<section class="kartu p-5 md:p-7" x-data="grafik" data-bawaan="Tertinggi {{ $angka(max($nilai)) }} {{ $satuan }} sehari">
<h2 class="judul text-2xl/7.5">{{ $judul }}</h2>
<p class="mt-1 text-sm text-redup" x-text="teks">Tertinggi {{ $angka(max($nilai)) }} {{ $satuan }} sehari</p>
<svg class="grafik" viewBox="0 0 720 160" preserveAspectRatio="none" role="img" aria-label="{{ $judul }} per hari. Angkanya ada di tabel harian di bawah." @pointermove="tunjuk" @pointerdown="tunjuk" @pointerleave="lepas">
@foreach(array_keys($hari) as $i => $tanggal)
@php($tinggi = round($nilai[$i] / $puncak * 156, 1))
<g data-teks="{{ \App\Jadwal\Waktu::pendek($tanggal) }}: {{ $angka($nilai[$i]) }} {{ $satuan }}"><rect class="kena" x="{{ round($i * $lebar, 2) }}" y="0" width="{{ round($lebar, 2) }}" height="160"/>@if($nilai[$i])<rect class="batang" x="{{ round($i * $lebar + ($lebar - $batang) / 2, 2) }}" y="{{ 160 - $tinggi }}" width="{{ round($batang, 2) }}" height="{{ $tinggi }}"/>@endif</g>
@endforeach
</svg>
<p class="mt-2 flex justify-between text-sm text-redup"><span>{{ \App\Jadwal\Waktu::tanggalBulan(array_key_first($hari)) }}</span><span>Hari ini</span></p>
</section>
