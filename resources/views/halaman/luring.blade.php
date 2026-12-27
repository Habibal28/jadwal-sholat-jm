<x-tata-letak judul="Sedang offline" deskripsi="Halaman ini belum tersimpan." robots="noindex">
<x-kepala judul="Sedang offline" />
<main id="isi" class="mx-auto w-full max-w-240 px-5 py-6 md:px-6 md:py-10">
<p>Halaman ini belum tersimpan di perangkat. Yang bisa dibuka tanpa internet adalah jadwal kota terakhir dan surah yang pernah dibuka.</p>
<x-tombol class="mt-5" :href="route('beranda')">Buka jadwal salat</x-tombol>
<x-tombol varian="garis" class="mt-5 ml-2" :href="route('quran')">Daftar surah</x-tombol>
</main>
</x-tata-letak>
