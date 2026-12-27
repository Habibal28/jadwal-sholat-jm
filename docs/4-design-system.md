# 4. Design system

Semua nilai ada di `docs/desain/tokens.css`. Komponen memakai token, tidak menulis kode warna langsung.

## Prinsip

1. **Langit adalah satu-satunya bagian yang mencolok.** Sisanya putih, navy, dan tenang.
2. **Jam selalu paling mudah ditemukan** di setiap layar.
3. **Halaman Alquran polos**, tanpa gambar atau hiasan di sekitar ayat.

## Huruf

| Peran | HP | Laptop | Tebal |
|---|---|---|---|
| Jam utama | 92/88 | 124/116 | 700 |
| Judul hitung mundur | 27/34 | 44/52 | 700 |
| Judul halaman | 24/28 | 30/36 | 700 |
| Judul bagian | 20/26 | 24/30 | 700 |
| Jam di daftar | 22 | 32/38 | 500, berikutnya 700 |
| Isi | 16/25 | 17/27 | 400 |
| Keterangan | 14/20 | 16/24 | 400 |
| Ayat | 31, jarak baris 2 | 34, jarak baris 2 | 400 |

Ukuran ayat bisa diubah dari 25 sampai 43 px, langkah 3 px. Angka memakai `tabular-nums`.

## Jarak dan ukuran

Kelipatan 4 px. Tepi layar HP 20 px. Lebar isi laptop maksimal 1.160 px. Titik pindah susunan: 768 dan 1.200 px. Tinggi tombol utama 48 px, area sentuh minimal 44 px.

## Komponen Blade

| Komponen | Varian dan keadaan |
|---|---|
| `<x-tombol>` | utama, garis, kuning. Normal, hover, fokus, ditekan, memuat, nonaktif |
| `<x-pilih-kota>` | tertutup, terbuka, mencari, kosong, gagal |
| `<x-langit>` | enam suasana, versi HP dan laptop |
| `<x-waktu-salat>` | sudah lewat, berikutnya, akan datang |
| `<x-menu>` | bawah layar di HP, atas di laptop |
| `<x-pita>` | perkiraan, offline, gagal |
| `<x-baris-surah>` | normal, fokus |
| `<x-ayat>` | dengan arti, tanpa arti, ditandai |
| `<x-tabel-imsakiyah>` | ringkas, lengkap, hari ini |

Halaman `/komponen` menampilkan semuanya, hanya saat `APP_ENV=local`.

## Keterbacaan

Kontras yang sudah dihitung:

| Pasangan | Rasio |
|---|---|
| Sudah lewat di atas putih | 6,1 |
| Teks sorotan di atas sorotan | 8,1 |
| Keterangan di atas putih | 7,5 |
| Teks di tombol kuning | 9,5 |

**Batas penting:** pada suasana fajar dan sore, langit bagian bawah terlalu terang untuk teks putih. Di titik 68% rasionya 4,3 dan 4,7, dan di dekat cakrawala hanya sekitar 2. Teks langsung di atas langit harus berada di 60% bagian atas. Di bawah itu, teks hanya boleh berada di dalam tombol atau di atas warna laut.

Fokus keyboard: garis 3 px berjarak 2 px, navy di latar terang dan putih di latar gelap.

## Gerak

Pergantian suasana memudar 600 ms. Dialog 200 ms. Saat `prefers-reduced-motion` aktif, semuanya langsung berganti.

## Bahasa

Kata kerja yang jelas, huruf besar hanya di awal kalimat, tanpa tanda seru. Nama aksi tetap sama di mana pun: "Ganti kota", "Ingatkan saya", "Kirim ke WhatsApp", "Unduh PDF", "Tandai".
