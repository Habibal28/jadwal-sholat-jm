# 7. Release

Deploy selalu dilakukan atau disetujui pemilik.

| Rilis | Isi | Target |
|---|---|---|
| 1.0 | Jadwal, imsakiyah, PDF | 15 Januari 2027 |
| 1.1 | Alquran | Sebelum Ramadan |
| 1.2 | PWA dan offline | Setelah 1.1 stabil |

## Sebelum rilis

- [ ] Laporan QA selesai, tanpa temuan kritis atau tinggi
- [ ] Pemilik sudah mencoba di HP sendiri dan menyetujui
- [ ] Hosting: PHP 8.3 aktif, folder publik mengarah ke `public/`
- [ ] Subdomain dan HTTPS aktif
- [ ] `.env` produksi: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` benar, `APP_KEY` dibuat di server
- [ ] `/tentang` memuat sumber dan lisensi

## Langkah

1. Beri tag versi, misalnya `v1.0.0`.
2. Bangun di komputer: `composer install --no-dev --optimize-autoloader` dan `npm run build`.
3. Cadangkan versi yang sedang tayang.
4. Unggah tanpa `node_modules`, `tests`, `docs`, dan `.env` lokal.
5. Di server: `php artisan optimize`. Kalau tidak ada SSH, ikuti cara lain di `docs/DEPLOY.md`.

## Setelah rilis

- [ ] Buka 3 kota dan cocokkan jamnya
- [ ] `/komponen` dan `?suasana=` tidak aktif
- [ ] Daftarkan sitemap ke Google Search Console
- [ ] Pasang tautan dari situs utama
- [ ] Periksa log galat setelah 1 jam dan 1 hari

## Kalau bermasalah

Kembalikan cadangan versi sebelumnya, lalu perbaiki di komputer. Jangan memperbaiki langsung di server. Setelah sidang isbat, perbarui `config/ramadan.php`, buat ulang PDF, lalu rilis sebagai versi kecil.
