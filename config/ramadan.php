<?php

// Satu-satunya tempat mengatur Ramadan. Setelah sidang isbat: sesuaikan 'mulai',
// ubah 'sudah_pasti' menjadi true, lalu jalankan `php artisan imsakiyah:pdf`.
return [
    'mulai' => '2027-02-08',
    'hijriah' => 1448,
    'jumlah_hari' => 30,
    'sudah_pasti' => false,
];
