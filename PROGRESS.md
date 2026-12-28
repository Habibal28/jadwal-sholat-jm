# Kemajuan

| Langkah | Status | Bukti |
|---|---|---|
| D1. Fondasi | Selesai | Laravel 13, `php artisan test` dan `npm run build` lulus |
| D2. Design system | Selesai | `/komponen` (hanya lokal) |
| D3. Data | Selesai | `tests/Feature/DataTest.php` |
| D4. Jadwal | Selesai | `tests/fixtures/waktu.json`, `tests/browser/uji.mjs` |
| D5. Imsakiyah | Selesai | 38 PDF di `public/pdf/imsakiyah` |
| D6. Siap tayang | Selesai | `docs/DEPLOY.md`, Lighthouse |
| QA 1.0 | Selesai, kecuali bagian pemilik | `docs/laporan-qa-rilis-1.0.md` |
| Release 1.0 | Digantikan 1.3 | `rilis/rilis-1.0.zip` tidak perlu diunggah |
| D7. Alquran | Selesai di branch `rilis-1.1-alquran` | `tests/Feature/QuranDataTest.php`, `QuranHalamanTest.php` |
| QA 1.1 | Selesai, dengan catatan | `docs/laporan-qa-rilis-1.1.md` |
| Release 1.1 | **Ditahan** | Menunggu jawaban LPMQ. Paket unggah belum dibuat |
| D8. PWA | Selesai di branch `rilis-1.2-pwa` | uji `pwa:` di `tests/browser/uji.mjs` |
| QA 1.2 | Selesai, kecuali HP asli | `docs/laporan-qa-rilis-1.2.md` |
| Release 1.2 | **Ditahan** | Memuat 1.1, jadi menunggu LPMQ. Paket unggah belum dibuat |
| Rilis 1.3: tampilan baru dan statistik | Selesai di branch `rilis-1.3-tampilan` | `docs/laporan-qa-rilis-1.3.md`, gambar di `docs/desain/1.3/` |
| Release 1.3 | **Tayang 28 Desember 2026**, dipasang pemilik | `rilis/rilis-1.3.zip`, Alquran disembunyikan. Alamat `salat.jatimmandiri.id`. Alquran tertutup, server memakai `git pull` |
| Plugin WordPress 1.0.0 | Terpasang di jatimmandiri.id, 28 Desember 2026 | `wordpress/jadwal-salat-jm`, `tests/wordpress/`. Widget di Top Sidebar Beranda, di bawah logo, kota awal Surabaya. Diperiksa di beranda asli lewat Chrome ukuran laptop dan HP; HP asli belum |

## Hal terbuka

1. **Tanyakan ke LPMQ sebelum 1.1 tayang:** apakah situs web wajib bertanda tashih, dan bolehkah terjemahan Kemenag dipakai di situs beriklan. Daftar pertanyaan ada di `reports/Sumber data Alquran pengganti.md`.
2. Subdomain: `salat.jatimmandiri.id` (dari pemilik, 28 Desember 2026). Hosting dan PHP 8.3 belum dipastikan.
3. `KONTAK_EMAIL` kosong. Halaman Tentang sementara mengarahkan laporan ke situs Jatim Mandiri.
4. Dua tanda di teks Arab (U+06D5 dan U+06D4) sudah tampil benar dengan font LPMQ. Pencocokan 1:7, 2:141, dan 2:255 dengan mushaf cetak tetap disarankan. Lihat `docs/laporan-perbandingan-tanzil.md`.
5. Ketentuan equran.id tidak mengatur penyimpanan lokal. Dari sana hanya diambil nama surah dan artinya.
6. `STATISTIK_SANDI` perlu diisi pemilik di `.env` server.

7. **Uji `pwa:` tidak stabil di komputer ini** saat memori menipis (sisa 2,2 GB): gagal bergantian di `tersimpan ...`, batas 15 detik. Tiap uji pernah lulus, dan pada 28 Desember 2026 satu putaran penuh (50 uji) lulus. Ulangi saat komputer longgar.

## Keputusan teknis

- **Font Arab diganti ke LPMQ Isep Misbah** atas persetujuan pemilik, 28 Desember 2026. Scheherazade New di design system menampilkan tanda di 93 ayat mirip huruf ha. Asal, hash, dan dasar pemakaian ada di `resources/fonts/ASAL.md`.
- **Widget WordPress berupa plugin**, bukan iframe, karena situs salat menolak iframe. WordPress menyimpan data 40 hari supaya tetap jalan saat VPS mati. Setelah sidang isbat, `JSJM_RAMADAN` ikut disesuaikan; ujinya gagal kalau berbeda dengan `config/ramadan.php`.
- **`public/build` ikut Git**, supaya server cukup `git pull` tanpa Node. Jalankan `npm run build` sebelum commit kalau CSS, JavaScript, atau Blade berubah.
- **Tampilan 1.3 mengganti sebagian desain tahap 4 atas permintaan pemilik**, 28 Desember 2026. Tambahannya: aksen emas, font judul Marcellus, motif bintang delapan, gunung, dan matahari yang bergerak sesuai jadwal kota. Token tetap di `resources/css/tokens.css`.
- **Statistik dibuat sendiri**, bukan Google Analytics. Pihak ketiga dilarang di proyek ini, dan alat umum tidak bisa membedakan ayat yang dibaca dari yang digulir.
- **Data statistik berupa berkas harian** di `storage/app/statistik`, karena proyek ini tanpa database.
- **`ALQURAN=false` menyembunyikan seluruh bagian Alquran**, supaya tampilan baru tidak ikut tertahan LPMQ.
- **Service worker ditulis sendiri**, tanpa Workbox. Disajikan Laravel di `/sw.js`, supaya versinya ikut berubah saat aset atau saklar terjemahan berubah.
- **Branch 1.2 dibuat dari 1.1**, karena P2 menyimpan surah. Kalau 1.1 lama tertahan, mode offline untuk jadwal saja bisa dipisah ke 1.0.
- **`PWA=false` ditambahkan** sebagai saklar darurat. Menghapus `/sw.js` dari server tidak mencabutnya dari HP pengunjung.
- **Uji browser lain memblokir service worker**, karena permintaan yang lewat sana tidak bisa dicegat Playwright.
- **Sumber Alquran diganti atas persetujuan pemilik**, 28 Desember 2026: teks Arab `kemenag` dari risan/quran-json, terjemahan `indonesian_affairs` v1.0.1 dari QuranEnc.
- **Sumber dikunci SHA-256** di `config/quran.php`, salinan mentahnya di `tests/sumber-quran`. Impor berhenti kalau isinya berubah.
- **Nama surah dari equran.id**, bukan dari gambar desain. Daftar di desain berasal dari paket usang, memakai ejaan Inggris, dan ada salah ketiknya.
- **Teks tidak pernah dinormalisasi Unicode.** Normalisasi mengubah urutan harakat.
- **Catatan kaki terjemahan** disimpan di bawah tombol "Catatan", karena QuranEnc mensyaratkan isi tidak diubah.
- **`scroll-padding` bawah jangan dipakai.** Tombol di bilah bawah jadi ikut menggulir halaman.

- **Tanpa grup `web`:** tidak ada session dan cookie, jadi halaman aman di-cache.
- **`@alpinejs/csp`:** supaya CSP tidak memerlukan `unsafe-eval`. Skrip di `<head>` diizinkan lewat hash.
- **Pengingat `.ics` dibuat server** di `/jadwal/{kota}/pengingat.ics`, karena berkas dari server lebih andal di iPhone daripada berkas buatan JavaScript.
- **Setelah Isya, baris Subuh menjadi "Subuh besok"** dengan jam besok, supaya tidak menampilkan jam yang sudah lewat.
- **"Magrib di kota lain" dan imsakiyah berdampingan** di laptop sampai bagian bacaan Alquran hadir di rilis 1.1.
- **Lebar 576 sampai 1.023 px memakai gambar langit laptop yang digeser**, supaya menara tidak menabrak jam.
- **Ganti kota di imsakiyah memuat halaman baru.** Tanpa muat ulang hanya di halaman jadwal, sesuai J6.
- **`playwright-core`** ditambahkan untuk uji browser. Memakai Chrome yang terpasang dan tidak ikut ke produksi.
- Folder `data/` dari paket dipindah ke `resources/data` dan `public/data`, supaya hanya ada satu salinan.
