# 3. Wireframe

Status layar:

- **Disetujui**: sudah ada desain visualnya di `docs/desain/`. Desain itu yang diikuti.
- **Baru**: baru ada susunannya di sini. Bangun memakai komponen di `4-design-system.md`, tanpa gaya baru.

| Layar | HP | Laptop |
|---|---|---|
| Jadwal | Disetujui | Disetujui |
| Imsakiyah | Disetujui | Baru |
| Daftar surah | Disetujui | Baru |
| Baca surah | Disetujui | Baru |
| Pilih kota, Tentang, 404, keadaan khusus | Baru | Baru |

## Alur utama

```text
Buka web -> Jadwal kota terakhir -+-> Ganti kota -> Jadwal kota baru
                                  +-> Ingatkan saya -> unduh .ics
                                  +-> Kirim ke WhatsApp
                                  +-> Imsakiyah -> Unduh PDF
                                  +-> Alquran -> Baca surah -> Tandai
```

## Pilih kota

HP: lembar dari bawah, tinggi 85% layar. Laptop: dialog lebar 480 px di tengah.

```text
+--------------------------------+
| Pilih kota                 [X] |
| Cari kota atau kabupaten       |
| [ Contoh: Malang             ] |
|--------------------------------|
| Kota Surabaya          Dipilih |
| Kabupaten Bangkalan            |
| Kabupaten Banyuwangi           |
| ...                            |
+--------------------------------+
```

- Fokus masuk ke kotak pencarian, kembali ke tombol asal saat ditutup. Tombol Esc menutup.
- Tidak ditemukan: "Kota tidak ditemukan. Baru tersedia untuk Jawa Timur."

## Imsakiyah di laptop

```text
+--------------------------------------------------------------+
| Kota Surabaya v                  Jadwal  Alquran  Imsakiyah  |  navy
| Imsakiyah Ramadan 1448 H                       [Unduh PDF]   |
+--------------------------------------------------------------+
| Perkiraan awal puasa 8 Februari. Tanggal pasti menunggu ...  |
|--------------------------------------------------------------|
| Tanggal       Imsak  Subuh  Zuhur  Asar  Magrib  Isya        |
| 1  Sen 8 Feb  04.03  04.13  11.47  15.02  17.58  19.09       |
+--------------------------------------------------------------+
```

Lebar isi maksimal 960 px. Kepala tabel tetap terlihat saat digulir.

## PDF imsakiyah (A4 tegak, satu halaman)

```text
+----------------------------------------------+
| [ruang logo]   Imsakiyah Ramadan 1448 H      |
|                Kota Surabaya, 2027           |
| Perkiraan ... (hilang setelah sidang isbat)  |
| tabel 30 baris, 7 kolom                      |
| Sumber jadwal, alamat web, ruang nama masjid |
+----------------------------------------------+
```

## Daftar surah di laptop

```text
| Alquran                    [ Cari surah atau nomor ayat ] |
| Terakhir dibaca: Al-Mulk ayat 3               Lanjutkan   |
|-----------------------------------------------------------|
| 1 Al-Fatihah    الفاتحة | 2 Al-Baqarah           البقرة |
| 3 Ali 'Imran            | 4 An-Nisa                      |
```

Dua kolom mulai 768 px, tiga kolom mulai 1200 px. Nama Arab diambil dari data, bukan dari dokumen ini.

## Baca surah di laptop

Satu kolom di tengah, lebar maksimal 760 px. Kendali arti dan ukuran huruf menempel di bawah layar, sama seperti di HP. Di akhir surah ada tautan surah sebelumnya dan berikutnya.

## Tentang

Satu kolom teks: sumber jadwal, sumber teks dan terjemahan Alquran beserta lisensinya, catatan bahwa jadwal masjid setempat bisa sedikit berbeda, dan cara melaporkan kesalahan.

## Keadaan khusus

| Keadaan | Yang tampil |
|---|---|
| Data tahun belum ada | "Jadwal tahun 2028 belum tersedia." Tanpa jam sama sekali |
| Gagal memuat kota | Jadwal lama tetap tampil, dengan pesan "Jadwal belum bisa dimuat. Periksa koneksi, lalu coba lagi." dan tombol "Coba lagi" |
| Offline | Pita tipis "Sedang offline. Menampilkan jadwal yang tersimpan." |
| Belum pernah membaca | Bagian "Terakhir dibaca" tidak tampil |
| Penyimpanan perangkat ditolak | Semua tetap jalan, hanya tidak diingat |
| 404 | "Halaman tidak ditemukan", dengan tombol ke jadwal dan daftar kota |
