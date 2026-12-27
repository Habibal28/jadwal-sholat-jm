@php
use App\Jadwal\Imsakiyah;
@endphp
<x-tata-letak :judul="Imsakiyah::judul().' '.$kota['nama']" :deskripsi="'Jadwal imsakiyah Ramadan '.config('ramadan.hijriah').' H / '.Imsakiyah::tahun().' untuk '.$kota['nama'].': imsak, Subuh, dan Magrib selama 30 hari. Bisa diunduh sebagai PDF.'" :kanonik="route('imsakiyah', $kota['slug'])" :awal="$awal" menu="imsakiyah">
<header class="gelap panel overflow-hidden">
<svg class="bulan-sabit" aria-hidden="true" viewBox="0 0 200 200"><path d="M128 14A90 90 0 1 0 186 128A74 74 0 0 1 128 14Z"/><path d="M160 44l5 13 13 5-13 5-5 13-5-13-13-5 13-5z"/></svg>
<div class="wadah relative pt-7 pb-8 md:pt-4.5 md:pb-24">
<div class="mb-4 hidden justify-end md:flex"><x-menu posisi="atas" aktif="imsakiyah" /></div>
<div class="md:flex md:items-end md:justify-between md:gap-8">
<div>
<h1 class="judul text-[34px]/[38px] md:text-[54px]/15">{{ Imsakiyah::judul() }}</h1>
<p class="mt-2 text-lg">{{ $kota['nama'] }}, {{ Imsakiyah::tahun() }}</p>
</div>
<div class="mt-4 flex gap-2.5 *:flex-1 md:w-90">
@if($pdf && $tabel)<x-tombol varian="kuning" :href="$pdf" class="px-0!" download="imsakiyah-{{ $kota['slug'] }}-{{ Imsakiyah::tahun() }}.pdf">Unduh PDF</x-tombol>@endif
<x-pilih-kota dasar="/imsakiyah/" :terpilih="$kota['slug']" :nama="$kota['nama']" tombol class="px-0!" />
</div>
</div>
@if(Imsakiyah::catatan())<p class="mt-4 text-sm text-emas-muda">{{ Imsakiyah::catatan() }}</p>@endif
</div>
</header>
<main id="isi" class="mx-auto w-full max-w-240 px-3 py-4 md:px-6 md:pb-12">
@if($tabel)
<div class="kartu px-3 pt-2 pb-3 md:relative md:-mt-20 md:px-10 md:pt-4 md:pb-8">
<x-tabel-imsakiyah :tabel="$tabel" :nama="$kota['nama']" />
</div>
@else
<p class="py-10 text-lg">Imsakiyah tahun {{ Imsakiyah::tahun() }} belum tersedia.</p>
@endif
</main>
</x-tata-letak>
