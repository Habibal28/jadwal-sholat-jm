# Perbandingan teks Arab dengan Tanzil

28 Desember 2026. Teks yang dipakai adalah Mushaf Standar Indonesia (`kemenag` di risan/quran-json). Pembandingnya teks Uthmani Tanzil, diambil dari salinan di risan/quran-json, bukan langsung dari tanzil.net. Tidak ada data yang diubah.

Harakat, tanda waqaf, dan bentuk hamzah dibuang dulu, karena gaya penulisan keduanya berbeda.

| Hasil | Ayat |
|---|---|
| Rangka huruf sama persis | 4.855 |
| Hanya berbeda spasi | 3 |
| Hanya berbeda penulisan huruf panjang (alif, wau, ya) | 1.376 |
| Berbeda selain itu | 2 |
| **Jumlah** | **6.236** |

Dua ayat yang tersisa:

- **10:96:** akhir satu kata ditulis dengan ta marbutah di Mushaf Standar Indonesia, dan ta biasa di Tanzil.
- **72:16:** dua kata ditulis terpisah di Mushaf Standar Indonesia, dan disambung di Tanzil.

Keduanya tampak seperti perbedaan gaya tulis, tapi perlu dipastikan orang yang ahli.

**Batas pemeriksaan ini:** harakat tidak dibandingkan, dan kesalahan pada huruf panjang tidak akan ketahuan. Ini bukan pengganti pentashihan.

## Tanda khusus, sudah tampil benar

Sejak 28 Desember 2026 halaman Alquran memakai font LPMQ Isep Misbah. Sebelumnya Scheherazade New, yang tidak punya bentuk khusus Mushaf Standar Indonesia.

- **U+06D5** di 93 ayat, misalnya 1:7 dan 2:255. Dulu mirip huruf ha, sekarang tampil seperti angka 5 kecil.
- **U+06D4** di 29 ayat, semuanya di akhir juz, misalnya 2:141. Dulu garis pendek, sekarang tulisan kecil penanda juz.

Mencocokkan 1:7, 2:141, dan 2:255 dengan mushaf cetak terbitan Kemenag tetap disarankan.

## Perbandingan dengan situs lain, 28 Desember 2026

Spasi dan urutan penyimpanan harakat disamakan dulu. Harakat dan tanda waqaf ikut dibandingkan.

| Situs | Ayat | Sama | Berbeda |
|---|---|---|---|
| equran.id | 6.236 | 6.235 | 11:19, letak satu harakat. Teks kita cocok dengan Tanzil |
| litequran.net (13 surah) | 1.000 | 996 | 2:177, 10:81, 10:82, 11:91: tanda baca atau urutannya |
| quran.nu.or.id (13 surah) | 1.000 | 966 | 34 ayat, hampir semuanya tanda baca. Huruf berbeda hanya di 10:25 dan 18:31 |

equran.id dan LiteQuran menyebut Kemenag sebagai sumber, jadi kecocokan ini bukan pemeriksaan yang berdiri sendiri.

Mengulang: `node tests/alat/banding-tanzil.cjs tests/sumber-quran/arab.json tanzil.json`
