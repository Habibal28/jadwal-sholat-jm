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

## Tanda yang perlu dilihat pemilik

- **U+06D5** di 93 ayat, misalnya 1:7 dan 2:255. Selalu berdiri sendiri dan diikuti tanda waqaf. Di font Scheherazade New bentuknya mirip huruf ha.
- **U+06D4** di 29 ayat, semuanya di akhir juz, misalnya 2:141. Tampil sebagai garis pendek.

Keduanya tanda dari sumber, bukan huruf ayat. Artinya belum dipastikan. Bandingkan dengan mushaf cetak terbitan Kemenag.

Mengulang: `node tests/alat/banding-tanzil.cjs tests/sumber-quran/arab.json tanzil.json`
