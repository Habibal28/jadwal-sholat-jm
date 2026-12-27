# Laporan QA rilis 1.1 (Alquran)

28 Desember 2026. Diuji di Windows 11, Chrome, PHP 8.3.30, versi produksi di Apache 2.4 lokal.

**Hasil: tidak ada temuan kritis atau tinggi yang terbuka. Belum boleh tayang** sampai LPMQ menjawab soal tashih dan izin terjemahan.

## Otomatis

| Pemeriksaan | Hasil |
|---|---|
| `php artisan test` | 74 lulus |
| `npm test` | 13 lulus |
| `npm run test:browser`, versi produksi | 38 lulus |
| JavaScript / CSS, gzip | 27,1 KB / 7,0 KB (batas 35 / 20) |
| `composer audit`, `npm audit` | Tanpa temuan |
| Lighthouse HP, `/quran/67` dan `/quran/2` | Performance 100 dan 99, Accessibility 100, SEO 100 |
| Lighthouse HP, `/quran` | Performance 99, **Accessibility 96**, SEO 100 |

Nilai 96 belum memenuhi batas PRD (100). Pada tinggi layar simulasi, satu baris surah kebetulan setengah tertutup menu bawah. Pada layar 390 x 844 nilainya 100. Baris itu tetap bisa digulir, dan fokus keyboard tidak tertutup (ada ujinya).

## Data

- [x] 114 surah, 6.236 ayat. Teks Arab, arti, dan catatan sama persis dengan berkas sumber
- [x] Teks Arab di 114 halaman jadi juga sama persis dengan sumber
- [x] Perbandingan dengan Tanzil: `docs/laporan-perbandingan-tanzil.md`
- [ ] **Belum diuji:** ketepatan terhadap mushaf cetak

## Fungsi

- [x] Cari nama dengan berbagai ejaan, nomor surah, `67:3`, dan pesan kalau tidak ditemukan
- [x] Tandai, Lanjutkan, dan "Lanjut baca" di jadwal laptop
- [x] Arti dan ukuran huruf diingat. Ayat yang dibaca tidak bergeser
- [x] `QURAN_TERJEMAHAN=false` menghapus arti di semua halaman dan JSON
- [x] Tanpa JavaScript, penyimpanan ditolak, penanda rusak, 404
- [x] Tanpa geser samping di 360 sampai 1.920 px, dan pada huruf 200%
- [ ] Belum diuji: HP asli, Safari, Firefox, pembaca layar

## Temuan yang sudah diperbaiki

| Tingkat | Temuan |
|---|---|
| Sedang | Posisi baca bergeser saat arti disembunyikan |
| Sedang | Al-Baqarah berat digambar (Performance 91) |
