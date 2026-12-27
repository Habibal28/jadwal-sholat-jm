@php
use App\Jadwal\{Imsakiyah, Waktu};
$b = $hitungan['berikut'];
$ada = $hitungan['ada'];
$tahunKosong = substr($ada ? $hitungan['besok'] : $hitungan['tanggal'], 0, 4);
$url = route('jadwal', $kota['slug']);
@endphp
<x-tata-letak :judul="'Jadwal Salat '.$kota['nama'].' Hari Ini'" :deskripsi="'Jadwal salat '.$kota['nama'].' hari ini: Subuh, Zuhur, Asar, Magrib, dan Isya, lengkap dengan hitung mundur ke salat berikutnya. Bersumber dari Bimas Islam Kemenag.'" :kanonik="$url" :awal="$awal" menu="jadwal">
<div x-data="jadwal" @ganti-kota.window="pilih" class="flex flex-1 flex-col">
<header class="langit-bidang">
<x-langit />
<div class="relative mx-auto flex h-full max-w-302 flex-col px-5 pt-2.5 pb-3.5 md:block md:px-6 md:pt-5 md:pb-30">
<div class="flex items-center justify-between gap-4">
<x-pilih-kota dasar="/jadwal/" :terpilih="$kota['slug']" :nama="$kota['nama']" />
<span class="text-[15px] md:hidden" x-text="tanggalPendek">{{ Waktu::pendek($hitungan['tanggal']) }}</span>
<x-menu posisi="atas" aktif="jadwal" />
</div>
<p class="mt-8.5 hidden text-lg/6.5 md:block" x-text="tanggalPanjang">{{ Waktu::panjang($hitungan['tanggal']) }}</p>
<h1 class="mt-2.5 text-[27px]/8.5 font-bold tracking-[-.02em] md:mt-1 md:text-[44px]/13"><span class="sr-only">Jadwal salat <span x-text="nama">{{ $kota['nama'] }}</span>. </span><span x-text="judul">{{ $b ? $b['nama'].' '.$b['sisa'] : "Jadwal tahun $tahunKosong belum tersedia." }}</span></h1>
<p class="mt-1 -ml-[3px] text-[92px]/22 font-bold tracking-[-.04em] md:mt-2 md:-ml-1 md:text-[124px]/29" x-text="jam">{{ $b ? Waktu::titik($b['jam']) : '' }}</p>
<div class="mt-auto flex gap-2.5 md:mt-5" :hidden="!h.ada" @if(! $ada) hidden @endif>
<x-tombol varian="langit" class="flex-1 px-0! md:flex-none md:px-5.5!" :href="route('pengingat', $kota['slug'])" ::href="ics" download>Ingatkan saya</x-tombol>
<x-tombol varian="langit-garis" class="flex-1 px-0! md:flex-none md:px-5.5!" :href="$ada ? Waktu::pesanWhatsApp($kota['nama'], $hitungan, $url) : '#'" ::href="wa" target="_blank" rel="noopener">Kirim ke WhatsApp</x-tombol>
</div>
</div>
</header>
<p class="sr-only" role="status" x-text="pengumuman"></p>
<div role="alert"><x-pita jenis="gagal" x-show="gagal" x-cloak><span>Jadwal belum bisa dimuat. Periksa koneksi, lalu coba lagi.</span><button type="button" class="min-h-11 cursor-pointer font-bold underline underline-offset-4" @click="cobaLagi">Coba lagi</button></x-pita></div>
<x-pita jenis="offline" x-show="luring" x-cloak>Sedang offline. Menampilkan jadwal yang tersimpan.</x-pita>
<main id="isi" class="mx-auto w-full max-w-302 md:px-6 md:pt-6 md:pb-8">
<ul aria-label="Jadwal hari ini" class="p-2 md:-mx-5 md:grid md:grid-cols-3 md:gap-2 md:p-0 lg:grid-cols-6" :hidden="!h.ada" @if(! $ada) hidden @endif>
@foreach($ada ? $hitungan['baris'] : array_fill(0, 6, ['nama' => '', 'jam' => '', 'keadaan' => 'nanti']) as $i => $baris)
<x-waktu-salat :nama="$baris['nama']" :jam="Waktu::titik($baris['jam'])" :keadaan="$baris['keadaan']" :indeks="$i" />
@endforeach
</ul>
<div class="mt-10 hidden gap-x-18 gap-y-10 md:grid md:grid-cols-2">
<section class="lanjut-baca row-span-2" x-data="lanjutBaca" x-show="ada" x-cloak>
<h2 class="text-2xl/7.5 font-bold" x-text="judul"></h2>
<p lang="ar" dir="rtl" class="arab mt-3.5" x-text="arab"></p>
<p class="mt-3 max-w-[62ch] text-[17px]/6.75 text-teks" x-show="arti" x-text="arti"></p>
<x-tombol varian="biru" class="mt-4.5" href="/quran" ::href="url">Buka surah</x-tombol>
</section>
<section :hidden="!adaBerikut" @if(! $b) hidden @endif>
<h2 class="mb-2.5 text-2xl/7.5 font-bold" x-text="judulLain">{{ $b['nama'] ?? 'Jadwal' }} di kota lain</h2>
<ul>
@foreach($lain as $i => $l)
<li class="flex h-13 items-center justify-between border-b border-garis text-lg"><span x-text="lain[{{ $i }}].nama">{{ $l['nama'] }}</span><span class="font-semibold" x-text="lain[{{ $i }}].jam">{{ $l['jam'] ? Waktu::titik($l['jam']) : '–' }}</span></li>
@endforeach
</ul>
</section>
<section>
<h2 class="text-2xl/7.5 font-bold">{{ Imsakiyah::judul() }}</h2>
<p class="mt-3 text-redup">{{ config('ramadan.sudah_pasti') ? 'Mulai' : 'Diperkirakan mulai' }} {{ Waktu::tanggalBulan(config('ramadan.mulai')) }} {{ Imsakiyah::tahun() }}.</p>
<x-tombol varian="biru" class="mt-4" :href="route('imsakiyah', $kota['slug'])" ::href="urlImsakiyah">Lihat jadwal 30 hari</x-tombol>
</section>
</div>
</main>
</div>
</x-tata-letak>
