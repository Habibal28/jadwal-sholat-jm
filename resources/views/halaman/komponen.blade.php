<x-tata-letak judul="Komponen" deskripsi="Hanya untuk pengembangan." robots="noindex" :awal="['kota' => 'kota-surabaya', 'dasar' => '/jadwal/', 'ingat' => true]">
<x-kepala judul="Komponen" />
<main id="isi" class="wadah space-y-10 py-8">
<section><h2 class="mb-3 text-2xl font-bold">Tombol</h2>
@foreach(['utama', 'biru', 'kuning', 'garis'] as $v)<div class="mb-3 flex flex-wrap gap-3"><x-tombol :varian="$v">{{ ucfirst($v) }}</x-tombol><x-tombol :varian="$v" memuat>Memuat</x-tombol><x-tombol :varian="$v" nonaktif>Nonaktif</x-tombol></div>@endforeach
</section>
<section><h2 class="mb-3 text-2xl font-bold">Pilih kota</h2><x-pilih-kota dasar="/jadwal/" terpilih="kota-surabaya" nama="Kota Surabaya" tombol /></section>
<section><h2 class="mb-3 text-2xl font-bold">Waktu salat</h2><ul class="md:grid md:grid-cols-3"><x-waktu-salat nama="Asar" jam="15.00" keadaan="lewat" /><x-waktu-salat nama="Magrib" jam="17.50" keadaan="berikut" /><x-waktu-salat nama="Isya" jam="19.06" /></ul></section>
<section><h2 class="mb-3 text-2xl font-bold">Pita</h2><x-pita>Perkiraan</x-pita><x-pita jenis="gagal">Gagal</x-pita><x-pita jenis="offline">Offline</x-pita></section>
<section><h2 class="mb-3 text-2xl font-bold">Langit</h2>
@foreach(['malam', 'fajar', 'terbit', 'siang', 'sore', 'petang'] as $s)<div data-suasana="{{ $s }}" class="langit-bidang mb-4"><x-langit /><p class="relative p-6 text-4xl font-bold">{{ ucfirst($s) }}</p><div class="relative flex gap-3 px-6"><x-tombol varian="langit">Satu</x-tombol><x-tombol varian="langit-garis">Dua</x-tombol></div></div>@endforeach
</section>
<section><h2 class="mb-3 text-2xl font-bold">Tabel imsakiyah</h2><x-tabel-imsakiyah :tabel="array_slice(app(\App\Jadwal\Imsakiyah::class)->tabel('kota-surabaya'), 0, 3, true)" nama="contoh" /></section>
<section><h2 class="mb-3 text-2xl font-bold">Baris surah</h2><ul><x-baris-surah :surah="app(\App\Quran\Quran::class)->daftar()[67]" /></ul></section>
<section><h2 class="mb-3 text-2xl font-bold">Ayat</h2>@php($a = app(\App\Quran\Quran::class)->ayat(1))<x-ayat :nomor="1" :isi="$a[0]" /><x-ayat :nomor="4" :isi="$a[3]" ditandai /><x-ayat :nomor="5" :isi="['arti' => null] + $a[4]" /></section>
</main>
</x-tata-letak>
