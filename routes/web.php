<?php

use App\Http\Controllers\HalamanController;
use App\Http\Middleware\HanyaLokal;
use Illuminate\Support\Facades\Route;

// Tanpa grup 'web': situs ini tidak memakai session atau cookie, supaya bisa di-cache.
Route::controller(HalamanController::class)->group(function () {
    Route::middleware('cache.headers:public;max_age=300;etag')->group(function () {
        Route::get('/', 'beranda')->name('beranda');
        Route::get('/jadwal/{kota}', 'jadwal')->name('jadwal');
        Route::get('/imsakiyah/{kota?}', 'imsakiyah')->name('imsakiyah');
    });
    Route::middleware('cache.headers:public;max_age=3600')->group(function () {
        Route::get('/jadwal/{kota}/pengingat.ics', 'pengingat')->name('pengingat');
        Route::get('/tentang', 'tentang')->name('tentang');
        Route::get('/sitemap.xml', 'sitemap');
        Route::get('/robots.txt', 'robots');
    });
    Route::get('/komponen', 'komponen')->middleware(HanyaLokal::class);
});
