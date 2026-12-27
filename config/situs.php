<?php

return [
    'kota_bawaan' => 'kota-surabaya',
    'kota_lain' => ['kabupaten-banyuwangi', 'kota-malang', 'kabupaten-pacitan', 'kota-surabaya'],
    'kontak' => env('KONTAK_EMAIL'),
    'situs_utama' => env('SITUS_UTAMA'),
    // false: /sw.js mencabut dirinya dari perangkat pengunjung. Untuk keadaan darurat.
    'pwa' => (bool) env('PWA', true),
];
