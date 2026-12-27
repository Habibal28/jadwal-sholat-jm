<x-tata-letak judul="Alquran 30 Juz: Daftar 114 Surah" deskripsi="Baca Alquran 114 surah dengan Mushaf Standar Indonesia{{ config('quran.terjemahan') ? ' dan terjemahan Kementerian Agama' : '' }}. Ringan, tanpa iklan, dan tanpa mendaftar." :kanonik="route('quran')" menu="quran" arab>
<div x-data="daftarSurah" class="flex flex-1 flex-col">
<header class="gelap panel">
<div class="wadah pt-6 pb-8 md:pt-5 md:pb-12">
<div class="flex items-center justify-between"><h1 class="judul text-[36px]/10 md:text-[52px]/15">Alquran</h1><x-menu posisi="atas" aktif="quran" /></div>
<p lang="ar" dir="rtl" class="nama-arab mt-3 text-center text-[34px] leading-[1.9]! text-emas-muda md:-mt-2 md:text-[54px]">{{ app(\App\Quran\Quran::class)->basmalah(2) }}</p>
<div class="mx-auto mt-4 grid gap-4 md:max-w-220 md:grid-cols-2 md:items-end">
<form class="perlu-js" role="search" @submit.prevent="buka">
<label for="cari-surah" class="block text-sm/5 text-emas-muda">Cari surah atau nomor ayat</label>
<input id="cari-surah" type="search" autocomplete="off" enterkeyhint="go" placeholder="Contoh: Al-Mulk atau 67:1" x-model="cari" @input="saring" class="mt-1.5 h-13 w-full rounded-2xl bg-white px-4 text-navy ring-1 ring-emas">
</form>
<a href="/quran" :href="urlTerakhir" class="terakhir px-4 py-2.5"><span class="flex items-center justify-between gap-3"><span><span class="block text-sm/5 text-emas-muda">Terakhir dibaca</span><span class="judul block text-xl/6.5" x-text="namaTerakhir">&nbsp;</span></span><span class="font-semibold underline decoration-emas underline-offset-4">Lanjutkan</span></span></a>
</div>
</div>
</header>
<main id="isi" class="flex-1 bg-kertas"><div class="wadah py-5 md:py-10">
<p role="status"><a x-show="tujuan" x-cloak :href="tujuan" x-text="labelTujuan" class="tombol tombol-biru mb-5 w-full md:w-auto"></a><span x-show="salah" x-cloak class="mb-5 block" x-text="pesan"></span></p>
<ul x-ref="daftar" class="grid gap-3 md:grid-cols-2 md:gap-4 xl:grid-cols-3">
@foreach($daftar as $s)
<x-baris-surah :surah="$s" />
@endforeach
</ul>
</div></main>
</div>
</x-tata-letak>
