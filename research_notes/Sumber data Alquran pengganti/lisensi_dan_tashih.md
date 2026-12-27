# Lisensi, hak cipta, dan tashih: teks Arab, terjemahan Indonesia, dan font

Per 28 Desember 2026. Informasi, bukan nasihat hukum. Label: **[HUKUM]** = teks peraturan; **[RESMI]** = pernyataan/ketentuan pemilik sumber; **[SEKUNDER]** = jurnal/berita/komunitas. Semua tafsiran ada di bagian "Inferences".

## 1. Teks Arab: apa syarat Tanzil dan sumber teks Uthmani lain?

### Takeaway
Teks Tanzil boleh dipakai di situs apa pun asalkan disalin apa adanya, sumber disebut, ada tautan ke tanzil.net, dan pemberitahuan hak ciptanya ikut dibawa. Tidak ada larangan komersial pada lisensi teksnya; larangan non-komersial Tanzil berlaku untuk terjemahan, bukan teks Arab.

### Cited Findings
- [RESMI] Teks Tanzil: hak cipta "2007-2021 Tanzil Project", lisensi disebut Creative Commons Attribution 3.0. Salinan verbatim boleh dibuat dan disebarkan, tetapi teks tidak boleh diubah. — [Tanzil Text License](https://tanzil.net/docs/text_license)
- [RESMI] Boleh dipakai di situs atau aplikasi mana pun dengan syarat Tanzil Project disebut jelas sebagai sumber dan ada tautan ke tanzil.net; pemberitahuan hak cipta wajib ada di salinan verbatim dan di berkas turunan yang memuat bagian substansial teks. Halaman ini tidak menyebut larangan komersial. — [Tanzil Text License](https://tanzil.net/docs/text_license)
- [HUKUM] UU 28/2014 Pasal 42 huruf e: tidak ada Hak Cipta atas hasil karya berupa "kitab suci atau simbol keagamaan". Penjelasan Pasal 42: "Cukup jelas". — [UU 28/2014, JDIH Kemenkeu](https://jdih.kemenkeu.go.id/download/0751e9af-b7ce-4d05-87e0-6bd95b373ea7/28TAHUN2014UU.pdf)
- [HUKUM] PMA 44/2016 Pasal 8: (1) "Teks Mushaf Al-Qur'an tidak memiliki hak cipta"; (2) khat/tulisan, keterangan seperti tanda baca, tajwid dan qira'at, serta ornamen merupakan hak cipta penerbit bersangkutan. — [PMA 44/2016, BN 1605/2016](https://www.peraturan.go.id/files/bn1605-2016.pdf)
- [RESMI] Quran Foundation (API Quran.com), syarat diperbarui 20 November 2026: aplikasi boleh menampilkan iklan; teks Al-Qur'an tidak boleh diubah; konten tidak boleh dijual atau disebarkan ulang sebagai data. — [Developer Terms](https://api-docs.quran.foundation/legal/developer-terms/)
- [RESMI] Quran Foundation: konten tidak boleh disimpan lebih dari 1 minggu kecuali lewat Content Sync API yang disinkronkan paling lama tiap 7 hari. Situs yang dibuat sekali lalu tidak disinkronkan dianggap "build-time bundle" dan tidak diizinkan; menaruh konten di repositori publik dianggap redistribusi. — [Developer Terms](https://api-docs.quran.foundation/legal/developer-terms/)
- [RESMI] QUL (Tarteel): data boleh dipakai di proyek komersial, tetapi status hak cipta berbeda per sumber daya; pengguna diminta memeriksa lisensi tiap pembuat. — [QUL FAQ](https://qul.tarteel.ai/faq)

### Inferences
- Untuk JSON statis yang disimpan sendiri, Tanzil jauh lebih cocok daripada API Quran Foundation karena batas 7 hari dan larangan bundel.
- Menghapus tanda waqaf, mengganti karakter, atau "menormalkan" teks Tanzil berisiko dianggap perubahan. Membungkus per ayat dalam JSON tanpa mengubah karakter tampak wajar, tetapi halaman lisensi tidak membahas konversi format secara eksplisit.
- Label CC BY 3.0 dan larangan mengubah teks saling bertentangan (CC BY biasanya mengizinkan karya turunan). Ikuti syarat yang lebih ketat.
- QUL bukan pemberi lisensi tunggal; "boleh komersial" di FAQ bukan jaminan hak untuk setiap terjemahan atau font.

### Gaps
- Tidak ada uji hukum yang ditemukan atas klaim hak cipta Tanzil di Indonesia mengingat Pasal 42 huruf e.
- Ketentuan teks Uthmani dari situs King Fahd Complex tidak terverifikasi (situs font tidak dapat diakses / 404).

## 2. Terjemahan Kemenag: siapa pemegang hak dan apakah boleh dipakai?

### Takeaway
Status paling mungkin: terjemahan adalah ciptaan terlindungi dengan instansi pemerintah sebagai pencipta, tetapi Pasal 43 huruf b memberi pengecualian kuat untuk karya yang dilaksanakan oleh/atas nama pemerintah, kecuali ada pernyataan dilindungi. Tidak ditemukan lisensi atau izin tertulis dari Kemenag, jadi konfirmasi tertulis dari LPMQ tetap langkah yang disarankan.

### Cited Findings
- [HUKUM] Pasal 40 ayat (1) huruf n: "terjemahan, tafsir, saduran, bunga rampai, basis data" termasuk ciptaan yang dilindungi; ayat (2): dilindungi sebagai ciptaan tersendiri. — [UU 28/2014](https://jdih.kemenkeu.go.id/download/0751e9af-b7ce-4d05-87e0-6bd95b373ea7/28TAHUN2014UU.pdf)
- [HUKUM] Pasal 35 ayat (1): kecuali diperjanjikan lain, untuk ciptaan yang dibuat dalam hubungan dinas, yang dianggap sebagai Pencipta "yaitu instansi pemerintah". Ayat (2) mengatur royalti bila digunakan secara komersial. — [UU 28/2014](https://jdih.kemenkeu.go.id/download/0751e9af-b7ce-4d05-87e0-6bd95b373ea7/28TAHUN2014UU.pdf)
- [HUKUM] Pasal 43 (perbuatan yang tidak dianggap pelanggaran) huruf b: "Pengumuman, Pendistribusian, Komunikasi, dan/atau Penggandaan segala sesuatu yang dilaksanakan oleh atau atas nama pemerintah, kecuali dinyatakan dilindungi oleh peraturan perundang-undangan, pernyataan pada Ciptaan tersebut, atau ketika terhadap Ciptaan tersebut dilakukan Pengumuman, Pendistribusian, Komunikasi, dan/atau Penggandaan". Penjelasannya memberi contoh hasil riset yang dibiayai negara. — [UU 28/2014](https://jdih.kemenkeu.go.id/download/0751e9af-b7ce-4d05-87e0-6bd95b373ea7/28TAHUN2014UU.pdf)
- [HUKUM] Pasal 9 ayat (2)-(3): pelaksanaan hak ekonomi wajib izin; tanpa izin dilarang melakukan penggandaan dan/atau penggunaan secara komersial. Pasal 1 angka 24: penggunaan komersial = pemanfaatan untuk memperoleh keuntungan ekonomi "dari berbagai sumber atau berbayar". — [UU 28/2014](https://jdih.kemenkeu.go.id/download/0751e9af-b7ce-4d05-87e0-6bd95b373ea7/28TAHUN2014UU.pdf)
- [HUKUM] Pasal 59 ayat (1) huruf g: perlindungan terjemahan berlaku 50 tahun sejak pertama kali diumumkan. — [UU 28/2014](https://jdih.kemenkeu.go.id/download/0751e9af-b7ce-4d05-87e0-6bd95b373ea7/28TAHUN2014UU.pdf)
- [RESMI, lewat pindaian pihak ketiga] Sambutan Menteri Agama (September 2019) pada edisi 2019 menyebut terjemahan bukan Al-Qur'an itu sendiri melainkan karya manusia; penyempurnaan 2016-2019 dikerjakan LPMQ. — [Pindaian di Internet Archive](https://archive.org/details/2019-al-quran-dan-terjemahnya-edisi-2019)
- Pencarian kata "hak cipta" pada teks OCR pindaian itu: 0 hasil. OCR berkualitas rendah dan pengunggahnya perorangan, jadi ini bukan bukti bahwa tidak ada pernyataan hak cipta. — [Internet Archive](https://archive.org/details/2019-al-quran-dan-terjemahnya-edisi-2019)
- quran.kemenag.go.id: HTML awal dan berkas JavaScript utamanya tidak memuat kata "hak cipta", "copyright", "lisensi", "syarat dan ketentuan", atau "izin" (pemeriksaan terbatas; bagian yang dimuat belakangan tidak diperiksa). — [Qur'an Kemenag](https://quran.kemenag.go.id/)
- Situs layanan tashih (bukan situs terjemahan) memuat catatan kaki "Copyright © 2026 Kemenag. All Rights Reserved." — [tashih.kemenag.go.id](https://tashih.kemenag.go.id/regulasi)
- [SEKUNDER] Kontributor Wikisumber berpendapat terjemahan Kemenag bebas dipakai berdasarkan Pasal 43 UUHC 2014; ini pendapat relawan. — [Diskusi Wikisumber](https://id.wikisource.org/wiki/Pembicaraan:Al-Qur%27an)
- Berkas edisi 2019 di Wikisumber diberi tanda domain publik dengan alasan umur pencipta + 70 tahun. — [Berkas Wikisumber](https://id.wikisource.org/wiki/Berkas:Al-Qur'an_dan_Terjemahannya.djvu)
- [RESMI] Kontak LPMQ: WhatsApp layanan 0811-1997-125; lajnah@kemenag.go.id; Gedung Bayt Al-Qur'an & Museum Istiqlal, TMII Pintu 1, Jakarta Timur 13560. — [Standar Pelayanan LPMQ](https://tashih.kemenag.go.id/info-layanan-pentashihan/read/standar-pelayanan-permohonan-surat-tanda-tashih). Email layanan tashih: tashih@kemenag.go.id. — [tashih.kemenag.go.id](https://tashih.kemenag.go.id/)

### Inferences
- Pasal 42 huruf e ("kitab suci") sebaiknya tidak diandalkan untuk terjemahan: Pasal 40 menyebut terjemahan secara khusus, dan Kemenag sendiri membedakan terjemahan dari Al-Qur'an.
- Pasal 43 huruf b adalah dasar terkuat untuk memakai terjemahan Kemenag. Kelemahannya: berlaku hanya bila tidak ada pernyataan perlindungan pada ciptaan atau saat diumumkan, dan itu belum bisa dipastikan. Pasal 43 huruf b sendiri tidak membedakan komersial dan non-komersial.
- Tanda domain publik di Wikisumber dengan alasan "umur + 70 tahun" tidak masuk akal untuk karya 2019; jangan jadikan dasar.
- Dengan rumus 50 tahun, edisi 2002 dan 2019 masih dalam masa perlindungan (kira-kira sampai 2052 dan 2069), jika memang terlindungi.
- Iklan di situs membuat pemakaian lebih mudah dianggap komersial menurut Pasal 1 angka 24, walau halaman Al-Qur'an sendiri bebas iklan. Halaman tanpa iklan mengurangi risiko, bukan menghapusnya.
- Yang perlu ditanyakan secara tertulis ke LPMQ: (1) bolehkah terjemahan 2002/2019 dimuat di situs berita swasta beriklan; (2) teks atribusi dan edisi; (3) sumber data digital resmi; (4) apakah halaman web wajib tanda tashih.

### Gaps
- Tidak ditemukan prosedur, formulir, atau tarif izin khusus untuk memakai ulang terjemahan Kemenag.
- Halaman hak cipta edisi cetak resmi 2002/2019 tidak terverifikasi. Ini berpotensi menentukan berlakunya Pasal 43 huruf b.
- Tidak ditemukan putusan pengadilan yang menerapkan Pasal 42/43 pada terjemahan Al-Qur'an.

## 3. Apakah UU Hak Cipta sudah diubah per Desember 2026?

### Takeaway
RUU perubahan sudah dibahas dengan target selesai 17 Desember 2026, tetapi tidak ditemukan bukti pengesahannya. Anggap UU 28/2014 masih berlaku, dan cek ulang.

### Cited Findings
- RUU disetujui sebagai usul inisiatif DPR pada 12 Maret 2026. — [e-Media DPR](https://emedia.dpr.go.id/news/2026/03/12/baleg-dpr-setujui-ruu-hak-cipta-perkuat-dana-abadi-royalti-dan-pengaturan-lmk); [RMOL](https://rmol.id/politik/read/2026/03/12/700374/dpr-setujui-revisi-uu-hak-cipta-jadi-ruu-inisiatif-dpr)
- Per 8 Oktober 2026 pembahasan ditunda sampai setelah reses; target paling lambat 17 Desember 2026. — [Gebrak.id](https://www.gebrak.id/2026/10/ruu-hak-cipta-dibahas-usai-reses-ada-aturan-baru-untuk-musik-jurnalistik-hingga-ai.html)
- Menurut ringkasan hasil pencarian (artikelnya menolak akses sehingga tidak terbaca langsung), daftar 64 RUU prioritas 2027 yang ditetapkan 8 Desember 2026 memuat RUU Hak Cipta. — [Bisnis.com](https://kabar24.bisnis.com/read/20261208/15/2027789/dpr-resmi-tetapkan-64-ruu-prioritas-2027-ini-daftarnya)

### Inferences
- Masuknya RUU ke daftar 2027 mengisyaratkan pembahasan belum selesai pada awal Desember, tetapi ini bukan bukti status akhir.

### Gaps
- Tidak ada sumber sesudah 17 Desember 2026 tentang hasil akhirnya.
- Naskah RUU tidak dapat diunduh (403), jadi dampaknya pada Pasal 42/43 tidak diketahui.

## 4. Apakah situs web wajib tanda tashih LPMQ?

### Takeaway
Secara teks, PMA 44/2016 mencakup mushaf digital, termasuk sebagian surah/ayat, dan mewajibkan Surat Tanda Tashih. Situs web tidak disebut eksplisit dan pengawasan digital dilaporkan lemah, sehingga penerapannya pada situs berita yang menampilkan Al-Qur'an harus ditanyakan ke LPMQ. Tarif resmi yang relevan: Rp1.000.000 + Rp500.000 untuk terjemahan; berlaku 2 tahun.

### Cited Findings
**Aturan**
- [HUKUM] Pasal 1 angka 1: mushaf adalah "lembaran atau media yang berisikan ayat-ayat Al-Qur'an lengkap 30 juz dan/atau bagian dari surah atau ayat-ayatnya, baik cetak maupun digital". — [PMA 44/2016](https://www.peraturan.go.id/files/bn1605-2016.pdf)
- [HUKUM] Pasal 2: setiap mushaf yang diterbitkan, dicetak dan/atau diedarkan di Indonesia "wajib memperoleh Surat Tanda Tashih atau Surat Izin Edar dari LPMQ". — [PMA 44/2016](https://www.peraturan.go.id/files/bn1605-2016.pdf)
- [HUKUM] Pasal 1 angka 5-6: Penerbit = lembaga pemerintah/non-pemerintah yang bergerak dalam pengadaan dan penggandaan mushaf; Penerbitan = pencetakan, penggandaan, dan penyebaran. — [PMA 44/2016](https://www.peraturan.go.id/files/bn1605-2016.pdf)
- [HUKUM] Pasal 4: penerbitan harus mengacu pada Mushaf Standar Indonesia dan dilakukan setelah mendapat Surat Tanda Tashih; permohonan diajukan Penerbit. Pasal 1 angka 8: pentashihan mencakup terjemah dan tafsir Kemenag. — [PMA 44/2016](https://www.peraturan.go.id/files/bn1605-2016.pdf)
- [HUKUM] Pasal 6: penerbit harus punya penanggung jawab beragama Islam dan tenaga ahli Al-Qur'an. Pasal 7: serahkan paling sedikit 1 produk digital ke LPMQ. Pasal 16: berlaku 2 tahun, dapat diperpanjang; perubahan materi/desain berarti proses dari awal. — [PMA 44/2016](https://www.peraturan.go.id/files/bn1605-2016.pdf)
- [HUKUM] Pasal 20: sanksi administratif berupa teguran, peringatan, penarikan/pelarangan edar, pencabutan surat. Tidak ada pidana atau denda dalam PMA ini. — [PMA 44/2016](https://www.peraturan.go.id/files/bn1605-2016.pdf)
- [HUKUM, juknis] Kep. Kabalitbang 54/2017: pengawasan mushaf digital dilakukan dengan mengunduh dan meneliti mushaf; sanksi dijatuhkan berjenjang. — [Juknis 54/2017](https://tashih.kemenag.go.id/uploads/1/2018-05/sk_juknis_pembinaan_dan_pengawasan_mushaf.pdf)
- [HUKUM, juknis] Kep. Kabalitbang 55/2017: sasaran verifikasi mencakup master cetak maupun digital; tidak lolos bila tidak sesuai pedoman Mushaf Standar. — [Juknis 55/2017](https://tashih.kemenag.go.id/uploads/1/2018-05/sk_juknis_verifikasi_master_mushaf.pdf)
- [RESMI] PMA 44/2016 berstatus "Berlaku" di database BPK; pencarian "mushaf" di sana tidak menampilkan PMA pengganti. — [BPK](https://peraturan.bpk.go.id/Details/131092/peraturan-menag-no-44-tahun-2016). LPMQ masih mencantumkannya sebagai dasar hukum, bersama KMA 889/2022 tentang Mushaf Standar. — [Standar Pelayanan LPMQ](https://tashih.kemenag.go.id/info-layanan-pentashihan/read/standar-pelayanan-permohonan-surat-tanda-tashih)

**Syarat, waktu, biaya** ([Standar Pelayanan LPMQ](https://tashih.kemenag.go.id/info-layanan-pentashihan/read/standar-pelayanan-permohonan-surat-tanda-tashih))
- [RESMI] Pemohon adalah perusahaan penerbitan, PT perorangan, lembaga pemerintah, atau yayasan yang punya akun penerbit. Perusahaan melampirkan surat pendaftaran, akta notaris, NIB (atau SIUP/TDP), NPWP, KTP penanggung jawab, profil perusahaan.
- [RESMI] Untuk mushaf: surat permohonan, tangkapan layar halaman 3 dan 4, gambar cover, surat pernyataan tashih internal, bukti pendaftaran, dan cetakan (print out) master.
- [RESMI] Verifikasi akun dan pendaftaran masing-masing maksimal 2 hari kerja. "Mushaf Al-Qur'an Digital": 15 hari kerja naskah awal, 7 perbaikan, 3 dumi/perpanjangan. "Al-Qur'an dan Terjemahnya": 22 / 12 / 7 hari kerja.
- **Konflik sumber:** FAQ LPMQ menyebut maksimal 30 hari kerja (digital) dan 45 hari kerja (dengan terjemah). — [FAQ LPMQ](https://tashih.kemenag.go.id/faq). PMA Pasal 14 menyebut proses paling singkat 1 bulan atau disesuaikan. — [PMA 44/2016](https://www.peraturan.go.id/files/bn1605-2016.pdf)
- [RESMI] PNBP (PP 59/2018): mushaf Rp1.000.000 per surat; tiap tambahan materi Rp500.000. Contoh LPMQ: 30 juz + terjemah + transliterasi + tajwid warna = Rp2.500.000. Kaligrafi, Juz 'Amma/surah pendek Rp500.000. Bayar dalam 7 hari kalender sejak kode billing terbit.

**Praktik digital**
- [SEKUNDER] Studi 2025: hanya lima aplikasi Android yang disebut bersertifikat; kerangka kebijakan menyeluruh untuk platform digital belum ada. — [Jurnal Al-Bayan 2025](https://journal.uinsgd.ac.id/index.php/Al-Bayan/article/view/42074)
- [SEKUNDER] Studi 2021: LPMQ berwenang atas Al-Qur'an digital, tetapi aturannya belum rinci dan pengawasan masih terfokus pada cetak. — [J-PAI UIN Malang](https://ejournal.uin-malang.ac.id/index.php/jpai/article/view/13425)

### Inferences
- Pembacaan harfiah mencakup halaman web 30 juz: media digital berisi ayat yang disebarkan. Argumen sebaliknya: perusahaan berita mungkin bukan "Penerbit" menurut Pasal 1 angka 5, dan banyak pasal berorientasi cetak. Tidak ada penegasan resmi yang ditemukan untuk situs web, jadi jangan nyatakan "wajib" atau "tidak wajib" sebagai kepastian.
- Teks Arab + terjemahan Kemenag kemungkinan Rp1.500.000 per surat (Rp1.000.000 + Rp500.000). Hitungan ini dari pola tarif, bukan kuotasi LPMQ.
- **Kendala penting:** teks Tanzil Uthmani bukan Mushaf Standar Indonesia (beda tanda baca, waqaf, rasm tertentu). Bila akan mengajukan tashih, naskah yang tidak mengikuti Mushaf Standar bisa tidak lolos verifikasi. Rencana tashih sebaiknya menentukan sumber teks sejak awal; tanyakan sumber digital Mushaf Standar ke LPMQ.
- Jangan menulis "sudah ditashih" atau menampilkan logo Kemenag/LPMQ hanya karena memakai data berlabel Kemenag; surat tashih tidak dapat dialihkan dan harus sesuai peruntukan.

### Gaps
- Tidak ditemukan daftar situs web (bukan aplikasi) yang sudah bertanda tashih, atau contoh sanksi terhadap situs.
- Isi KMA 889/2022 dan Surat Edaran 2014 (pindaian tanpa teks) tidak terbaca.
- Lampiran PP 59/2018 berupa gambar; angka tarif diambil dari halaman LPMQ yang mengutipnya.

## 5. QuranEnc dan terjemahan Indonesia lain

### Takeaway
QuranEnc memberi izin publikasi ulang yang paling jelas untuk terjemahan Indonesia, tanpa larangan komersial eksplisit, dengan syarat tidak diubah, sumber dan versi disebut, serta selalu diperbarui. Tanzil membatasi terjemahannya untuk non-komersial.

### Cited Findings
- [RESMI] QuranEnc mengizinkan unduh dan publikasi ulang dengan syarat: tanpa perubahan/penambahan/penghapusan; menyebut penerbit dan QuranEnc.com; mencantumkan nomor versi; menyampaikan catatan ke QuranEnc; memperbarui ke versi terbaru; tidak ada iklan yang tidak pantas saat menampilkan terjemahan. Mengunduh berarti menerima syarat. — [QuranEnc](https://quranenc.com/en/home)
- Tiga terjemahan Indonesia di API QuranEnc ([daftar API](https://quranenc.com/api/v1/translations/list/id)):

| Key | Judul | Versi | Penerbit menurut QuranEnc |
|---|---|---|---|
| `indonesian_sabiq` | Sabiq Company | 1.1.3 | Sabiq Company, di bawah supervisi Rowwad Translation Center |
| `indonesian_affairs` | Ministry of Religious Affairs | 1.0.1 | Kementerian Agama RI, dikembangkan di bawah supervisi Rowwad |
| `indonesian_complex` | The Complex | 1.0.1 | Deskripsinya menulis Kementerian Agama RI, walau judulnya "The Complex" |

- Data tersedia sebagai CSV, XML, Excel, dan SQLite. — [daftar API](https://quranenc.com/api/v1/translations/list/id)
- [RESMI] Terjemahan di Tanzil hanya untuk tujuan non-komersial; pemakaian lain perlu izin penerjemah/penerbit. Jika memakai lebih dari tiga terjemahan, wajib menautkan halaman itu. — [Tanzil Translations](https://tanzil.net/trans/)
- Terjemahan Indonesia di Tanzil: `id.indonesian` (Kementerian Agama), `id.muntakhab` (Quraish Shihab dkk.), `id.jalalayn` (Tafsir Jalalayn). — [Tanzil Translations](https://tanzil.net/trans/)
- [RESMI] Quran Foundation: hak dan lisensi berbeda per edisi terjemahan. — [Developer Terms](https://api-docs.quran.foundation/legal/developer-terms/)

### Inferences
- "Iklan yang tidak pantas" tidak didefinisikan QuranEnc. Paling aman: tidak ada iklan di halaman Al-Qur'an, dan kategori judi/pinjaman/dewasa diblokir di seluruh situs.
- `indonesian_sabiq` adalah pilihan dengan izin tertulis paling bersih karena tidak bergantung pada tafsir Pasal 43. Namun ini bukan terjemahan Kemenag, dan pembaca Indonesia mungkin lebih mengenal versi Kemenag.
- `indonesian_affairs` punya izin dari QuranEnc, tetapi tidak ada bukti yang ditemukan bahwa Kemenag memberi QuranEnc hak melisensikan ulang. Teksnya "dikembangkan" di bawah Rowwad, jadi jangan dianggap identik dengan edisi 2019 tanpa perbandingan.
- Situs berita beriklan sebaiknya menghindari terjemahan dari Tanzil. Syarat Tanzil ini tidak mengikat bila teks yang sama didapat sah dari sumber lain.

### Gaps
- QuranEnc tidak menyebut "komersial" sama sekali; diamnya bukan izin eksplisit.
- Keaslian tiap terjemahan terhadap edisi cetak tidak diuji di sini.

## 6. Adakah terjemahan Indonesia domain publik atau berlisensi terbuka?

### Takeaway
Tidak ditemukan terjemahan Indonesia lengkap dengan lisensi terbuka baku (mis. CC BY) dari pemegang haknya, atau yang domain publiknya terbukti jelas.

### Cited Findings
- [SEKUNDER] Kontributor Wikisumber menilai terjemahan Mahmud Yunus dan H.B. Jassin belum bebas hak cipta. — [Diskusi Wikisumber](https://id.wikisource.org/wiki/Pembicaraan:Al-Qur%27an)
- Wikisumber memuat terjemahan Kemenag dan menandai pindaiannya domain publik. — [Berkas Wikisumber](https://id.wikisource.org/wiki/Berkas:Al-Qur'an_dan_Terjemahannya.djvu)

### Inferences
- Lisensi CC BY-SA pada teks Wikisumber tidak menciptakan hak yang tidak dimiliki pengunggah atas terjemahan aslinya.
- Lisensi MIT/ISC pada repositori GitHub hanya mencakup kode/data milik pembuat repo, bukan otomatis terjemahan di dalamnya.
- Terjemahan lama mungkin sudah lewat 50 tahun sejak pengumuman (Pasal 59), tetapi butuh bukti tanggal terbit, edisi, dan aturan peralihan. Jangan diandalkan tanpa ahli hukum.

### Gaps
- Status terjemahan A. Hassan, Mahmud Yunus, dan edisi awal Departemen Agama tidak terverifikasi dengan sumber primer.

## 7. Font

### Takeaway
Scheherazade New dan Amiri/Amiri Quran berlisensi SIL OFL 1.1 dan aman disajikan sendiri di situs komersial. Font King Fahd Complex (KFGQPC) punya keterangan lisensi yang saling bertentangan.

### Cited Findings
- [RESMI] Scheherazade New bebas dipakai, diubah, dan disebarkan menurut SIL OFL; rilis terbaru 4.500 (15 April 2026). — [SIL](https://software.sil.org/scheherazade/). Nama terlindung: "Scheherazade" dan "SIL". — [OFL.txt](https://raw.githubusercontent.com/silnrsi/font-scheherazade/master/OFL.txt)
- [RESMI] Proyek Amiri berlisensi SIL OFL 1.1. OFL mengizinkan memakai, menanam, mengubah, menyebarkan, dan menjual bersama perangkat lunak; font tidak boleh dijual sendirian; pemberitahuan hak cipta dan lisensi harus disertakan; versi ubahan tidak boleh memakai nama terlindung (bila ada). — [Amiri OFL.txt](https://raw.githubusercontent.com/aliftype/amiri/main/OFL.txt)
- KFGQPC versi ketat: font milik King Fahd Complex dan tidak boleh digandakan/diubah tanpa persetujuan tertulis. — [ScanCode LicenseDB](https://scancode-licensedb.aboutcode.org/kfgqpc-uthmanic-script-hafs.LICENSE)
- KFGQPC versi longgar: "Usage Rights" yang dikutip komunitas Wikimedia mengizinkan penyalinan, distribusi, dan pemakaian gratis termasuk komersial. Wikimedia tetap menolak karena bukan lisensi sumber terbuka. — [Wikimedia T301871](https://phabricator.wikimedia.org/T301871)
- [RESMI] Font lewat Quran Foundation boleh di-cache/dibundel bila punya akun Developer Console aktif dan mencantumkan kredit; hanya sebagai bagian terpadu aplikasi. — [Developer Terms](https://api-docs.quran.foundation/legal/developer-terms/)

### Inferences
- Pilih Scheherazade New atau Amiri Quran, simpan OFL.txt bersama berkas font. Subset/konversi font bisa dianggap versi ubahan; untuk Scheherazade, gunakan berkas WOFF2 resmi atau ganti nama jika diubah.
- Hindari font KFGQPC sampai ketentuan resminya terbaca langsung untuk versi yang dipakai.

### Gaps
- Halaman resmi "Usage Rights" KFGQPC tidak dapat dibuka.

## 8. Ringkasan praktis untuk pemilik situs (inferensi)

### Takeaway
Paket berisiko terendah: teks Tanzil tanpa perubahan + `indonesian_sabiq` dari QuranEnc + font OFL, halaman tanpa iklan. Jika ingin terjemahan Kemenag, tanyakan LPMQ lebih dulu.

### Cited Findings
| Bagian | Boleh sekarang? | Syarat utama | Dasar |
|---|---|---|---|
| (a) Teks Arab Tanzil | Ya dari sisi lisensi; status tashih terpisah | Verbatim, kredit, tautan, notis hak cipta | [Tanzil](https://tanzil.net/docs/text_license) |
| (b) Terjemahan Kemenag | Ada dasar hukum kuat, belum pasti | Konfirmasi LPMQ; sebut edisi; jangan ubah | [UU 28/2014 Ps. 43 b](https://jdih.kemenkeu.go.id/download/0751e9af-b7ce-4d05-87e0-6bd95b373ea7/28TAHUN2014UU.pdf) |
| (c) QuranEnc (Sabiq) | Ya menurut syarat QuranEnc | Tidak diubah, sumber + versi, selalu terbaru, tanpa iklan tak pantas | [QuranEnc](https://quranenc.com/en/home) |
| (c) Terjemahan dari Tanzil | Tidak untuk pemakaian komersial tanpa izin | Izin penerjemah/penerbit | [Tanzil](https://tanzil.net/trans/) |
| (d) Scheherazade New / Amiri | Ya | Sertakan lisensi OFL | [SIL](https://software.sil.org/scheherazade/), [Amiri](https://raw.githubusercontent.com/aliftype/amiri/main/OFL.txt) |

### Inferences
- Izin hak cipta dan tashih adalah dua hal berbeda. Lisensi Tanzil atau QuranEnc tidak menggantikan tanda tashih.
- Sediakan halaman/kaki "Sumber" berisi: Tanzil + tautan + notis; nama terjemahan, penerbit, versi, tautan QuranEnc; lisensi font; kanal laporan kesalahan.

### Gaps
- Keputusan akhir soal (b) dan soal kewajiban tashih untuk situs web hanya dapat dipastikan lewat jawaban tertulis LPMQ/Kemenag atau penasihat hukum.
