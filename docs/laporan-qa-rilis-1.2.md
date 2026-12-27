# Laporan QA rilis 1.2 (pasang di layar utama dan offline)

28 Desember 2026. Diuji di Windows 11, Chrome, PHP 8.3.30, versi produksi di Apache 2.4 lokal.

**Hasil: tidak ada temuan kritis atau tinggi yang terbuka.** Rilis ini memuat halaman Alquran, jadi ikut ditahan sampai LPMQ menjawab.

| Pemeriksaan | Hasil |
|---|---|
| `php artisan test` | 78 lulus |
| `npm test` | 14 lulus |
| `npm run test:browser`, versi produksi | 45 lulus |
| JavaScript / CSS, gzip | 27,3 KB / 7,0 KB (batas 35 / 20) |
| `composer audit`, `npm audit` | Tanpa temuan |

Lighthouse HP:

```text
jadwal/kota-surabaya performance 100, accessibility 100, best-practices 81, seo 100, agentic-browsing 100 LCP 0.6 s
quran/67 performance 99, accessibility 100, best-practices 81, seo 100, agentic-browsing 100 LCP 0.6 s
```

## Offline

Jaringan diputus di tingkat koneksi, bukan hanya lewat mode offline browser.

- [x] P1: Chrome menyatakan web bisa dipasang, tanpa galat manifest
- [x] P2: jadwal kota terakhir tetap benar 40 hari kemudian, termasuk setelah ganti tahun
- [x] P2: surah yang pernah dibuka tampil lengkap dengan font Arab. Yang belum pernah dibuka memberi pesan
- [x] P3: jaringan selalu didahulukan. Kalau macet 5 detik, simpanan ditampilkan
- [x] P3: rilis baru menghapus simpanan lama, dan surah yang pernah dibuka diambil ulang
- [x] 404 tidak pernah disimpan
- [x] `PWA=false` mencabut mode offline dari perangkat pengunjung
- [ ] **Belum diuji:** memasang di HP Android dan iPhone asli, Safari, Firefox

## Batas yang perlu diketahui

- Harus dibuka sekali saat ada internet. Kunjungan yang ditutup sebelum halaman selesai dimuat mungkin belum tersimpan.
- Jadwal kota lain di laptop bisa tampil sebagai garis saat offline.
- Butuh HTTPS. Tanpa HTTPS, situs tetap jalan tapi mode offline tidak aktif.
- iPhone bisa menghapus simpanan situs yang lama tidak dibuka.
