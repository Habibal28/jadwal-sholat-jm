<?php

return [
    // Kosong: halaman /statistik tidak ada (404), kecuali di komputer lokal. Pencatatan tetap jalan.
    'sandi' => env('STATISTIK_SANDI'),
    'folder' => storage_path('app/statistik'),
    'batas_berkas' => 50 * 1024 * 1024, // per hari, supaya disk tidak bisa dipenuhi orang iseng
];
