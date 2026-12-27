@php
use App\Jadwal\Imsakiyah;
@endphp
<x-tata-letak :judul="Imsakiyah::judul().' '.$kota['nama']" :deskripsi="'Jadwal imsakiyah Ramadan '.config('ramadan.hijriah').' H / '.Imsakiyah::tahun().' untuk '.$kota['nama'].': imsak, Subuh, dan Magrib selama 30 hari. Bisa diunduh sebagai PDF.'" :kanonik="route('imsakiyah', $kota['slug'])" :awal="$awal" menu="imsakiyah">
<header class="gelap bg-navy text-white">
<div class="wadah pt-4.5 pb-5 md:pb-8">
<div class="mb-4 hidden justify-end md:flex"><x-menu posisi="atas" aktif="imsakiyah" /></div>
<div class="md:flex md:items-end md:justify-between md:gap-8">
<div>
<h1 class="text-[28px]/[33px] font-bold tracking-[-.02em] md:text-[44px]/13">{{ Imsakiyah::judul() }}</h1>
<p class="mt-1.5">{{ $kota['nama'] }}, {{ Imsakiyah::tahun() }}</p>
</div>
<div class="mt-4 flex gap-2.5 *:flex-1 md:w-90">
@if($pdf && $tabel)<x-tombol varian="kuning" :href="$pdf" class="px-0!" download="imsakiyah-{{ $kota['slug'] }}-{{ Imsakiyah::tahun() }}.pdf">Unduh PDF</x-tombol>@endif
<x-pilih-kota dasar="/imsakiyah/" :terpilih="$kota['slug']" :nama="$kota['nama']" tombol class="px-0!" />
</div>
</div>
</div>
</header>
@if(Imsakiyah::catatan())<x-pita>{{ Imsakiyah::catatan() }}</x-pita>@endif
<main id="isi" class="mx-auto w-full max-w-240 px-5 pb-4 md:px-6 md:pt-4">
@if($tabel)
<x-tabel-imsakiyah :tabel="$tabel" :nama="$kota['nama']" />
@else
<p class="py-10 text-lg">Imsakiyah tahun {{ Imsakiyah::tahun() }} belum tersedia.</p>
@endif
</main>
</x-tata-letak>
