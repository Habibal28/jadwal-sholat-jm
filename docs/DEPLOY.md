# Panduan deploy

Untuk shared hosting (cPanel) dengan PHP 8.3. Kalau memakai VPS dengan CyberPanel, ikuti `docs/DEPLOY-CYBERPANEL.md`. Server tidak perlu Node, database, Redis, atau cron.

## 1. Bangun di komputer

Kerjakan di salinan folder supaya alat pengembangan di folder kerja tidak ikut terhapus.

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
```

Isi `APP_URL` di `.env` dengan alamat asli dulu, lalu jalankan `php artisan imsakiyah:pdf` supaya alamat situs tercetak di PDF.

## 2. Unggah

Unggah semuanya **kecuali** `node_modules`, `tests`, `docs`, `.git`, `.env`, dan `public/hot`.

Letakkan proyek **di luar** `public_html`, lalu arahkan *Document Root* subdomain ke folder `public`. Jangan arahkan ke folder proyek, karena `.env` bisa terbaca orang.

## 3. Atur di server

Salin `.env.server.example` menjadi `.env`, lalu isi:

```text
APP_URL=https://salat.jatimmandiri.id
STATISTIK_SANDI=kata sandi buatanmu sendiri
KONTAK_EMAIL=alamat email untuk laporan kesalahan
```

Biarkan `ALQURAN=false` sampai LPMQ menjawab. Jangan memakai `.env.example`, karena isinya untuk komputer lokal: pesan galat dan halaman statistik akan terbuka untuk umum.

Dengan SSH atau Terminal cPanel:

```bash
php artisan key:generate
php artisan optimize
```

Tanpa SSH: jalankan `php artisan key:generate --show` di komputer, tempel hasilnya ke `APP_KEY` di server, lalu lewati `optimize`. Situs tetap jalan, hanya sedikit lebih lambat. Jangan mengunggah isi `bootstrap/cache` dari komputer, karena menyimpan alamat folder komputer.

Folder `storage` dan `bootstrap/cache` harus bisa ditulis (izin 755 atau 775).

Nyalakan SSL untuk subdomain, lalu aktifkan "Force HTTPS Redirect" di menu Domains cPanel.

## 4. Periksa

- `http://salat.jatimmandiri.id` harus pindah sendiri ke `https://`.
- Buka 3 kota dan cocokkan jamnya dengan situs Bimas Islam Kemenag.
- `/komponen` harus 404, dan `/jadwal/kota-surabaya?suasana=siang` tidak mengubah langit.
- `/.env` tidak boleh bisa dibuka.
- `/quran` harus 404 selama Alquran disembunyikan.
- `/statistik` harus meminta kata sandi.

## Terjemahan Alquran

Untuk mematikannya, tulis `QURAN_TERJEMAHAN=false` di `.env` server, lalu jalankan `php artisan optimize` lagi.

## Mode offline

Hanya aktif lewat HTTPS. Kalau bermasalah, tulis `PWA=false` di `.env`, lalu `php artisan optimize`. Mode offline akan tercabut saat pengunjung membuka situs lagi. Jangan sekadar menghapus berkasnya.

## Statistik

Buka `/statistik`, isi nama pengguna apa saja dan kata sandi dari `STATISTIK_SANDI`. Datanya ada di `storage/app/statistik`, satu berkas per hari. **Jangan menimpa atau menghapus folder itu saat unggah ulang**, dan salin sesekali sebagai cadangan.

Coba kata sandi yang salah setelah tayang. Kalau kata sandi yang benar ditolak terus, hosting tidak meneruskan header `Authorization` ke PHP.

## Memperbarui

Setiap kali unggah ulang, jalankan `php artisan optimize` lagi. Setelah sidang isbat: ubah `config/ramadan.php`, jalankan `php artisan imsakiyah:pdf`, unggah `config/ramadan.php` dan `public/pdf`, lalu `php artisan optimize`.
