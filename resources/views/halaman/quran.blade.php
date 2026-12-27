<x-tata-letak judul="Alquran 30 Juz: Daftar 114 Surah" deskripsi="Baca Alquran 114 surah dengan Mushaf Standar Indonesia{{ config('quran.terjemahan') ? ' dan terjemahan Kementerian Agama' : '' }}. Ringan, tanpa iklan, dan tanpa mendaftar." :kanonik="route('quran')" menu="quran" arab>
<div x-data="daftarSurah" class="flex flex-1 flex-col">
<header class="wadah pt-4 md:flex md:flex-wrap md:items-end md:justify-between md:gap-x-10 md:pt-5">
<div class="flex items-center justify-between md:w-full"><h1 class="text-2xl/7 font-bold tracking-[-.02em] md:text-[30px]/9">Alquran</h1><x-menu posisi="atas" aktif="quran" /></div>
<form class="perlu-js mt-3.5 md:w-full md:max-w-120" role="search" @submit.prevent="buka">
<label for="cari-surah" class="block text-sm/5 text-redup">Cari surah atau nomor ayat</label>
<input id="cari-surah" type="search" autocomplete="off" enterkeyhint="go" placeholder="Contoh: Al-Mulk atau 67:1" x-model="cari" @input="saring" class="mt-1.5 h-12 w-full rounded-[10px] border-[1.5px] border-(--garis-input) px-4">
</form>
</header>
<a href="/quran" :href="urlTerakhir" class="terakhir gelap mt-4 md:mt-6"><span class="wadah flex items-center justify-between py-4"><span><span class="block text-sm/5">Terakhir dibaca</span><span class="block text-xl/6.5 font-bold" x-text="namaTerakhir">&nbsp;</span></span><span class="font-semibold underline underline-offset-4">Lanjutkan</span></span></a>
<main id="isi" class="wadah flex-1 md:py-4">
<p role="status"><a x-show="tujuan" x-cloak :href="tujuan" x-text="labelTujuan" class="tombol tombol-biru mt-5 w-full md:w-auto"></a><span x-show="salah" x-cloak class="my-7 block" x-text="pesan"></span></p>
<ul x-ref="daftar" class="md:grid md:grid-cols-2 md:gap-x-12 xl:grid-cols-3">
@foreach($daftar as $s)
<x-baris-surah :surah="$s" />
@endforeach
</ul>
</main>
</div>
</x-tata-letak>
