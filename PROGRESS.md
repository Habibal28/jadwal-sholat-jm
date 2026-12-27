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
| Release 1.0 | **Menunggu pemilik** | Hosting, subdomain, dan persetujuan tayang |
| D7. Alquran | Belum mulai | Lihat hal terbuka |
| D8. PWA | Belum mulai | |

## Hal terbuka

1. **Sumber Alquran perlu diputuskan sebelum D7.** `quran-json@3.1.2` yang disebut PRD ditandai usang oleh pembuatnya: "Ships translations without redistribution rights and is unmaintained", dengan anjuran pindah ke https://quran-json.risan.workers.dev/. Paketnya sudah dilepas.
2. Hosting dan nama subdomain belum dipastikan.
3. `KONTAK_EMAIL` kosong. Halaman Tentang sementara mengarahkan laporan ke situs Jatim Mandiri.

## Keputusan teknis

- **Tanpa grup `web`:** tidak ada session dan cookie, jadi halaman aman di-cache.
- **`@alpinejs/csp`:** supaya CSP tidak memerlukan `unsafe-eval`. Skrip di `<head>` diizinkan lewat hash.
- **Pengingat `.ics` dibuat server** di `/jadwal/{kota}/pengingat.ics`, karena berkas dari server lebih andal di iPhone daripada berkas buatan JavaScript.
- **Setelah Isya, baris Subuh menjadi "Subuh besok"** dengan jam besok, supaya tidak menampilkan jam yang sudah lewat.
- **"Magrib di kota lain" dan imsakiyah berdampingan** di laptop sampai bagian bacaan Alquran hadir di rilis 1.1.
- **Lebar 576 sampai 1.023 px memakai gambar langit laptop yang digeser**, supaya menara tidak menabrak jam.
- **Ganti kota di imsakiyah memuat halaman baru.** Tanpa muat ulang hanya di halaman jadwal, sesuai J6.
- **`playwright-core`** ditambahkan untuk uji browser. Memakai Chrome yang terpasang dan tidak ikut ke produksi.
- Folder `data/` dari paket dipindah ke `resources/data` dan `public/data`, supaya hanya ada satu salinan.
