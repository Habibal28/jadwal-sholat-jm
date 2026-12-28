<x-tata-letak judul="Tentang Jadwal Salat Jawa Timur" deskripsi="Sumber data jadwal salat dan imsakiyah Jawa Timur, serta cara melaporkan kesalahan." :kanonik="route('tentang')">
<x-kepala judul="Tentang" />
<main id="isi" class="prosa mx-auto w-full max-w-190 px-5 py-6 md:px-6 md:py-10">
<p>Situs ini menampilkan jadwal salat dan imsakiyah untuk 38 kabupaten dan kota di Jawa Timur{{ config('quran.aktif') ? ', serta Alquran 30 juz' : '' }}. Tidak perlu mendaftar, dan tidak ada nama atau alamat IP yang disimpan.</p>
<h2>Sumber jadwal</h2>
<p>Jadwal diambil dari <a href="https://api.myquran.com">API myQuran</a>, yang menyatakan bersumber dari Bimas Islam Kementerian Agama RI. Situs ini bukan situs resmi Kementerian Agama.</p>
<p>Jadwal di masjid setempat bisa sedikit berbeda. Kalau ragu, ikuti masjid terdekat atau <a href="https://bimasislam.kemenag.go.id/jadwalshalat">jadwal resmi Bimas Islam</a>.</p>
@if(config('quran.aktif'))
<h2>Teks dan terjemahan Alquran</h2>
<p>Teks Arab memakai Mushaf Standar Indonesia dari Lajnah Pentashihan Mushaf Al-Qur'an, Kementerian Agama RI, melalui <a href="https://github.com/risan/quran-json">risan/quran-json</a> (<a href="https://creativecommons.org/licenses/by-sa/4.0/deed.id">CC BY-SA 4.0</a>). Teksnya disalin tanpa diubah.</p>
@if(config('quran.terjemahan'))
<p>Terjemahan diterbitkan Kementerian Agama RI dan diambil dari <a href="https://quranenc.com/en/browse/indonesian_affairs">QuranEnc.com</a>, versi {{ config('quran.versi_arti') }}, tanpa diubah.</p>
@endif
<p>Nama surah dan artinya diambil dari <a href="https://equran.id">equran.id</a>. Huruf Arab memakai font LPMQ Isep Misbah dari Lajnah Pentashihan Mushaf Al-Qur'an.</p>
@endif
<h2>Pengingat</h2>
<p>Tombol "Ingatkan saya" mengunduh berkas kalender berisi lima waktu salat untuk 30 hari. Buka berkas itu dengan aplikasi kalender di perangkat. Unduh lagi setelah 30 hari.</p>
<h2>Pasang di layar utama dan mode offline</h2>
<p>Di Chrome Android, buka menu lalu pilih "Instal aplikasi" atau "Tambahkan ke layar utama". Di iPhone, buka dengan Safari, ketuk Bagikan, lalu "Tambah ke Layar Utama".</p>
<p>Tanpa internet, yang bisa dibuka adalah jadwal kota terakhir{{ config('quran.aktif') ? ' dan surah yang pernah dibuka' : '' }}. Buka sekali saat ada internet supaya tersimpan.</p>
<h2>Yang disimpan di perangkat</h2>
<p>Kota yang terakhir dipilih{{ config('quran.aktif') ? ', ayat yang ditandai, ukuran huruf Arab, dan pilihan menampilkan arti' : '' }}. Ada juga tanggal kunjungan terakhir, untuk statistik di bawah. Semuanya hanya ada di perangkat ini.</p>
<h2>Statistik pengunjung</h2>
<p>Situs ini menghitung halaman yang dibuka, lamanya, jenis layar, situs asal{{ config('quran.aktif') ? ', dan jumlah ayat yang dibaca' : '' }}. Hitungannya disimpan di server situs ini tanpa nama, alamat IP, atau cookie, dan tidak dibagikan ke pihak lain.</p>
<h2>Melaporkan kesalahan</h2>
@if(config('quran.aktif'))<p>Kalau ada ayat yang tampil keliru, sebutkan nama surah dan nomor ayatnya.</p>@endif
@if(config('situs.kontak'))
<p>Kalau ada jam yang tidak sesuai, kirim nama kota, tanggal, dan waktunya ke <a href="mailto:{{ config('situs.kontak') }}">{{ config('situs.kontak') }}</a>.</p>
@else
<p>Kalau ada jam yang tidak sesuai, kirim nama kota, tanggal, dan waktunya lewat redaksi{{ config('situs.situs_utama') ? '' : ' situs ini' }} @if(config('situs.situs_utama'))<a href="{{ config('situs.situs_utama') }}">Jatim Mandiri</a>@endif.</p>
@endif
</main>
</x-tata-letak>
