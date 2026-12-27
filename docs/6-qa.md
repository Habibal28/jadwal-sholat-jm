# 6. QA

Dijalankan penuh sebelum setiap rilis. Salin daftar ini ke `docs/laporan-qa-rilis-N.md`, lalu isi hasilnya beserta buktinya. Yang belum bisa diuji ditulis "belum diuji", bukan "lulus".

## Otomatis

- [ ] `php artisan test` lulus
- [ ] Uji JavaScript lulus, termasuk waktu yang dibekukan di PRD bagian 8
- [ ] `npm run build` lulus dan ukuran berkas di bawah batas PRD bagian 7
- [ ] `composer audit` dan `npm audit --omit=dev` tanpa temuan tinggi
- [ ] Lighthouse HP memenuhi batas PRD bagian 7

## Data

- [ ] 38 kota, 365 hari untuk 2027
- [ ] 5 kota acak pada 3 tanggal acak sama dengan API sumber
- [ ] **Pemilik:** 3 kota dicocokkan dengan situs resmi Bimas Islam Kemenag
- [ ] Rilis 2: 6.236 ayat sama persis dengan sumber, laporan perbandingan Tanzil ada

## Tampilan

- [ ] Lebar 360, 390, 768, 1.024, 1.280, dan 1.920 px tanpa geser samping
- [ ] Enam suasana di HP dan laptop dibandingkan dengan gambar di `docs/desain/`
- [ ] Teks diperbesar 200% tetap terbaca
- [ ] PDF satu halaman dan terbaca saat dicetak hitam putih

## Fungsi

- [ ] Ganti kota, tombol Kembali, dan muat ulang menampilkan kota yang benar
- [ ] Berkas `.ics` terbuka di Google Calendar dan kalender iPhone dengan jam WIB yang benar
- [ ] Tautan WhatsApp berisi teks yang benar
- [ ] Tanpa JavaScript, jadwal dan daftar kota tetap bisa dibaca
- [ ] Offline sesuai PRD (rilis 2)
- [ ] Semua keadaan khusus di `3-wireframe.md`

## Aksesibilitas

- [ ] Semua fungsi bisa dipakai dengan keyboard
- [ ] Pembaca layar menyebut nama salat, jam, dan sisa waktu. Hitung mundur tidak dibacakan setiap menit
- [ ] Kontras tiap suasana diperiksa

## Perangkat

- [ ] Chrome Android, Safari iPhone, Chrome dan Firefox laptop

Emulator boleh dipakai, tapi tulis bahwa itu emulator. Pengujian di HP asli dikerjakan pemilik.

## Tingkat temuan

| Tingkat | Contoh | Boleh rilis? |
|---|---|---|
| Kritis | Jam salah, teks ayat berubah, halaman tidak terbuka | Tidak |
| Tinggi | Ganti kota gagal, teks tidak terbaca | Tidak |
| Sedang | Susunan bergeser di satu ukuran layar | Ya, dicatat |
| Ringan | Jarak kurang rapi | Ya, dicatat |
