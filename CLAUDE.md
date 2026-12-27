# Panduan proyek

Web jadwal salat, imsakiyah, dan Alquran Jawa Timur.

## Alur proyek

Brainstorming > PRD > Wireframe > Design system > Development > QA > Release

Tahap 1 sampai 4 sudah ditulis: `docs/1-brainstorming.md`, `PRD.md`, `docs/3-wireframe.md`, `docs/4-design-system.md`, dan gambar di `docs/desain/`. Tugasmu tahap 5 sampai 7. Jangan membuka lagi keputusan tahap 1 sampai 4. Kalau menemukan masalah di sana, catat dan laporkan.

## Cara kerja

- Kerjakan langkah D1 sampai D8 di `PRD.md` bagian 8 secara berurutan, tanpa menunggu persetujuan antarlangkah.
- Bangun komponen dulu (D2), baru halaman. Halaman tidak boleh membuat gaya sendiri.
- Jalankan QA di akhir tiap rilis. Temuan kritis dan tinggi diperbaiki dulu, lalu QA diulang.
- Siapkan paket rilis, lalu serahkan ke pemilik. Sambil menunggu, lanjut ke rilis berikutnya di branch terpisah.
- Di tiap langkah: tulis uji dulu, buat kodenya, jalankan semua uji, bandingkan tampilan dengan desain, commit, lalu perbarui `PROGRESS.md`.
- Kalau ada pilihan teknis yang tidak diatur PRD, ambil yang paling sederhana dan catat alasannya di `PROGRESS.md`.
- Sebuah langkah baru boleh ditandai selesai kalau syarat selesainya terbukti lewat hasil perintah. Uji yang gagal ditulis apa adanya.

## Berhenti dan tanya pemilik kalau

- Perlu kata sandi, kunci, akses hosting, atau DNS.
- Perlu deploy, `git push`, atau mengubah apa pun di luar folder ini.
- Kebutuhan di PRD saling bertentangan, atau tidak mungkin dipenuhi.

Kerjakan dulu bagian lain yang tidak terhalang.

## Larangan

- Jangan mengetik, memperbaiki, atau membuat teks Arab dan terjemahannya. Salin dari sumber lewat skrip.
- Jangan mengubah jam salat secara manual, dan jangan mengisi data yang hilang dengan perkiraan.
- Jangan menambah React, Vue, Livewire, jQuery, database, atau CDN pihak ketiga.
- Jangan melonggarkan atau melewati uji supaya lulus.

## Teknis

- Kemajuan dan hal terbuka ada di `PROGRESS.md`. Baca dulu sebelum melanjutkan.
- Laravel 13, PHP 8.3, Blade, Alpine.js 3, Tailwind CSS 4, Vite, Pest.
- Semua hitungan waktu memakai WIB. Logika waktu ada di satu modul JavaScript murni yang bisa diuji tanpa browser.
- Teks antarmuka berbahasa Indonesia.

## Perintah

```bash
composer install && npm install
npm run dev
php artisan serve
php artisan test
npm test
php artisan serve --port=8123   # lalu, di terminal lain:
npm run test:browser
npm run build
php artisan jadwal:impor 2028
php artisan imsakiyah:pdf
php artisan quran:impor --cek   # adakah versi terjemahan baru
```
