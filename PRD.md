# PRD: Web Jadwal Salat, Imsakiyah, dan Alquran Jawa Timur

Status: siap dikerjakan. Desain utama sudah disetujui pemilik pada 28 Desember 2026.

Dokumen ini adalah tahap 2 dari 7:

| Tahap | Dokumen | Status |
|---|---|---|
| 1. Brainstorming | `docs/1-brainstorming.md` | Selesai |
| 2. PRD | `PRD.md` | Selesai |
| 3. Wireframe | `docs/3-wireframe.md` | Siap, layar bertanda "Baru" belum dilihat pemilik |
| 4. Design system | `docs/4-design-system.md` | Siap, perlu dibangun jadi komponen |
| 5. Development | Bagian 8 di bawah | Rilis 1.0 selesai, lihat `PROGRESS.md` |
| 6. QA | `docs/6-qa.md` | Diulang tiap rilis |
| 7. Release | `docs/7-release.md` | Diulang tiap rilis |

## 1. Ringkasan

Web ringan yang memberi tahu warga Jawa Timur kapan salat berikutnya, menyediakan imsakiyah Ramadan per kota, dan menjadi tempat membaca Alquran. Dipasang di subdomain Jatim Mandiri, terpisah dari WordPress.

**Kenapa dibuat:** situs utama butuh halaman yang punya alasan dibuka tiap hari dan bisa berjalan hampir tanpa perawatan.

**Tenggat penting:** jadwal salat dan imsakiyah tayang paling lambat 15 Januari 2027. Ramadan diperkirakan mulai sekitar 8 Februari 2027.

### Tujuan

- Pengunjung tahu salat berikutnya dalam satu lirikan, tanpa login dan tanpa menggulir.
- Halaman cepat di HP murah dengan jaringan 4G lemah.
- Tidak ada pekerjaan harian bagi pemilik. Data cukup diimpor setahun sekali.

### Bukan tujuan versi 1

Login, komentar, panel admin, database, iklan, audio murottal, tafsir, notifikasi push, deteksi lokasi, kota di luar Jawa Timur, aplikasi Play Store.

### Yang dianggap gagal meski kodenya jalan

- Jam salat salah, atau menampilkan tanggal kemarin karena cache.
- Teks Arab berubah, terpotong, atau diketik ulang.
- Halaman terasa berat atau berkedip saat ganti kota.

## 2. Teknologi

| Bagian | Pilihan | Alasan |
|---|---|---|
| Backend | Laravel 13, PHP 8.3 | Permintaan pemilik. PHP 8.3 adalah versi minimum Laravel 13 |
| Tampilan | Blade, dirender di server | Isi langsung terlihat dan terbaca Google |
| Interaksi | **Alpine.js 3** lewat Vite | Lihat di bawah |
| CSS | Tailwind CSS 4 lewat Vite | Hanya kelas terpakai yang ikut terkirim |
| Data | Berkas JSON, tanpa database | Data hanya dibaca |
| PDF | `dompdf/dompdf` lewat perintah artisan | Dibuat sekali, lalu disajikan sebagai berkas biasa |
| Uji | Pest | |

### Pendekatan yang dipertimbangkan

1. **Alpine.js (dipilih).** Sekitar 20 KB gzip. Bagian halaman bisa berganti tanpa muat ulang, HTML tetap datang dari server.
2. **React.** Mampu, tapi beberapa kali lebih berat dan perlu lapisan tambahan agar isi terbaca mesin pencari. Berlebihan untuk satu hitung mundur dan pemilih kota.
3. **Livewire.** Rapi di Laravel, tapi setiap interaksi memanggil server. Tidak cocok dengan halaman yang di-cache dan dipakai offline.

## 3. Isi paket ini

| Lokasi | Isi | Pemakaian |
|---|---|---|
| `data/kota.json` | 38 kabupaten/kota: `slug`, `nama`, `id_sumber` | Salin ke `resources/data/kota.json` |
| `data/jadwal/{slug}/{tahun}.json` | Jadwal Desember 2026 dan seluruh 2027 | Salin ke `public/data/jadwal/` |
| `docs/desain/*.dc.html` | Sumber desain yang disetujui: ukuran, warna, teks, dan logika suasana | Acuan, **jangan** dipakai langsung sebagai kode |
| `docs/desain/tokens.css` | Nilai warna, huruf, dan enam suasana langit | Dasar tema Tailwind |
| `docs/desain/*.png` | Tangkapan layar desain | Pembanding hasil |

Bentuk berkas jadwal:

```json
{"kota":"kota-surabaya","tahun":2027,
 "kolom":["imsak","subuh","terbit","dhuha","zuhur","asar","magrib","isya"],
 "jadwal":{"2027-01-01":["03:43","03:53", "..."]}}
```

Asalnya `api.myquran.com/v3`, yang menyatakan bersumber dari Bimas Islam Kemenag. Data sudah diperiksa: 38 kota, 396 hari per kota, urutan waktu benar, dan tidak ada lompatan lebih dari 3 menit antarhari.

**Kalau desain dan data berbeda, data yang benar.** Jam di gambar desain hanyalah contoh.

## 4. Halaman

| URL | Isi |
|---|---|
| `/` | Jadwal kota pilihan terakhir. Bawaan: Kota Surabaya |
| `/jadwal/{kota}` | Jadwal hari ini untuk satu kota |
| `/imsakiyah` dan `/imsakiyah/{kota}` | Tabel Ramadan 30 hari dan unduhan PDF |
| `/quran` | Daftar 114 surah dan pencarian |
| `/quran/{nomor}` | Baca surah, dengan jangkar `#ayat-3` |
| `/tentang` | Sumber data, lisensi, dan cara melaporkan kesalahan |
| `/sitemap.xml`, `/robots.txt` | Untuk mesin pencari |

Kota atau surah yang tidak dikenal menghasilkan 404 dengan tautan kembali ke daftar.

## 5. Kebutuhan

### 5.1 Jadwal salat

- **J1.** Menampilkan nama kota, tanggal, salat berikutnya, jamnya, hitung mundur, dan enam waktu: Subuh, Terbit, Zuhur, Asar, Magrib, Isya.
- **J2.** Hitung mundur dalam jam dan menit, diperbarui tepat saat menit berganti. Di bawah 1 menit tampil "kurang dari 1 menit lagi".
- **J3.** Setelah Subuh, yang dihitung adalah Terbit. Setelah Isya, yang dihitung adalah Subuh **besok** memakai jadwal besok, termasuk saat pergantian bulan dan tahun.
- **J4.** Semua hitungan memakai WIB (UTC+7), bukan zona waktu perangkat.
- **J5.** Saat tab dibuka lagi setelah lama ditinggal, tanggal dan jadwal langsung diperbarui.
- **J6.** Ganti kota tanpa muat ulang: dialog dengan kotak pencarian, memuat `/data/jadwal/{slug}/{tahun}.json`, lalu memperbarui isi, judul, dan URL. Tombol Kembali tetap berfungsi. Tanpa JavaScript, daftar kota tetap berupa tautan biasa.
- **J7.** Kota pilihan disimpan di `localStorage`. Penyimpanan yang gagal tidak boleh merusak halaman.
- **J8.** "Kirim ke WhatsApp" membuka `https://wa.me/?text=` berisi kota, tanggal, enam waktu, dan tautan.
- **J9.** "Ingatkan saya" mengunduh berkas `.ics` berisi lima waktu salat untuk 30 hari ke depan, dengan alarm tepat waktu. Terbit tidak ikut.
- **J10.** Di laptop tampil juga lanjutan bacaan Alquran, waktu salat berikutnya di Banyuwangi, Malang, dan Pacitan, serta tautan imsakiyah. Sebelum rilis 1.1, bagian bacaan dan menu Alquran disembunyikan.
- **J11.** Kalau data tahun itu tidak ada, tampil pesan jelas. Jangan pernah menampilkan jam dari tahun lain.

### 5.2 Langit mengikuti waktu

Satu SVG, dengan warna dan posisi benda langit yang diganti lewat CSS variable. Warnanya ada di `docs/desain/tokens.css`. Bentuk jembatan, matahari, bulan, bintang, dan awan ada di `docs/desain/Main.dc.html` (HP) dan `Desktop.dc.html` (laptop).

| Suasana | Mulai | Selesai |
|---|---|---|
| malam | Isya | Subuh |
| fajar | Subuh | Terbit |
| terbit | Terbit | Terbit + 60 menit |
| siang | Terbit + 60 menit | Asar |
| sore | Asar | Magrib |
| petang | Magrib | Isya |

- **L1.** Suasana dipilih di browser memakai jadwal kota yang tampil. Jangan ditentukan server, karena halaman di-cache.
- **L2.** Skrip kecil di `<head>` memasang suasana sebelum halaman tampil, supaya tidak berkedip.
- **L3.** Warna teks dan tombol ikut berubah. Kontras teks minimal 4,5:1, teks besar 3:1.
- **L4.** Baris abu-abu "Coba suasana" di desain **tidak** ikut dibuat. Untuk pengujian, sediakan `?suasana=siang` hanya saat `APP_ENV=local`.

### 5.3 Imsakiyah

- **I1.** Tabel 30 hari. Di HP: Tanggal, Imsak, Subuh, Magrib. Di laptop dan PDF ditambah Zuhur, Asar, Isya.
- **I2.** Tanggal awal ada di satu tempat, `config/ramadan.php`: `mulai` (`2027-02-08`), `hijriah` (`1448`), `sudah_pasti` (`false`).
- **I3.** Selama `sudah_pasti` bernilai `false`, tampil "Perkiraan awal puasa 8 Februari. Tanggal pasti menunggu sidang isbat." di halaman dan PDF. Tanggal dalam kalimat mengikuti config.
- **I4.** `php artisan imsakiyah:pdf` membuat 38 PDF A4 satu halaman ke `public/pdf/imsakiyah/`. Isinya terbaca saat dicetak hitam putih, dan ada ruang kosong untuk logo masjid.
- **I5.** Saat Ramadan, baris hari ini disorot.

### 5.4 Alquran

- **Q1.** Teks Arab dari risan/quran-json (`text/kemenag`), terjemahan dari QuranEnc (`indonesian_affairs`), dikunci di `config/quran.php` dan dipecah `php artisan quran:impor` menjadi satu berkas per surah. **Teks Arab dilarang diketik, diperbaiki, atau dibuat AI.**
- **Q2.** Uji otomatis: 114 surah, 6.236 ayat, dan teks tiap ayat sama persis byte demi byte dengan sumbernya.
- **Q3.** Bandingkan juga dengan teks Tanzil setelah harakat dan tanda waqaf dibuang, karena gaya penulisan keduanya berbeda. Laporkan perbedaan yang tersisa ke pemilik. Jangan ubah datanya. Kalau Tanzil tidak bisa diunduh, catat sebagai belum diperiksa.
- **Q4.** Basmalah tampil di atas ayat pertama, kecuali surah 1 (sudah menjadi ayat 1) dan surah 9. Teksnya diambil dari surah 1 ayat 1.
- **Q5.** Cari surah berdasarkan nama, tanpa peduli tanda baca, atau nomor. `67:3` langsung membuka ayatnya.
- **Q6.** Sembunyikan/tampilkan arti, dan ukuran huruf Arab. Keduanya diingat di perangkat.
- **Q7.** "Tandai" menyimpan ayat terakhir dibaca, yang muncul di `/quran` dan di halaman jadwal laptop.
- **Q8.** Tautan ke surah sebelumnya dan berikutnya.
- **Q9.** Terjemahan bisa dimatikan lewat `QURAN_TERJEMAHAN=false`. Lihat bagian 9.
- **Q10.** Font Scheherazade New di-host sendiri. `lang="ar" dir="rtl"` wajib ada.

### 5.5 PWA

- **P1.** Bisa dipasang di layar utama.
- **P2.** Offline: jadwal kota terakhir dan surah yang pernah dibuka.
- **P3.** Halaman memakai strategi jaringan dulu, supaya pembaruan jadwal tidak tertahan. Versi cache lama dihapus saat rilis baru.

## 6. Desain

- Susunan layar dan keadaan khusus: `docs/3-wireframe.md`.
- Warna, huruf, ukuran, dan komponen: `docs/4-design-system.md`.
- Gambar yang disetujui: `docs/desain/`.

Satu halaman responsif, bukan situs HP dan laptop terpisah. Istilah yang dipakai: Zuhur, Asar, Magrib, Isya, Alquran, salat. Jam memakai titik (`17.50`). Tidak ada iklan di halaman baca Alquran, juga di masa depan.

## 7. Performa, cache, dan SEO

| Ukuran | Batas |
|---|---|
| JavaScript per halaman | 35 KB gzip |
| CSS | 20 KB gzip |
| Lighthouse HP: Performance | 95 ke atas |
| Lighthouse HP: Accessibility dan SEO | 100 |
| LCP pada simulasi 4G lambat | di bawah 2 detik |

- Halaman publik tidak memakai session atau cookie, supaya bisa di-cache.
- HTML jadwal: `public, max-age=300`. Aset Vite: setahun, `immutable`. JSON jadwal: sehari.
- HTML jadwal menyertakan data hari ini dan besok. Kalau tanggal WIB di browser tidak ada di dalamnya, Alpine mengambil JSON.
- Judul dan deskripsi unik per kota dan surah, misalnya "Jadwal Salat Kota Malang Hari Ini". URL kanonik `/` mengarah ke `/jadwal/kota-surabaya`.
- Header keamanan dasar, termasuk CSP. Alpine memakai build CSP bila diperlukan.

## 8. Development

Tiap rilis melewati development, QA, lalu release. Rilis berikutnya boleh mulai dikerjakan selagi rilis sebelumnya menunggu pemilik.

| Langkah | Isi | Selesai bila |
|---|---|---|
| **Rilis 1.0** | | |
| D1. Fondasi | Laravel 13, Vite, Tailwind, Alpine, Pest, font | `php artisan test` dan `npm run build` lulus |
| D2. Design system | Token, semua komponen, halaman `/komponen` | Semua varian dan keadaan tampil di `/komponen` |
| D3. Data | Salin data, kelas pembaca jadwal, `php artisan jadwal:impor {tahun}` | J11 teruji, impor menolak data tidak lengkap |
| D4. Jadwal | J1 sampai J10, L1 sampai L4 | Uji waktu lulus, tampilan cocok dengan desain |
| D5. Imsakiyah | I1 sampai I5 | 38 PDF jadi, masing-masing satu halaman |
| D6. Siap tayang | SEO, cache, header, `/tentang`, 404, `docs/DEPLOY.md` | Batas bagian 7 tercapai |
| QA dan release 1.0 | `docs/6-qa.md`, `docs/7-release.md` | Laporan QA ada, paket rilis siap diunggah pemilik |
| **Rilis 1.1** | | |
| D7. Alquran | Q1 sampai Q10 | Uji Q2 lulus, laporan Q3 ada |
| QA dan release 1.1 | Sama | Sama |
| **Rilis 1.2** | | |
| D8. PWA | P1 sampai P3 | Mode offline teruji |
| QA dan release 1.2 | Sama | Sama |

**Uji wajib untuk waktu**, dengan jam dibekukan: tepat di setiap waktu salat, 1 menit sebelum dan sesudahnya, 23.59 ke 00.00, 31 Januari malam, 31 Desember malam, dan perangkat berzona waktu WIT.

**`jadwal:impor`** mengambil dari `api.myquran.com/v3` dengan jeda antarpermintaan, memeriksa 38 kota dan jumlah hari, urutan waktu, serta lompatan maksimal 3 menit. Berkas lama hanya diganti kalau semuanya lolos.

## 9. Lisensi dan hal terbuka

| Hal | Keadaan | Yang dilakukan |
|---|---|---|
| risan/quran-json | CC BY-SA 4.0. Menggantikan paket npm yang usang | Sebutkan sumber dan lisensi di `/tentang` |
| Terjemahan Kemenag | Diambil lewat QuranEnc dengan syarat. Izin langsung dari Kemenag belum ada | Pemilik menanyakan. Saklar Q9 disiapkan |
| Tanzil | Boleh dipakai dengan menyebut sumber dan menautkan tanzil.net | Hanya sebagai pembanding |
| Subdomain | Usul: `salat.jatimmandiri.id` | Ambil dari `APP_URL`, jangan ditulis mati |
| Hosting | Belum dipastikan | Anggap shared hosting: tanpa Node, Redis, atau proses latar di server |
| Awal Ramadan | Menunggu sidang isbat | Cukup ubah `config/ramadan.php`, lalu buat ulang PDF |

## 10. Perawatan tahunan

1. November: jalankan `php artisan jadwal:impor 2028`, lalu commit.
2. Setiap 3 bulan: jalankan `php artisan quran:impor --cek`, karena QuranEnc mensyaratkan versi terjemahan selalu terbaru.
3. Sebelum Ramadan: perbarui `config/ramadan.php`, lalu jalankan `php artisan imsakiyah:pdf`.
