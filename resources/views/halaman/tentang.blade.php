<x-tata-letak judul="Tentang Jadwal Salat Jawa Timur" deskripsi="Sumber data jadwal salat dan imsakiyah Jawa Timur, serta cara melaporkan kesalahan." :kanonik="route('tentang')">
<x-kepala judul="Tentang" />
<main id="isi" class="prosa mx-auto w-full max-w-190 px-5 py-6 md:px-6 md:py-10">
<p>Situs ini menampilkan jadwal salat dan imsakiyah untuk 38 kabupaten dan kota di Jawa Timur. Tidak perlu mendaftar, dan tidak ada data pribadi yang dikumpulkan.</p>
<h2>Sumber jadwal</h2>
<p>Jadwal diambil dari <a href="https://api.myquran.com">API myQuran</a>, yang menyatakan bersumber dari Bimas Islam Kementerian Agama RI. Situs ini bukan situs resmi Kementerian Agama.</p>
<p>Jadwal di masjid setempat bisa sedikit berbeda. Kalau ragu, ikuti masjid terdekat atau <a href="https://bimasislam.kemenag.go.id/jadwalshalat">jadwal resmi Bimas Islam</a>.</p>
<h2>Pengingat</h2>
<p>Tombol "Ingatkan saya" mengunduh berkas kalender berisi lima waktu salat untuk 30 hari. Buka berkas itu dengan aplikasi kalender di perangkat. Unduh lagi setelah 30 hari.</p>
<h2>Yang disimpan di perangkat</h2>
<p>Hanya kota yang terakhir dipilih, supaya langsung tampil saat situs dibuka lagi.</p>
<h2>Melaporkan kesalahan</h2>
@if(config('situs.kontak'))
<p>Kalau ada jam yang tidak sesuai, kirim nama kota, tanggal, dan waktunya ke <a href="mailto:{{ config('situs.kontak') }}">{{ config('situs.kontak') }}</a>.</p>
@else
<p>Kalau ada jam yang tidak sesuai, kirim nama kota, tanggal, dan waktunya lewat redaksi{{ config('situs.situs_utama') ? '' : ' situs ini' }} @if(config('situs.situs_utama'))<a href="{{ config('situs.situs_utama') }}">Jatim Mandiri</a>@endif.</p>
@endif
</main>
</x-tata-letak>
