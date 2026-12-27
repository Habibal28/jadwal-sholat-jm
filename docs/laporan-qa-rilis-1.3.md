# Laporan QA rilis 1.3 (tampilan baru dan statistik)

28 Desember 2026. Windows 11, Chrome, PHP 8.3, versi produksi di Apache 2.4 lokal.

**Hasil: tidak ada temuan kritis atau tinggi yang terbuka.**

| Pemeriksaan | Hasil |
|---|---|
| `php artisan test` | 111 lulus, termasuk uji situs dengan `ALQURAN=false` |
| `npm test` | 20 lulus |
| `npm run test:browser`, versi produksi | 50 lulus |
| JavaScript / CSS, gzip | 28,4 KB / 8,7 KB (batas 35 / 20) |
| `composer audit`, `npm audit` | Tanpa temuan |

| Lighthouse HP | Performa | Aksesibilitas | SEO |
|---|---|---|---|
| Jadwal | 92, lalu 99, 99, 98 saat diulang | 100 | 100 |
| Daftar surah | 99 | 100 (rilis 1.1: 96) | 100 |
| Al-Baqarah | 100 | 100 | 100 |
| Imsakiyah | 100 | 100 | 100 |

Best Practices 81 di semua halaman karena audit `deprecations`. Nilainya sama dengan rilis 1.2.

## Statistik

- [x] Membaca pelan dihitung pembaca, menggulir cepat tidak
- [x] Berhenti menghitung setelah layar didiamkan semenit
- [x] Kunjungan kedua di hari yang sama tidak menambah pengunjung
- [x] IP, nama peramban, dan cookie tidak tersimpan
- [x] Robot, kiriman dari situs lain, dan isi karangan ditolak
- [x] `/statistik` 401 tanpa kata sandi, dan 404 kalau kata sandi belum diisi
- [ ] **Belum diuji:** HP asli, Safari, Firefox, dan hosting sebenarnya

Batasnya: bacaan offline tidak tercatat, pengunjung yang menghapus data peramban dihitung baru lagi, dan "dibaca" adalah perkiraan dari lamanya ayat berada di layar.
