# Ganti quran-json lama dengan dua sumber

**Pakai teks Arab `kemenag` (Mushaf Standar Indonesia) dari repo GitHub risan/quran-json, dan terjemahan `indonesian_affairs` v1.0.1 langsung dari QuranEnc.** Impor keduanya sekali, simpan sebagai JSON per surah, lalu periksa versinya secara berkala. Teks `kemenag` dipilih karena aturan tashih mengacu pada Mushaf Standar Indonesia, dan karena basmalahnya tidak menempel di ayat 1. Terjemahan `indonesian_affairs` dipilih karena QuranEnc mengizinkan penerbitan ulang secara tertulis dan isinya hampir sama dengan paket lama. Dua hal belum pasti: tidak ditemukan izin langsung dari Kemenag, dan belum jelas apakah situs web wajib bertanda tashih. Tanyakan keduanya secara tertulis ke LPMQ sebelum halaman Alquran tayang. Laporan ini memuat kondisi per 28 Desember 2026 dan bukan nasihat hukum.

| Bagian | URL yang diimpor |
|---|---|
| Teks Arab, per surah | `https://quran-json.risanb.com/text/kemenag/chapters/{1-114}.json` |
| Teks Arab, satu berkas | [text/kemenag/quran.json](https://quran-json.risanb.com/text/kemenag/quran.json) |
| Terjemahan | [indonesian_affairs_v1.0.1-csv.1.csv](https://quranenc.com/downloads/csv/indonesian_affairs_v1.0.1-csv.1.csv) |
| Pemeriksa versi terjemahan | [Daftar edisi Indonesia QuranEnc](https://quranenc.com/api/v1/translations/list/id) |

"Uji langsung" di laporan ini berarti berkasnya diunduh lalu dihitung dengan skrip. Uji itu memeriksa kelengkapan dan kesamaan data, bukan ketepatan bacaan.

## Paket lama dihentikan karena masalah hak terjemahan

Pembuat `quran-json` menandai semua versinya usang dengan alasan "Ships translations without redistribution rights and is unmaintained" ([npm](https://registry.npmjs.org/quran-json)). Yang tidak dirawat adalah paket npm-nya. **Repo GitHub-nya aktif lagi**: datanya dirombak pada 1 Oktober 2026 dan commit terakhirnya 27 Desember 2026 ([GitHub](https://github.com/risan/quran-json/commits)).

Pesan npm menunjuk ke alamat `workers.dev`, sedangkan README sekarang memakai `quran-json.risanb.com` ([README](https://github.com/risan/quran-json)). Pakai alamat kedua. Dari jaringan Indonesia yang dipakai saat riset, alamat `workers.dev` tidak terbuka lewat DNS biasa.

## Teks `kemenag` paling cocok untuk situs Indonesia

Ketiga catatan riset berbeda pendapat soal teks Arab. Catatan API dan catatan lisensi memilih Tanzil karena izinnya paling jelas. Catatan repo menilai `qpc-hafs` paling mirip paket lama. Catatan lisensi juga memperingatkan bahwa Tanzil bukan Mushaf Standar Indonesia. Bagi situs Indonesia yang mungkin perlu tashih, peringatan itu yang paling menentukan.

| Skrip di risan | Asal | Tanda waqaf | Basmalah di ayat 1 | Dasar pemakaian | Penilaian |
|---|---|---|---|---|---|
| **`kemenag`** | Mushaf Standar Indonesia, data situs Kemenag | 4.641 ayat | Tidak menempel | PMA 44/2016 Pasal 8 | **Pilihan utama** |
| `qpc-hafs` | King Fahd Complex lewat Quranpedia | 2.611 ayat | Tidak menempel | Ketentuan Quranpedia | Cadangan teknis |
| `uthmani` | Tanzil | Tidak ada | Menempel di 112 surah | Izin tertulis Tanzil | Pembanding |

Angka dalam tabel berasal dari uji langsung atas berkas [`kemenag`](https://quran-json.risanb.com/text/kemenag/quran.json), [`qpc-hafs`](https://quran-json.risanb.com/text/qpc-hafs/quran.json), dan [`uthmani`](https://quran-json.risanb.com/text/uthmani/quran.json). Ketiganya memuat 114 surah dan 6.236 ayat tanpa ayat kosong.

**Fakta yang mendukung `kemenag`:** penerbitan mushaf harus mengacu pada Mushaf Standar Indonesia, dan teks mushaf dinyatakan tidak memiliki hak cipta ([PMA 44/2016, Pasal 4 dan 8](https://www.peraturan.go.id/files/bn1605-2016.pdf)). README risan juga menyarankan skrip ini untuk Indonesia ([README](https://github.com/risan/quran-json)).

**Kelemahannya:** status "granted" di repo adalah penilaian pengelolanya, bukan surat izin Kemenag. Pasal 8 ayat (2) juga menyebut keterangan seperti tanda baca sebagai hak penerbit. Selain itu, pengelola mengoreksi spasi pada 33 ayat tanpa mengubah hurufnya ([log koreksi](https://quran-json.risanb.com/meta/qa.json)). Jadi berkas ini tidak persis sama dengan data asal Kemenag.

Tanzil tetap pilihan terbaik bila izin tertulis lebih penting daripada kesesuaian dengan standar Indonesia. Teksnya boleh dipakai di situs apa pun, asalkan tidak diubah, sumbernya disebut, dan ada tautan ke tanzil.net ([Tanzil](https://tanzil.net/docs/text_license)).

## `indonesian_affairs` lebih tepat daripada `indonesian_sabiq`

Catatan lisensi memilih Sabiq karena izinnya tidak menyangkut hak Kemenag. Dua catatan lain memilih `indonesian_affairs`. Syarat QuranEnc sama untuk keduanya, jadi perbedaannya ada pada asal teks.

| Pertimbangan | `indonesian_affairs` v1.0.1 | `indonesian_sabiq` v1.1.3 |
|---|---|---|
| Penerbit menurut [QuranEnc](https://quranenc.com/api/v1/translations/list/id) | Kementerian Agama RI | Sabiq Company |
| Keterangan tambahan | Dikembangkan di bawah supervisi Rowwad | Sama |
| Beda kata dari paket lama | 514 ayat | Tidak diuji |
| Kejelasan hak | Tidak ditemukan bukti Kemenag memberi hak ke QuranEnc | Lebih sederhana: diterbitkan Sabiq sendiri |
| Format | Bersih | Setiap ayat diawali nomor, misalnya "2. " |

**`indonesian_affairs` menang karena kesinambungan isi dan kaitannya dengan Kemenag.** Lingkup pentashihan LPMQ mencakup terjemahan Kemenag ([PMA 44/2016, Pasal 1](https://www.peraturan.go.id/files/bn1605-2016.pdf)). Dari situ dapat disimpulkan, tetapi belum dipastikan, bahwa terjemahan Sabiq lebih sulit dibawa ke proses tashih. Pilih Sabiq bila LPMQ keberatan terjemahannya dipakai atau bila Anda ingin menghindari pertanyaan hak Kemenag. Kedua edisi berbeda kata di 1.815 ayat (uji langsung), jadi jangan dicampur.

Jangan menyebut `indonesian_affairs` sebagai "Terjemahan Kemenag 2019". Kata-katanya berbeda di 5.842 ayat dari salinan data situs Kemenag tahun 2025, dan QuranEnc tidak menyebut tahun edisinya. Edisi 2019 sengaja tidak disertakan risan karena "no grant" ([situs risan](https://quran-json.risanb.com/)).

Hindari juga `indonesian_complex`. Risan menyebut penerbitnya King Fahd Complex, sedangkan deskripsi QuranEnc menyebut Kemenag.

## Sumber lain kalah di lisensi atau perawatan

| Sumber | Alasan tidak dipilih |
|---|---|
| API Quran.com / Quran Foundation | API lama usang sejak [1 Desember 2026](https://api-docs.quran.foundation/docs/quickstart/migration/). Ketentuannya melarang simpanan lebih dari [1 minggu tanpa sinkronisasi](https://api-docs.quran.foundation/legal/developer-terms/) |
| alquran.cloud | Teks Arab boleh disimpan, tetapi [hak terjemahan tetap pada penerjemah](https://alquran.cloud/terms-and-conditions). `id.indonesian` sama isinya dengan berkas Tanzil |
| Terjemahan Tanzil | [Hanya untuk nonkomersial](https://tanzil.net/trans/), jadi berisiko untuk situs beriklan |
| equran.id | Sumbernya disebut Kemenag, tetapi [ketentuannya](https://equran.id/terms) tidak mengatur penyimpanan lokal atau iklan |
| api.myquran.com v3 | Sumber teks dan ketentuan Alqurannya [tidak ditemukan](https://api.myquran.com/) |
| [fawazahmed0/quran-api](https://github.com/fawazahmed0/quran-api) | Aktif, tetapi edisi QuranEnc-nya masih v1.0.0 dan mutu tiap edisi beragam |
| [gadingnst](https://github.com/gadingnst/quran-api), [rioastamal](https://github.com/rioastamal/quran-json), [penggguna](https://github.com/penggguna/QuranJSON), [semarketir](https://github.com/semarketir/quranjson) | Data lengkap, tetapi izin terjemahannya tidak didokumentasikan. Commit terakhir antara 2021 dan Juli 2025 |

Lisensi MIT pada sebuah repo tidak otomatis memberi hak atas terjemahan milik pihak lain di dalamnya.

## Atribusi wajib, dan iklan perlu dijauhkan

**QuranEnc** mengizinkan unduhan dan penerbitan ulang dengan syarat: isi tidak diubah, penerbit dan QuranEnc.com disebut, nomor versi dicantumkan, catatan perbaikan dilaporkan, versi selalu diperbarui, dan tidak ada iklan yang tidak pantas saat terjemahan tampil ([ketentuan QuranEnc](https://quranenc.com/en/home/api)). Risan mencatat syarat ketujuh, yaitu mempertahankan informasi transkrip ([indeks terjemahan](https://quran-json.risanb.com/translations/index.json)). Simpan blok informasi di awal CSV agar syarat itu ikut terpenuhi.

QuranEnc tidak membahas pemakaian komersial dan tidak menjelaskan arti iklan "tidak pantas". **Pilihan paling aman adalah tidak memasang iklan sama sekali di halaman Alquran.** Ini mengurangi risiko, tetapi tidak menghapusnya, karena UU Hak Cipta mengartikan penggunaan komersial secara luas ([UU 28/2014, Pasal 1 angka 24](https://jdih.kemenkeu.go.id/download/0751e9af-b7ce-4d05-87e0-6bd95b373ea7/28TAHUN2014UU.pdf)).

Untuk terjemahan Kemenag ada dasar tambahan. Pasal 43 huruf b mengecualikan penggandaan karya pemerintah dari pelanggaran, kecuali karya itu dinyatakan dilindungi ([UU 28/2014](https://jdih.kemenkeu.go.id/download/0751e9af-b7ce-4d05-87e0-6bd95b373ea7/28TAHUN2014UU.pdf)). Belum dapat dipastikan apakah pernyataan semacam itu ada pada terjemahan ini.

Dataset risan berlisensi CC BY-SA 4.0, sementara setiap sumber tetap membawa syaratnya sendiri ([LICENSE](https://raw.githubusercontent.com/risan/quran-json/HEAD/LICENSE.txt)). Lisensi itu tidak melarang pemakaian komersial. Cantumkan kredit berikut di halaman Tentang:

> Teks Arab: Mushaf Standar Indonesia, Lajnah Pentashihan Mushaf Al-Qur'an, Kementerian Agama RI, melalui risan/quran-json (CC BY-SA 4.0). Terjemahan: Kementerian Agama RI, melalui QuranEnc.com, versi 1.0.1.

Jangan menulis "sudah ditashih" atau memasang logo Kemenag hanya karena datanya berasal dari sana.

## Enam jebakan saat migrasi

1. **Struktur berkas berubah.** Teks dan terjemahan kini terpisah. Gabungkan berdasarkan nomor surah dan ayat. Di `quran.json`, surah tersimpan dalam array yang indeksnya mulai dari 0, jadi pakai field `id`, bukan posisi array.
2. **Penanda catatan kaki tidak seragam.** Ada di 825 ayat. CSV dan API QuranEnc menulis `[5]`, sedangkan SQLite QuranEnc dan salinan risan menulis `5)`. Kata-katanya sama persis di 6.236 ayat (uji langsung). Pakai CSV, lalu tampilkan isi kolom `footnotes`. Jangan hapus penandanya.
3. **Basmalah harus ditambahkan di tampilan.** Pada `kemenag`, basmalah hanya menjadi ayat di surah 1. Ambil teksnya dari 1:1 dan tampilkan di atas surah lain, kecuali surah 9. Kalau beralih ke `uthmani`, cara ini membuat basmalah tampil dua kali.
4. **Nama surah Indonesia tidak tersedia.** [`chapters.json`](https://quran-json.risanb.com/chapters.json) hanya memuat nama Arab, transliterasi Inggris, dan arti Inggris. Siapkan daftar 114 nama sendiri.
5. **Kunci salinan sumbernya.** Belum ada tag rilis untuk data baru; tag terakhir masih `v3.1.2` ([tag repo](https://github.com/risan/quran-json/tags)). Simpan berkas mentah, tanggal unduh, dan SHA-256-nya.
6. **Jangan memakai latin `id-skb` dulu.** Latin itu dibuat mesin dan belum ditinjau pembaca yang ahli ([README](https://github.com/risan/quran-json)).

SHA-256 berkas yang diperiksa pada 28 Desember 2026:

```text
text/kemenag/quran.json
f2ba9ac88f7508bb091cf4ec1593fc4af2a51f554859cf93223abeaf7f3d1d95

indonesian_affairs_v1.0.1-csv.1.csv
2128f33fe41e683af4abe78090f0e35b5283514260896c7f1ba9eefe0b31a80d
```

Uji impor minimal: 114 surah, 6.236 ayat, tidak ada teks kosong, dan teks hasil impor sama byte demi byte dengan berkas sumber. Teks Arab hanya boleh dipindahkan oleh skrip.

Soal font, paket `@fontsource/scheherazade-new` 6.0.0 yang sudah ada di proyek memuat semua karakter dari ketiga skrip (uji langsung pada berkas Arab ketebalan 400). Posisi harakat dan tanda waqaf di layar tetap perlu diperiksa dengan mata. Font ini berlisensi [SIL OFL](https://software.sil.org/scheherazade/).

## Status tashih harus ditanyakan ke LPMQ

**Yang tertulis di aturan:** definisi mushaf mencakup media digital, termasuk yang hanya memuat sebagian ayat. Mushaf yang diterbitkan atau diedarkan di Indonesia wajib memiliki Surat Tanda Tashih atau Surat Izin Edar ([PMA 44/2016, Pasal 1 dan 2](https://www.peraturan.go.id/files/bn1605-2016.pdf)). Sanksi dalam peraturan itu bersifat administratif.

**Yang belum jelas:** situs web tidak disebut secara khusus, dan pengelola situs belum tentu termasuk "Penerbit" menurut peraturan itu. Tidak ditemukan contoh situs web yang bertanda tashih atau dikenai sanksi. Dibaca apa adanya, aturannya dapat mencakup situs Anda, tetapi kepastiannya ada pada LPMQ.

Memakai teks `kemenag` **tidak membuat situs otomatis tertashih**. Manfaatnya hanya memperkecil kemungkinan naskah ditolak karena tidak mengikuti standar.

Bila perlu mengajukan, pemohonnya harus berupa badan seperti perusahaan penerbitan, PT perorangan, lembaga pemerintah, atau yayasan. Tarifnya Rp1.000.000 per surat, ditambah Rp500.000 per materi tambahan ([standar layanan LPMQ](https://tashih.kemenag.go.id/info-layanan-pentashihan/read/standar-pelayanan-permohonan-surat-tanda-tashih)). Untuk Arab dan terjemahan, perkiraannya Rp1.500.000; ini hitungan dari pola tarif, bukan penawaran LPMQ. Suratnya berlaku 2 tahun. Lama prosesnya berbeda antar-sumber: standar layanan menyebut 22 hari kerja untuk naskah awal dengan terjemahan, sedangkan [FAQ](https://tashih.kemenag.go.id/faq) menyebut maksimal 45 hari kerja.

Kirim empat pertanyaan ke lajnah@kemenag.go.id atau WhatsApp 0811-1997-125:

1. Apakah situs web yang menampilkan 30 juz wajib memiliki tanda tashih?
2. Bolehkah terjemahan Kemenag dimuat di situs yang beriklan di halaman lain?
3. Edisi dan kalimat atribusi apa yang harus dipakai?
4. Adakah berkas digital resmi Mushaf Standar Indonesia untuk pengembang?

## Yang belum terverifikasi

- **Ketepatan teks Arab.** Belum ada ahli yang membandingkan berkas `kemenag` dengan mushaf cetak. Kesamaannya dengan satu salinan lain, selain 33 ayat yang berbeda, hanya menunjukkan bahwa keduanya konsisten.
- **Data asal Kemenag.** Host yang dicatat risan sebagai sumber menjawab 403 saat diuji, jadi salinannya tidak dapat dicocokkan langsung.
- **Hak QuranEnc atas terjemahan Kemenag.** Dokumennya tidak ditemukan. Tahun edisinya juga tidak disebut.
- **Perubahan UU Hak Cipta.** Revisi ditargetkan selesai [17 Desember 2026](https://www.gebrak.id/2026/10/ruu-hak-cipta-dibahas-usai-reses-ada-aturan-baru-untuk-musik-jurnalistik-hingga-ai.html), tetapi hasil akhirnya tidak ditemukan.
- **Isi KMA 889/2022** tentang Mushaf Standar, yang dirujuk LPMQ, belum terbaca.

## Kesimpulan

Pekerjaan teknis tidak perlu menunggu jawaban LPMQ. Buat importir yang membaca nama sumber dari konfigurasi, supaya `kemenag` atau `indonesian_affairs` dapat diganti tanpa mengubah halaman. Sediakan juga saklar untuk mematikan terjemahan.

Yang sebaiknya menunggu adalah penayangan. Bila LPMQ memberi berkas resmi, pakai berkas itu dan jadikan salinan risan sebagai pembanding.
