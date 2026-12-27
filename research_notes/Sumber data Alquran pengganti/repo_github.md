# Repo GitHub / npm berisi Alquran JSON sebagai pengganti `quran-json@3.1.2`

Kondisi per 28 Desember 2026. "Diverifikasi" = file diunduh dan dihitung/dibandingkan sendiri dengan skrip Node (data hanya dibaca, tidak ada kode unduhan yang dijalankan). Teks Arab sengaja tidak disalin di catatan ini. Angka bintang/issue berasal dari GitHub API pada tanggal itu; `open_issues` GitHub ikut menghitung PR.

## Apa isi pemberitahuan deprecation `quran-json`, dan apa penggantinya?

### Takeaway
Paket lama dihentikan karena memuat terjemahan tanpa hak redistribusi. Penggantinya adalah repo yang sama (risan/quran-json) yang dirombak pada Okt 2026: JSON statis per surah dengan sumber dan lisensi per file. Ini kandidat terkuat. Terjemahan Kemenag yang disertakan adalah edisi di QuranEnc (susunan kata lama), bukan edisi 2019 yang secara eksplisit tidak disertakan karena "no grant".

### Cited Findings
- Bunyi persis: "Ships translations without redistribution rights and is unmaintained. Use the current dataset at https://quran-json.risan.workers.dev/ instead." Berlaku untuk semua versi 1.0.0–3.1.2. Metadata npm terakhir berubah 18 Sep 2026; rilis terakhir 11 Sep 2021; lisensi tertulis CC-BY-4.0. — [npm registry](https://registry.npmjs.org/quran-json)
- README 3.1.2 menyebut teks Uthmani dari QuranEnc dan transliterasi Inggris dari Tanzil. — [npm registry](https://registry.npmjs.org/quran-json)
- Alamat utama yang tertulis di README sekarang: `https://quran-json.risanb.com/` (bukan workers.dev). Isi: 15 skrip Arab, 130 terjemahan/81 bahasa, 3 transliterasi, tanpa API key. — [README](https://github.com/risan/quran-json)
  - Catatan akses: dari jaringan peneliti (IP Indonesia), workers.dev time-out lewat DNS biasa, tetapi menjawab HTTP 200 bila DNS diselesaikan lewat DoH. `risanb.com` langsung bisa dibuka. (Uji langsung.)
- Repo: 639 bintang, commit terakhir 27 Des 2026, tidak diarsipkan, 1 issue terbuka (bukan soal kesalahan teks). — [GitHub API](https://api.github.com/repos/risan/quran-json), [commits](https://github.com/risan/quran-json/commits)
- Perombakan "audited data, 15 scripts, 130 translations…" adalah PR #18, 1 Okt 2026. — [daftar issue/PR](https://github.com/risan/quran-json/issues?q=is%3Aall)
- **Lisensi dataset: CC BY-SA 4.0**, dan "Each source keeps its own terms". — [README](https://github.com/risan/quran-json), [LICENSE.txt](https://raw.githubusercontent.com/risan/quran-json/HEAD/LICENSE.txt)
- Teks Arab, lisensi per skrip:
  - `uthmani`, `uthmani-min`, `simple*` (6 skrip): Tanzil, CC BY 3.0, verbatim saja; pemberitahuan Tanzil ada di setiap file surah. — [README](https://github.com/risan/quran-json)
  - `kemenag` (Mushaf Standar Indonesia): dinyatakan tanpa hak cipta berdasarkan PMA 44/2016 Pasal 8; "Plain text only: no fonts or layout". — [README](https://github.com/risan/quran-json), [situs](https://quran-json.risanb.com/)
  - `qpc-hafs`, `hafs-nastaliq`, dll.: Quranpedia, wajib kredit + versi dump jika dipublikasi ulang sebagai dataset. — [LICENSE Quranpedia](https://api.quranpedia.net/dumps/LICENSE.md)
- Terjemahan Indonesia, 3 edisi, semuanya dari QuranEnc: `id-affairs` (Kementerian Agama, v1.0.1), `id-sabiq` (v1.1.3), `id-complex` (King Fahd Complex, v1.0.1). — [translations/index.json](https://quran-json.risanb.com/translations/index.json)
- Yang sengaja tidak disertakan: "Kemenag 2019 translation and Latin romanisation: no grant." Tanzil translations/transliteration juga dikecualikan ("non-commercial use only, no redistribution"), begitu pula Quran.com API. — [situs](https://quran-json.risanb.com/)
- Latin Indonesia `id-skb`: dibuat otomatis dari teks Arab Kemenag, CC BY-SA 4.0, cocok 87% dengan romanisasi Kemenag, dan "machine-generated and not yet reviewed by a qualified reader". — [README](https://github.com/risan/quran-json)
- Ada log koreksi berisi 50 entri; 33 di antaranya untuk teks `kemenag` dan hanya menyangkut spasi, hurufnya tidak diubah. — [meta/qa.json](https://quran-json.risanb.com/meta/qa.json)
- README sendiri mengingatkan: di Indonesia media yang memuat teks Alquran perlu tashih LPMQ (PMA 44/2016), terpisah dari urusan hak cipta. — [README](https://github.com/risan/quran-json)
- Kebijakan stabilitas: "A published path is never renamed or removed." File lama tetap ada di tag `v3.1.2`. — [README](https://github.com/risan/quran-json)

**Verifikasi data (unduh sendiri):**
- `text/uthmani`, `text/kemenag`, `translations/id-affairs`, `transliteration/id-skb`: masing-masing 114 file surah, 6.236 ayat, 0 kosong, jumlah ayat per surah cocok. — [contoh file](https://quran-json.risanb.com/text/uthmani/chapters/1.json)
- SHA-256 snapshot Tanzil dan Kemenag di repo cocok dengan yang dicatat `meta/sources.json`. — [sources.json](https://quran-json.risanb.com/meta/sources.json)
- Ukuran total 114 file: uthmani 1,55 MB; kemenag 1,49 MB; id-affairs 1,41 MB; id-skb 0,86 MB. Terbesar: surah 2 uthmani 112 KB. — [text/uthmani/quran.json](https://quran-json.risanb.com/text/uthmani/quran.json)
- Format: teks `{id, notice, verses:[{id,text}]}`; terjemahan `{id, verses:[{id,translation,footnotes}]}`. Teks dan terjemahan di file terpisah, digabung lewat id ayat.

**Jebakan teknis saat migrasi:**
- `text/uthmani` (Tanzil) menyatukan basmalah ke awal ayat 1 pada 112 surah (semua kecuali 1 dan 9). `kemenag`, `qpc-hafs`, dan paket lama tidak. Manifest menandainya lewat `bismillah.in_verse_one`. — [manifest.json](https://quran-json.risanb.com/manifest.json) + uji langsung
- `text/uthmani` **tidak memuat tanda waqaf** (0 karakter U+06D6–06DB); `qpc-hafs` memuatnya di 2.611 ayat, `kemenag` di 4.641 ayat. (Uji langsung.)
- Pengganti paling mirip teks paket lama adalah `qpc-hafs`: urutan huruf dasar hanya beda di 1 ayat (2:72); 1.426 ayat berbeda pada tingkat karakter penuh. (Uji langsung.)
- Teks terjemahan `id-affairs` memuat penanda catatan kaki seperti "5)" di dalam kalimat, dengan isi di field `footnotes`; pola ini ada pada sekitar 825 ayat. Contoh 2:2. (Uji langsung; angka adalah hasil pencocokan pola.)
- `chapters.json` hanya memuat nama Arab, transliterasi Inggris (mis. "Al-Faatiha"), dan arti Inggris. **Tidak ada nama/arti surah berbahasa Indonesia.** — [chapters.json](https://quran-json.risanb.com/chapters.json)

### Inferences
- Paket lama `quran_id.json` memakai terjemahan yang sama asalnya dengan `id-affairs`: kata-katanya berbeda hanya di 514 dari 6.236 ayat. Jadi pindah ke `id-affairs` hampir tidak mengubah isi bagi pembaca, tetapi kini versinya jelas dan syaratnya terdokumentasi.
- `id-affairs` bukan edisi 2019: berbeda kata di 5.842 ayat dari data yang diambil dari situs Kemenag pada 2025. Kemungkinan edisi 2002, tetapi QuranEnc tidak menyebut tahun.
- Share-alike CC BY-SA relevan terutama untuk bagian buatan proyek (transliterasi, struktur dataset). CC BY-SA tidak melarang penggunaan komersial. Mengambil teks Tanzil/QuranEnc langsung dari sumbernya menghindari pertanyaan share-alike.

### Gaps
- Klaim "granted" risan adalah penilaian pengelola repo, bukan izin tertulis dari Kemenag.
- Menghapus basmalah dari ayat 1 Tanzil untuk ditampilkan terpisah: tidak ditemukan pernyataan Tanzil apakah ini termasuk "changing". Alternatif aman: memakai `qpc-hafs` atau `kemenag`.

## Status repo-repo yang diminta dan alternatif lain

### Takeaway
Repo JSON Indonesia populer (gadingnst, rioastamal, penggguna, semarketir) lengkap 114/6.236, tetapi sebagian besar tidak terawat, dan lisensi MIT-nya tidak mendokumentasikan izin terjemahan Kemenag. Yang aktif: risan, fawazahmed0, QUL, GlobalQuran.

### Cited Findings

| Repo | Isi | Sumber yang dinyatakan | Lisensi repo | Commit terakhir / bintang | Verifikasi sendiri |
|---|---|---|---|---|---|
| [risan/quran-json](https://github.com/risan/quran-json) | 15 skrip Arab, 3 terjemahan ID, latin ID, tanpa nama surah ID | Tanzil, Kemenag, Quranpedia, QuranEnc | CC BY-SA 4.0 + lisensi per sumber | 27 Des 2026 / 639 | 114/6.236 ✔ |
| [fawazahmed0/quran-api](https://github.com/fawazahmed0/quran-api) | 400+ edisi; ID: Kemenag, King Fahd, Sabiq, Quraish Shihab, Jalalayn, "unknown"; latin | Per edisi di [editions.json](https://raw.githubusercontent.com/fawazahmed0/quran-api/1/editions.json): KFGQPC, Tanzil, QuranEnc, sebagian kosong | Unlicense | 20 Okt 2026 / 1.242 | 114/6.236 ✔ (2 edisi Arab, 1 ID) |
| [gadingnst/quran-api](https://github.com/gadingnst/quran-api) (sutanlab/quran-api dialihkan ke sini) | Arab, latin Inggris, terjemahan + tafsir ID, nama surah ID; satu file 25,2 MB | alquran.cloud + quran.kemenag.go.id | MIT | 23 Jul 2025 / 823 | 114/6.236 ✔ |
| [rioastamal/quran-json](https://github.com/rioastamal/quran-json) | Arab Kemenag, terjemahan + tafsir ID, nama surah ID; per surah, 12,3 MB | "situs dan aplikasi resmi" Kemenag | MIT (LICENSE.md) | 8 Jun 2021 / 358 | 114/6.236 ✔ |
| [penggguna/QuranJSON](https://github.com/penggguna/QuranJSON) | Uthmani, terjemahan ID + EN, tafsir, nama surah ID | Tidak ditemukan di README | MIT | 19 Mei 2021 / 186 | 114/6.236 ✔ |
| [semarketir/quranjson](https://github.com/semarketir/quranjson) | Uthmani + waqaf, terjemahan ID, tajwid, audio (460 MB) | Tidak ditemukan di README | MIT | 16 Feb 2021 / 824 | 114/6.236 ✔ |
| [dyazincahya/quran-json-kemenag](https://github.com/dyazincahya/quran-json-kemenag) | Arab Kemenag, latin Kemenag, terjemahan edisi baru + catatan kaki, nama/arti surah ID; per surah, 8,8 MB | quran.kemenag.go.id | **Tidak ada lisensi** | 20 Jun 2025 / 10 | 114/6.236 ✔ |
| [GlobalQuran/quran-data](https://github.com/GlobalQuran/quran-data) | TXT satu baris per ayat; banyak skrip dan terjemahan | Di kaki tiap file | File LICENSE 11 KB (jenisnya tidak dibaca) | 8 Des 2026 / 30 | Uthmani Hafs: 6.236 ✔ |
| [TarteelAI/quranic-universal-library](https://github.com/TarteelAI/quranic-universal-library) | Kode CMS; data diunduh di qul.tarteel.ai (JSON/SQLite) | Per sumber daya | MIT (kode) | 25 Des 2026 / 1.231 | Data tidak diunduh (perlu akun) |

Status lain:
- [renomureza/quran-api-id](https://github.com/renomureza/quran-api-id): MIT, push terakhir 7 Jun 2023, 178 bintang; mengutamakan data Kemenag, tafsir dari Tanzil. Isi data tidak diverifikasi.
- `hablullah/data-quran`: 404, dan tidak ada di daftar repo organisasi. — [GitHub API](https://api.github.com/orgs/hablullah/repos?per_page=50)
- [quran/quran.com-frontend-next](https://github.com/quran/quran.com-frontend-next): diarsipkan; README menyatakan endpoint tanpa autentikasi `api.quran.com` dan `api.qurancdn.com` deprecated. `quran/quran.com-api`: 404. Ini kode, bukan dataset. — [GitHub API](https://api.github.com/repos/quran/quran.com-api)
- Quran Foundation API tidak cocok untuk disimpan permanen: dilarang "Cache or store Quran Foundation Content longer than 1 week" kecuali lewat Content Sync. Iklan dalam aplikasi diperbolehkan. — [Developer Terms](https://api-docs.quran.foundation/legal/developer-terms/)
- [cpfair/quran-align](https://github.com/cpfair/quran-align): hanya waktu audio per kata, commit terakhir Jan 2017. Tidak relevan sebagai sumber teks.
- islamic-network: `alquran.cloud` dan `api.alquran.cloud` di GitHub 404; yang terlihat publik hanya SDK js/php dan `.github`. Ketentuannya: teks boleh dipakai dan disimpan tanpa diubah; terjemahan tetap hak penerjemah. — [Terms](https://alquran.cloud/terms-and-conditions)
- [equran/equran](https://github.com/equran/equran): SDK Node resmi EQuran.id (README: MIT), commit 25 Des 2025, 27 KB. Klien API, bukan dataset.

Lebih baru (2025–2026), belum diverifikasi isinya:
- [RASHADSAMIR20/quran-data](https://github.com/RASHADSAMIR20/quran-data): Tanzil + QuranEnc dalam SQLite, 3 Okt 2026, tanpa lisensi repo.
- [meibassam/Quran-Data-JSON](https://github.com/meibassam/Quran-Data-JSON): 87 terjemahan (3 Indonesia), MIT, 27 Des 2026.
- [mjmirza/quran-dataset](https://github.com/mjmirza/quran-dataset): Arab Tanzil saja, berlabel CC BY 4.0, 1 Nov 2026.

**Mutu teks Arab (uji langsung):**
- penggguna dan semarketir: urutan huruf identik satu sama lain, dan berbeda dari Tanzil versi risan pada 273 ayat. Bila bentuk hamzah diabaikan, sisanya hanya 12:39 dan 12:41. Jadi sebagian besar tampak beda ejaan/versi, bukan ayat hilang.
- Issue terbuka di kedua repo melaporkan tasydid hilang di 2:142 dan 2:143. — [penggguna #4](https://github.com/penggguna/QuranJSON/issues/4), [semarketir #52](https://github.com/semarketir/quranjson/issues/52). Jumlah tasydid 2:142 di kedua file sama dengan Tanzil (7), jadi laporan itu **tidak terkonfirmasi** pada tingkat data; mungkin masalah font/tampilan. 2:143 tidak diperiksa.
- semarketir juga punya laporan terbuka tentang tanda waqaf di awal ayat. — [#46](https://github.com/semarketir/quranjson/issues/46)
- gadingnst dan semarketir menyimpan karakter BOM (U+FEFF) di ayat 1:1.
- gadingnst mengaitkan datanya dengan "Uthmani", tetapi field `text.arab` tidak memuat alif wasla (U+0671) sama sekali, jadi bukan pengodean Uthmani gaya Tanzil. — [README](https://github.com/gadingnst/quran-api)
- rioastamal vs dyazincahya, keduanya mengaku dari Kemenag: 321 ayat berbeda. Salinan 2021 tidak lagi sama dengan salinan 2025.
- risan `kemenag` vs dyazincahya: berbeda di 33 ayat, sama dengan jumlah koreksi spasi yang dicatat risan. Dua salinan yang diambil terpisah ini saling menguatkan.
- fawazahmed0: issue terbuka tentang harakat 30:35 di edisi `ara-quranuthmanienc` ([#61](https://github.com/fawazahmed0/quran-api/issues/61)) dan karakter liar di `ara-quran-la1` ([#72](https://github.com/fawazahmed0/quran-api/issues/72)). README mengakui sebagian terjemahan hasil OCR dan mungkin mengandung kesalahan. — [README](https://github.com/fawazahmed0/quran-api)

### Inferences
- Tiga teratas untuk kebutuhan ini: (1) risan/quran-json; (2) fawazahmed0/quran-api sebagai cadangan/pembanding, hanya edisi yang bersumber jelas; (3) QUL atau unduhan langsung Tanzil + QuranEnc, bila ingin tanpa perantara.
- Nama surah Indonesia adalah celah kecil di risan. Situs dapat mempertahankan daftar 114 nama yang sudah dimiliki atau menyusunnya sendiri.

### Gaps
- Pencarian issue memakai judul dan sampel, bukan pembacaan semua isi issue.
- "Tanzil" di sini adalah salinan di repo risan; tidak diunduh ulang dari tanzil.net karena URL unduhan mensyaratkan persetujuan ketentuan. Hash hanya membuktikan konsistensi internal repo.

## Mana yang lisensi teks Arabnya bersih?

### Takeaway
Paling jelas: teks Tanzil (izin eksplisit untuk situs/aplikasi, dengan atribusi, tautan, dan tanpa perubahan). Teks Mushaf Standar Indonesia juga kuat di Indonesia karena PMA 44/2016 Pasal 8 ayat (1).

### Cited Findings
- Tanzil: "This Quran text can be used in any website or application, provided that its source (Tanzil Project) is clearly indicated"; mengubah teks tidak diperbolehkan; CC BY 3.0; halaman tidak menyebut pembatasan komersial. — [Tanzil text license](https://tanzil.net/docs/text_license)
- PMA 44/2016 Pasal 8 (1): "Teks Mushaf Al-Qur'an tidak memiliki hak cipta." Ayat (2): khat, tanda baca/tajwid/qira'at yang disajikan penerbit, dan ornamen adalah hak cipta penerbit. — [pasal.id](https://pasal.id/peraturan/permen/permenag-no-44-tahun-2016)
- PMA yang sama: definisi mushaf mencakup digital (Pasal 1), dan mushaf yang diterbitkan/diedarkan di Indonesia wajib punya Surat Tanda Tashih atau Surat Izin Edar (Pasal 2). — [pasal.id](https://pasal.id/peraturan/permen/permenag-no-44-tahun-2016)
- Quranpedia (sumber `qpc-hafs`): bebas dipakai di situs tanpa kewajiban atribusi; atribusi + versi wajib bila dipublikasi ulang sebagai dataset. — [LICENSE Quranpedia](https://api.quranpedia.net/dumps/LICENSE.md)
- QUL: MIT untuk kode; "Yes, you can use QUL data in commercial projects", tetapi lisensi harus dicek per sumber daya. — [QUL FAQ](https://qul.tarteel.ai/faq). Pengelola menambah info lisensi "from the sources we could find" pada Des 2026. — [issue #1254](https://github.com/TarteelAI/quranic-universal-library/issues/1254)

### Inferences
- Pasal 8 ayat (2) menyebut tanda baca sebagai hak penerbit, sehingga pembacaan risan bahwa teks polos `kemenag` bebas hak cipta masuk akal, tetapi bukan pendapat hukum yang pasti.
- Bila file JSON statis dapat diunduh publik, bisa muncul pertanyaan apakah itu "republikasi dataset". Mencantumkan kredit dan versi menutup risiko ini dengan murah.

### Gaps
- Pasal PMA dibaca lewat pasal.id (pihak ketiga), bukan salinan resmi JDIH. Penerapan kewajiban tashih pada situs kecil perlu ditanyakan ke LPMQ.

## Mana yang mendokumentasikan izin untuk terjemahan Indonesia (Kemenag)?

### Takeaway
Tidak satu pun repo menunjukkan izin tertulis langsung dari Kemenag. Yang terdokumentasi hanyalah izin publikasi ulang bersyarat dari QuranEnc untuk edisi yang mereka terbitkan; risan dan QUL merujuk ke situ. Repo yang mengambil dari quran.kemenag.go.id tidak mendokumentasikan izin apa pun.

### Cited Findings
- QuranEnc menerbitkan "Indonesian Translation - Ministry of Religious Affairs", V1.0.1, pembaruan 23 Jun 2025. — [QuranEnc](https://quranenc.com/en/browse/indonesian_affairs/)
- Syarat QuranEnc: isi tidak diubah; sebut penerbit dan QuranEnc.com; cantumkan nomor versi; laporkan catatan; perbarui ke versi terbaru; "Inappropriate advertisements must not be included when displaying translations". Penggunaan komersial tidak dibahas. — [QuranEnc API/terms](https://quranenc.com/en/home/api). risan mencatat 7 syarat, termasuk mempertahankan informasi transkrip. — [translations/index.json](https://quran-json.risanb.com/translations/index.json)
- QUL menandai "Indonesian Islamic affairs ministry" dengan "Licence: QuranEnc terms", JSON/SQLite, diperbarui 3 Feb 2025, unduhan perlu akun gratis. — [QUL](https://qul.tarteel.ai/resources/translation/indonesian-islamic-affairs-ministry)
- Terjemahan di Tanzil (termasuk `id.indonesian` dari Kemenag dan Quraish Shihab): "for non-commercial purposes only". — [Tanzil translations](https://tanzil.net/trans/)
- risan mengecualikan terjemahan Kemenag 2019 dan latin Kemenag: "no grant". — [situs](https://quran-json.risanb.com/)
- fawazahmed0: saat ditanya soal lisensi, pemilik menjawab agar memakai terjemahan QuranEnc bila lisensi menjadi masalah. — [issue #47](https://github.com/fawazahmed0/quran-api/issues/47). Pertanyaan lisensi transliterasi masih terbuka. — [issue #75](https://github.com/fawazahmed0/quran-api/issues/75)
- gadingnst, rioastamal, dan renomureza menyebut Kemenag sebagai sumber dan memakai MIT; README mereka tidak menyebut izin Kemenag (hasil pencarian kata lisensi/izin/sumber). — [gadingnst](https://github.com/gadingnst/quran-api), [rioastamal](https://github.com/rioastamal/quran-json), [renomureza](https://github.com/renomureza/quran-api-id)

**Verifikasi terjemahan (114/6.236, 0 kosong di semua file yang diuji):**
- gadingnst dan rioastamal: berbeda kata di 1.459 ayat dari `id-affairs` QuranEnc.
- fawazahmed0 `ind-indonesianislam`: berbeda di 514 ayat; field sumbernya menunjuk QuranEnc v1.0.0, jadi lebih tua dari v1.0.1.
- penggguna dan semarketir: berbeda di 5.937 ayat, yaitu terjemahan dengan susunan kata lain.

### Inferences
- Pilihan paling aman untuk situs yang mungkin beriklan: `id-affairs` v1.0.1 (via risan atau langsung QuranEnc), tampil verbatim dengan catatan kaki, kredit "Kementerian Agama RI, via QuranEnc.com, v1.0.1", dan iklan disaring atau tidak dipasang di halaman ayat.
- Iklan tidak dilarang total oleh QuranEnc, hanya yang "inappropriate", tetapi istilah itu tidak didefinisikan.
- Terjemahan dari Tanzil harus dihindari bila situs akan beriklan.
- Untuk edisi Kemenag 2019 atau latin resmi Kemenag, perlu izin langsung dari Kemenag/LPMQ.

### Gaps
- Tidak ditemukan dokumen yang menunjukkan bagaimana QuranEnc memperoleh hak atas terjemahan Kemenag.
- QuranEnc tidak menyatakan tahun edisi terjemahan itu, dan tidak menyatakan boleh/tidaknya penggunaan komersial.
