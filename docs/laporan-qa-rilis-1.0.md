# Laporan QA rilis 1.0

28 Desember 2026. Diuji di Windows 11, Chrome, PHP 8.3.30. Versi produksi dijalankan di Apache 2.4 lokal dengan `.htaccess` proyek.

**Hasil: tidak ada temuan kritis atau tinggi yang terbuka. Pemeriksaan pemilik di bagian bawah belum dilakukan.**

## Otomatis

| Pemeriksaan | Hasil |
|---|---|
| `php artisan test` | 53 lulus |
| `npm test` (logika waktu, 4 zona waktu) | 7 lulus |
| `npm run test:browser`, versi produksi | 31 lulus |
| JavaScript / CSS, gzip | 25,5 KB / 6,2 KB (batas 35 / 20) |
| `composer audit`, `npm audit` | Tanpa temuan |
| Lighthouse HP: jadwal, imsakiyah, tentang | Performance 100, Accessibility 100, SEO 100 |
| LCP simulasi | 0,6 detik. Diukur dari komputer sendiri, di hosting akan lebih lambat |

Best Practices bernilai 81 karena satu peringatan API usang dari pustaka Alpine. Tidak berpengaruh ke pengunjung.

## Data

- [x] 38 kota, 365 hari untuk 2027, urutan dan lompatan diperiksa
- [x] 5 kota acak pada 3 tanggal acak: 15 dari 15 sama dengan API sumber
- [ ] **Pemilik:** 3 kota dicocokkan dengan situs resmi Bimas Islam Kemenag

## Tampilan

- [x] 360, 390, 600, 768, 1.024, 1.280, dan 1.920 px tanpa geser samping
- [x] Enam suasana di HP dan laptop dibandingkan dengan desain
- [x] Zoom 200% tanpa geser samping
- [x] 38 PDF satu halaman, hanya memakai hitam dan abu-abu. Belum dicetak di kertas

## Fungsi

- [x] Ganti kota, Kembali, Maju, muat ulang, kota diingat
- [x] Isi `.ics`: 150 pengingat, jam UTC benar
- [ ] **Pemilik:** berkas `.ics` dibuka di Google Calendar dan kalender iPhone
- [x] Teks WhatsApp
- [x] Tanpa JavaScript
- [x] Tahun tanpa data, gagal memuat, offline, penyimpanan ditolak, 404
- [x] `/komponen`, `?suasana=`, dan `/.env` tertutup di produksi

## Aksesibilitas

- [x] Dialog kota dengan keyboard: buka, cari, Esc, fokus kembali
- [x] Hitung mundur tidak dibacakan tiap menit, hanya saat salat berikutnya berganti
- [ ] Belum diuji dengan pembaca layar sungguhan

## Perangkat

- [x] Chrome laptop, dan ukuran HP di Chrome laptop
- [ ] Belum diuji: Firefox, Safari iPhone, Chrome di HP Android asli

## Temuan yang sudah diperbaiki

| Tingkat | Temuan |
|---|---|
| Tinggi | Warna langit sama di semua suasana, dan tulisan tombol hilang saat siang |
| Sedang | Menara jembatan menabrak jam di lebar tablet |
| Sedang | Jadwal kota yang dibuka menunggu data kota lain |
| Ringan | PDF mencantumkan alamat `localhost` |
