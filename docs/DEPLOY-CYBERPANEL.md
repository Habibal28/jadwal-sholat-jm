# Panduan deploy di VPS dengan CyberPanel

Untuk `salat.jatimmandiri.id` memakai `rilis/rilis-1.3.zip`. Situs utama di web hosting tidak disentuh. Panduan ini belum pernah dicoba di VPS sebenarnya, jadi nama menu bisa sedikit berbeda.

Urutannya penting: **SSL dulu, baru mengubah `docRoot`**, supaya pemeriksaan Let's Encrypt tidak gagal.

## 1. DNS

Di tempat DNS `jatimmandiri.id` dikelola, tambah satu record: Type `A`, Name `salat`, isi IP VPS. Jangan mengubah nameserver atau record lain. Tunggu sampai `nslookup salat.jatimmandiri.id` menjawab IP VPS.

## 2. Buat situs di CyberPanel

1. **Websites > Create Website**. Domain: `salat.jatimmandiri.id`, PHP: **8.3**.
2. **SSL > Manage SSL**, pilih situsnya, lalu Issue SSL. Buka `https://salat.jatimmandiri.id` dan pastikan gemboknya sah.

Kalau PHP 8.3 tidak ada di daftar, pasang dulu lewat **Server Status > PHP > Install Extensions** atau perbarui CyberPanel.

## 3. Unggah dan ekstrak

Unggah `rilis-1.3.zip` ke `/home/salat.jatimmandiri.id/` (bukan ke `public_html`), lalu lewat SSH sebagai root:

```bash
cd /home/salat.jatimmandiri.id
mkdir aplikasi && unzip -q rilis-1.3.zip -d aplikasi
cp aplikasi/.env.server.example aplikasi/.env
nano aplikasi/.env
```

Isi `STATISTIK_SANDI` dan `KONTAK_EMAIL`. Biarkan `APP_KEY` kosong dan `ALQURAN=false`.

```bash
PEMILIK=$(stat -c %U public_html)
PHP=/usr/local/lsws/lsphp83/bin/php
echo "$PEMILIK"
chown -R "$PEMILIK:$PEMILIK" aplikasi
chmod 600 aplikasi/.env
cd aplikasi
sudo -u "$PEMILIK" $PHP artisan key:generate --force
sudo -u "$PEMILIK" $PHP artisan optimize
```

`echo` harus menampilkan nama pengguna situs, bukan `root`. Jangan menjalankan `artisan` sebagai root, karena berkas cache jadi tidak bisa ditulis situs.

## 4. Arahkan ke folder public

**Websites > List Websites > Manage > vHost Conf**. Ubah baris pertama:

```text
docRoot                   $VH_ROOT/aplikasi/public
```

Pastikan bagian `rewrite` berisi `enable 1` dan `autoLoadHtaccess 1`. Simpan, lalu:

```bash
systemctl restart lsws
```

OpenLiteSpeed membaca `.htaccess` hanya saat dinyalakan, jadi ulangi perintah ini setiap kali `.htaccess` berubah.

## 5. Periksa

- `http://salat.jatimmandiri.id` pindah sendiri ke `https://`.
- Halaman utama tampil lengkap dengan gambar langit, dan `/jadwal/kota-malang` terbuka.
- `/quran`, `/komponen`, dan `/.env` tidak bisa dibuka (404 atau 403).
- `/statistik` meminta kata sandi, dan kata sandi yang benar diterima.
- Jam 3 kota cocok dengan situs Bimas Islam Kemenag.

## Kalau bermasalah

| Gejala | Penyebab yang paling sering |
|---|---|
| Halaman utama jalan, yang lain 404 | `autoLoadHtaccess` belum 1, atau OpenLiteSpeed belum dinyalakan ulang |
| Galat 500 | Pemilik folder salah. Lihat `aplikasi/storage/logs` |
| `/.env` bisa dibuka | `docRoot` belum ke folder `public`. Betulkan, lalu ganti semua rahasia di `.env` |
| `/statistik` terbuka tanpa kata sandi | `.env` disalin dari `.env.example`. Pakai `.env.server.example` |
| Masih halaman bawaan CyberPanel | `docRoot` belum tersimpan |

OpenLiteSpeed mengabaikan arahan `Header` di `.htaccess`, jadi masa simpan gambar dan skrip memakai bawaan server. Situs tetap berfungsi.

## Memperbarui

Ekstrak rilis baru ke folder lain, misalnya `aplikasi-baru`. Salin `.env` dan `storage/app/statistik` dari folder lama, ulangi `chown` dan `optimize`, ganti `docRoot`, lalu nyalakan ulang OpenLiteSpeed. Folder lama disimpan dulu untuk berjaga-jaga.
