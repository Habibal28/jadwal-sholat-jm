<?php

return [
    // Selama false, semua bagian Alquran tersembunyi. Nyalakan setelah LPMQ menjawab.
    'aktif' => (bool) env('ALQURAN', false),

    // Saklar terjemahan (PRD Q9). Kalau false, arti tidak tampil dan tidak bisa diambil dari mana pun.
    'terjemahan' => (bool) env('QURAN_TERJEMAHAN', true),

    // Sumber dikunci dengan SHA-256. Kalau isinya berubah, impor berhenti sampai diperiksa orang.
    'sumber' => [
        'arab' => [
            'berkas' => 'arab.json',
            'url' => 'https://quran-json.risanb.com/text/kemenag/quran.json',
            'sha256' => 'f2ba9ac88f7508bb091cf4ec1593fc4af2a51f554859cf93223abeaf7f3d1d95',
        ],
        'arti' => [
            'berkas' => 'arti.csv',
            'url' => 'https://quranenc.com/downloads/csv/indonesian_affairs_v1.0.1-csv.1.csv',
            'sha256' => '2128f33fe41e683af4abe78090f0e35b5283514260896c7f1ba9eefe0b31a80d',
        ],
        'nama' => [
            'berkas' => 'nama.json',
            'url' => 'https://equran.id/api/v2/surat',
            'sha256' => 'ec07f4ff96c506fc6010f71b34ff00b47a9218cc29c3cb9b22c4f6353a7bbab1',
        ],
        'nama_arab' => [
            'berkas' => 'nama-arab.json',
            'url' => 'https://quran-json.risanb.com/chapters.json',
            'sha256' => 'e8d88227dc2e7f1957886c76b72258c69f1d23f2f522afa9283a5837368d4a63',
        ],
    ],

    'versi_arti' => '1.0.1',
    'kunci_arti' => 'indonesian_affairs',
    'daftar_versi' => 'https://quranenc.com/api/v1/translations/list/id',
];
