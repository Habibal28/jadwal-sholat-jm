# API Al-Qur'an untuk situs Indonesia (status 28 Desember 2026)

Metode: GET tanpa autentikasi, User-Agent generik, dijalankan 28-12-2026 (jam lokal; header server masih 27-12 UTC). "Uji langsung" = hasil permintaan sendiri, tautan mengarah ke endpoint yang diuji. Teks Arab tidak disalin; hanya nama field. Tidak ada akun dibuat atau persetujuan dicentang. Ini bukan nasihat hukum.

## Apa yang ditawarkan tiap API saat ini, dan apa kata ketentuannya?

### Takeaway
Hampir semua kandidat hidup. Untuk "impor sekali lalu simpan", yang izinnya tertulis paling jelas adalah **Tanzil** (Arab) dan **QuranEnc** (terjemahan Indonesia). `api.quran.com` v4 masih menjawab tetapi sudah deprecated sejak 1-12-2026, dan ketentuan Quran Foundation melarang salinan statis sekali impor.

### Ringkasan

| Sumber | Auth | Arab | Terjemahan Indonesia | Batas | Simpan lokal permanen? | Iklan/komersial |
|---|---|---|---|---|---|---|
| Tanzil (unduhan) | Tidak; centang persetujuan | Simple/Uthmani, v1.1 | Kemenag (berkas 2010), Quraish Shihab, Jalalayn | - | Arab: ya, verbatim. Terjemahan: non-komersial | Arab: boleh di "any website"; terjemahan: perlu izin bila komersial |
| QuranEnc | Tidak | field `arabic_text` | 3 edisi: affairs, complex, sabiq | Tidak disebut | Ya, bersyarat | Hanya "inappropriate advertisements" yang dilarang |
| alquran.cloud | Tidak | banyak edisi | id.indonesian, id.muntakhab, id.jalalayn | 12/detik (header) | Arab: ya. Terjemahan: hak penerjemah | Terjemahan: tak ada izin umum |
| Quran Foundation | OAuth2 | beberapa skrip | ID 33, 134, 141 (dilihat di API lama) | <300/menit/IP | Tidak statis; Content Sync tiap <=7 hari | Iklan boleh bersyarat |
| equran.id v2 | Tidak | `teksArab`, sumber Kemenag | `teksIndonesia`, sumber Kemenag | Ada, angka tidak disebut | Tidak diatur | Data tidak boleh dijual; iklan tidak diatur |
| myquran v3 | Tidak | `arab` | `translation`, sumber tidak ditemukan | 120 (header; jendela tidak diketahui) | Tidak ditemukan | Tidak ditemukan |
| quranapi.pages.dev | Tidak | `arabic1`, `arabic2` | Tidak ada | "no rate limit" | MIT untuk repo; data dari Quran.com | Hak data meragukan |
| Kemenag | Tidak ada API publik terdokumentasi | - | - | - | Tidak ditemukan | Tidak ditemukan |

### Cited Findings

**Quran Foundation**
- Endpoint lama tanpa auth `api.quran.com/api/v4` "deprecated as of 2026-12-01"; tetap online selama migrasi dan belum ada tanggal penghentian — [Panduan migrasi](https://api-docs.quran.foundation/docs/quickstart/migration/). Uji langsung: header `deprecation: @1796083200` dan `successor-version` memang dikirim — [endpoint](https://api.quran.com/api/v4/quran/verses/uthmani?chapter_number=1)
- API baru memakai OAuth2 Client Credentials, header `x-auth-token` dan `x-client-id`; basis produksi `https://apis.quran.foundation`; prelive hanya berisi surah 1 dan 2 — [Quickstart](https://api-docs.quran.foundation/docs/quickstart)
- Batas: di bawah 300 permintaan per menit per IP — [Rate limits](https://api-docs.quran.foundation/docs/quickstart/rate-limits/)
- Ketentuan (diperbarui 20-11-2026) melarang menyimpan konten "longer than 1 week" kecuali lewat Content Sync; sinkronisasi minimal tiap 7 hari, termasuk salinan di backend — [Developer Terms](https://api-docs.quran.foundation/legal/developer-terms/)
- Situs yang dibuat sekali lalu "left unsynced is a build-time bundle"; memasukkan konten ke repositori kode publik dianggap redistribusi — [Developer Terms](https://api-docs.quran.foundation/legal/developer-terms/)
- Iklan display dan langganan diizinkan bersyarat, konten hanya di dalam pengalaman pengguna aplikasi; hak terjemahan berbeda per edisi — [Developer Terms](https://api-docs.quran.foundation/legal/developer-terms/)
- Terjemahan Indonesia di API lama: 33 (Kemenag), 134 (King Fahad Quran Complex), 141 (Sabiq) — [Daftar terjemahan](https://api.quran.com/api/v4/resources/translations)

**alquran.cloud** (Islamic Network)
- Gratis, tanpa akun atau key; ketentuan diperbarui 13-11-2026 — [Terms](https://alquran.cloud/terms-and-conditions)
- Teks Arab: "You may use, store and show the text freely", harus persis, cantumkan sumber bila diterbitkan ulang — [Terms](https://alquran.cloud/terms-and-conditions)
- Terjemahan "remain the copyright of their translators"; sebut nama penerjemah bila diterbitkan ulang — [Terms](https://alquran.cloud/terms-and-conditions)
- Halaman yang sama juga menyatakan tidak memberi "express permission or written authorisation for any specific use cases" — [Terms](https://alquran.cloud/terms-and-conditions)
- Teks berasal antara lain dari Tanzil, GlobalQuran, King Fahd Complex, Quran Academy, Khaled Hosny — [Credits](https://alquran.cloud/credits)
- Edisi Indonesia: `id.indonesian`, `id.muntakhab`, `id.jalalayn` — [Daftar edisi](https://api.alquran.cloud/v1/edition)
- Uji langsung: header `RateLimit-Limit: 12` per detik — [endpoint](https://api.alquran.cloud/v1/surah/1/editions/quran-uthmani,id.indonesian)

**equran.id v2**
- Sumber data dinyatakan Kementerian Agama RI; tanpa API key — [Dokumentasi v2](https://equran.id/apidev/v2)
- Ketentuan v1.0 (15-06-2025): penggunaan "wajar", ada rate limiting, data "tidak boleh dijual atau diperjualbelikan", bot/skrip "berlebihan" dilarang, cantumkan sumber saat membagikan — [Syarat layanan](https://equran.id/terms)
- Penggunaan API untuk pengembangan aplikasi termasuk yang diizinkan; terjemahan disebut dilindungi hak cipta. Penyimpanan lokal dan iklan tidak disebut — [Syarat layanan](https://equran.id/terms)
- Tidak menyebut izin dari Kemenag maupun edisi terjemahannya pada halaman yang dibaca — [Dokumentasi v2](https://equran.id/apidev/v2), [Syarat layanan](https://equran.id/terms)

**api.myquran.com v3**
- Beranda menyebut API gratis dan data "dapat digunakan untuk aplikasi, situs web, dan layanan digital" — [Beranda](https://api.myquran.com/)
- Sumber yang tertera di beranda hanya untuk jadwal sholat (Bimas Islam) — [Beranda](https://api.myquran.com/)
- Uji langsung: header `ratelimit-limit: 120`; `limit` bawaan 10 dan maksimum 100 per halaman — [endpoint](https://api.myquran.com/v3/quran/67?page=1&limit=100)

**quranapi.pages.dev**
- Inggris, Arab, Bengali, Urdu (unduhan terpisah: Turki, Uzbek); tanpa Indonesia; data "taken from Quran.com" — [README](https://github.com/The-Quran-Project/Quran-API)
- Repo berlisensi MIT, push terakhir 24-05-2026 — [GitHub API](https://api.github.com/repos/The-Quran-Project/Quran-API)

**QuranEnc.com**
- Terjemahan "can be downloaded and re-published" dengan syarat: tanpa perubahan, sebut penerbit dan QuranEnc.com, sebut nomor versi, laporkan catatan, perbarui ke versi terakhir, tanpa iklan tidak pantas — [API dan Terms](https://quranenc.com/en/home/api)
- Tanpa pendaftaran; tersedia CSV, XML, Excel, SQLite — [API](https://quranenc.com/en/home/api), [daftar Indonesia](https://quranenc.com/api/v1/translations/list/id)
- `indonesian_affairs` v1.0.1 (23-06-2025), "Issued by the Indonesian Ministry of Religious Affairs"; `indonesian_complex` v1.0.1 (26-06-2025), deskripsinya juga menyebut Kemenag; `indonesian_sabiq` v1.1.3 (02-06-2025), Sabiq Company — [daftar Indonesia](https://quranenc.com/api/v1/translations/list/id)
- Paket font dan teks Arab `Hafs_20.zip` tersedia; lisensi font tidak dinyatakan — [API](https://quranenc.com/en/home/api)

**Tanzil**
- Teks Arab: CC BY 3.0 plus syarat sendiri: salinan verbatim boleh, "CHANGING IT IS NOT ALLOWED", boleh di situs/aplikasi apa pun dengan sumber dan tautan ke tanzil.net, sertakan notis hak cipta — [Text License](https://tanzil.net/docs/text_license)
- Rilis terakhir teks v1.1, Februari 2021; format teks, XML, SQL — [Download](https://tanzil.net/download/)
- Terjemahan "for non-commercial purposes only"; selain itu perlu izin penerjemah/penerbit — [Translations](https://tanzil.net/trans/)
- Berkas `id.indonesian`: Kemenag, pembaruan terakhir 4 Juni 2010 — [berkas](https://tanzil.net/trans/id.indonesian)

**Kemenag/LPMQ**
- Situs quran.kemenag.go.id hidup (200); berkas beranda bertanggal 14-10-2025 — [situs](https://quran.kemenag.go.id/)
- Uji langsung: host data yang dicoba menjawab 403 `Forbidden` untuk tiga permintaan biasa; pembatasan tidak dicoba dilewati — [endpoint](https://web-api.qurankemenag.net/quran-surah)
- Repositori pihak ketiga yang mengambil data dari situs itu ada, tetapi bukan izin resmi — [contoh](https://github.com/fikimaul/get-data-quran-kemenag)

**Lain-lain (aktif 2025-2026)**
- fawazahmed0/quran-api: push terakhir 20-10-2026, lisensi repo Unlicense — [GitHub API](https://api.github.com/repos/fawazahmed0/quran-api). Edisi Indonesianya sendiri menunjuk QuranEnc dan Tanzil sebagai sumber — [editions.json](https://raw.githubusercontent.com/fawazahmed0/quran-api/1/editions.json). Uji jsDelivr dari sini mendapat halaman tantangan Cloudflare (403); GitHub raw 200.
- risan/quran-json: push 27-12-2026, CC-BY-SA-4.0 — [GitHub API](https://api.github.com/repos/risan/quran-json)
- gadingnst/quran-api: push terakhir 23-07-2025, MIT — [GitHub API](https://api.github.com/repos/gadingnst/quran-api)

### Inferences
- Lisensi repo (MIT/Unlicense) mencakup kode dan tidak otomatis memberi hak atas terjemahan yang disalin dari pihak lain.
- quranapi.pages.dev mewarisi risiko ketentuan Quran Foundation karena datanya dari Quran.com.
- "Clearly allowed" untuk QuranEnc berarti izin dari QuranEnc; bukan surat izin langsung dari Kemenag.

### Gaps
- Tidak ada statistik uptime atau SLA yang diperiksa; sinyal pemeliharaan hanya tanggal ketentuan, versi, dan push repo.
- myquran: halaman dokumentasi v3 yang diunduh tidak memuat sumber teks Qur'an, ketentuan, atau jendela waktu rate limit (bisa jadi dimuat lewat JavaScript).
- equran.id: angka rate limit untuk API Qur'an tidak ditemukan (30/menit hanya untuk Vector Search).
- Kemenag: dokumentasi API resmi dan ketentuan pemakaian ulang tidak ditemukan. Host yang diuji berasal dari pengetahuan sebelumnya, dan statusnya sebagai host situs saat ini tidak dikonfirmasi. Tidak ditemukan bukan berarti tidak ada.
- Ketersediaan terjemahan Indonesia di Content Sync tidak bisa dicek tanpa kredensial.

## Mana yang membolehkan penyimpanan lokal, mana yang melarang?

### Takeaway
Boleh secara tertulis: Tanzil (Arab), alquran.cloud (Arab), QuranEnc (terjemahan, bersyarat). Melarang salinan statis: Quran Foundation. Tidak diatur/tidak ditemukan: equran.id, myquran, Kemenag.

### Cited Findings
- Tanzil: "Permission is granted to copy and distribute verbatim copies" — [Text License](https://tanzil.net/docs/text_license)
- alquran.cloud: teks Arab boleh disimpan; terjemahan tetap hak penerjemah — [Terms](https://alquran.cloud/terms-and-conditions)
- QuranEnc: boleh diunduh dan diterbitkan ulang dengan enam syarat — [Terms and Policies](https://quranenc.com/en/home/api)
- Quran Foundation: maksimum 1 minggu, atau Content Sync yang diperbarui minimal tiap 7 hari — [Developer Terms](https://api-docs.quran.foundation/legal/developer-terms/)
- equran.id: pasal API tidak menyebut penyimpanan — [Syarat layanan](https://equran.id/terms)

### Inferences
- QuranEnc mensyaratkan pembaruan ke versi terbaru, jadi "impor sekali" tetap perlu pengecekan versi berkala. Endpoint daftar menyediakan `version` dan `last_update` untuk itu.
- Mengubah format berkas (CSV ke JSON) tampaknya sejalan bila isi, catatan kaki, dan atribusi utuh; ketentuan tidak membahasnya secara eksplisit.

### Gaps
- Tidak ada konfirmasi tertulis dari operator mana pun yang diminta.

## Mana yang terbaik untuk teks Arab saja, dan mana untuk terjemahan Indonesia berizin?

### Takeaway
Arab: **Tanzil**, dengan alquran.cloud sebagai jalur JSON yang praktis. Terjemahan: **QuranEnc `indonesian_affairs`**, unduhan CSV.

### Cited Findings
- `id.indonesian` di alquran.cloud sama dengan berkas Tanzil pada 6236 dari 6236 ayat (perbandingan mengabaikan kapital, angka, dan tanda baca) — [alquran.cloud](https://api.alquran.cloud/v1/quran/id.indonesian), [Tanzil](https://tanzil.net/trans/id.indonesian)
- `id.indonesian` hanya sama dengan QuranEnc `indonesian_affairs` pada 299 dari 6236 ayat, jadi redaksinya berbeda — [Tanzil](https://tanzil.net/trans/id.indonesian), [CSV QuranEnc](https://quranenc.com/downloads/csv/indonesian_affairs_v1.0.1-csv.1.csv)
- Quran.com ID 33 sama dengan `indonesian_affairs` pada 5722 dari 6236 ayat — [ID 33](https://api.quran.com/api/v4/quran/translations/33), [CSV QuranEnc](https://quranenc.com/downloads/csv/indonesian_affairs_v1.0.1-csv.1.csv)
- Pada sampel surah 1 dan 67, terjemahan equran.id hanya cocok 1 dari 37 ayat dengan `indonesian_affairs`; myquran cocok 16 dari 17 ayat yang dibandingkan — [equran 67](https://equran.id/api/v2/surat/67), [myquran 67](https://api.myquran.com/v3/quran/67)

### Inferences
- Label "Kemenag" dipakai untuk setidaknya tiga redaksi berbeda (Tanzil 2010, QuranEnc, equran.id). equran.id mungkin memakai edisi penyempurnaan 2019, tetapi itu **belum diverifikasi**. Jangan mencampur sumber.
- `id.indonesian` dari alquran.cloud sebaiknya diperlakukan dengan batas non-komersial Tanzil; ini berisiko bila situs memasang iklan.
- Bila redaksi Kemenag terbaru diwajibkan, mintalah izin LPMQ; equran.id paling praktis secara teknis tetapi tidak menunjukkan izin.

### Gaps
- Tahun edisi terjemahan `indonesian_affairs` tidak disebut di metadata QuranEnc.

## Hasil uji langsung: surah 1, surah 67, dan total ayat

### Takeaway
Semua kandidat selain Kemenag dan API baru Quran Foundation (perlu kredensial) menjawab 200 untuk surah 1 (7 ayat) dan 67 (30 ayat). Semua dump penuh yang diuji berisi 6236 ayat.

### Cited Findings

| API | Surah 1 / 67 | Ayat | Field utama | Total |
|---|---|---|---|---|
| [api.quran.com v4](https://api.quran.com/api/v4/quran/verses/uthmani?chapter_number=67) (deprecated) | 200 / 200 | 7 / 30 | `verses[]`: `id`, `verse_key`, `text_uthmani` | [6236](https://api.quran.com/api/v4/quran/verses/uthmani) |
| [Quran Foundation baru](https://apis.quran.foundation/content/api/v4/chapters) | 400 tanpa kredensial (endpoint `chapters`) | - | pesan: header auth tidak ada | tidak diuji |
| [alquran.cloud](https://api.alquran.cloud/v1/surah/67/editions/quran-uthmani,id.indonesian) | 200 / 200 | 7 / 30 | `data[].ayahs[]`: `number`, `text`, `numberInSurah`, `juz`, `page`, `sajda` | 6236 [Arab](https://api.alquran.cloud/v1/quran/quran-uthmani), 6236 [Indonesia](https://api.alquran.cloud/v1/quran/id.indonesian), 0 kosong |
| [equran.id v2](https://equran.id/api/v2/surat/67) | 200 / 200 | 7 / 30 | `data.ayat[]`: `nomorAyat`, `teksArab`, `teksLatin`, `teksIndonesia`, `audio` | jumlah `jumlahAyat` di [daftar](https://equran.id/api/v2/surat) = 6236; isi 112 surah lain tidak diunduh |
| [myquran v3](https://api.myquran.com/v3/quran/67?page=1&limit=100) | 200 / 200 | 7 / 30 (bawaan hanya 10) | `data.ayahs[]`: `ayah_number`, `arab`, `translation`, `tafsir`, `meta`; `pagination` | tidak dihitung |
| [quranapi.pages.dev](https://quranapi.pages.dev/api/67.json) | 200 / 200 | 7 / 30 | `arabic1[]`, `arabic2[]`, `english[]`, `bengali[]`, `urdu[]` | tidak dihitung |
| [QuranEnc](https://quranenc.com/api/v1/translation/sura/indonesian_affairs/67) | 200 / 200 | 7 / 30 | `result[]`: `sura`, `aya`, `arabic_text`, `translation`, `footnotes` | CSV [affairs](https://quranenc.com/downloads/csv/indonesian_affairs_v1.0.1-csv.1.csv), complex, sabiq: masing-masing 6236, 0 kosong |
| [Tanzil id.indonesian](https://tanzil.net/trans/id.indonesian) | 200 (berkas penuh) | - | `sura\|aya\|teks` | 6236 |
| [Host data Kemenag](https://web-api.qurankemenag.net/quran-surah) | 403 / 403 | - | `code`, `message` | - |

- alquran.cloud `quran-uthmani`: pada sedikitnya 110 surah, basmalah menempel di awal ayat 1; `api.quran.com` tidak begitu — [alquran.cloud](https://api.alquran.cloud/v1/quran/quran-uthmani), [api.quran.com](https://api.quran.com/api/v4/quran/verses/uthmani)
- 825 ayat di CSV `indonesian_affairs` memuat penanda catatan kaki `[n]` di `translation` — [CSV](https://quranenc.com/downloads/csv/indonesian_affairs_v1.0.1-csv.1.csv)

### Inferences
- Importir perlu menangani basmalah pada teks bergaya Tanzil di tampilan, tanpa mengubah teks tersimpan; dan menampilkan `footnotes`, bukan membuang penandanya.
- Validasi impor: 114 surah, 6236 ayat, tidak ada field kosong.
- Jumlah ayat yang benar tidak membuktikan ketepatan teks. Ejaan Arab antar-edisi berbeda, jadi jangan menggabungkan dua edisi.

### Gaps
- Dump Arab langsung dari Tanzil tidak diunduh karena formulirnya mensyaratkan persetujuan; pemilik situs perlu melakukannya sendiri.
- Isi teks Arab tidak ditashih terhadap mushaf mana pun.
