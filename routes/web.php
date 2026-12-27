<?php

use App\Http\Controllers\HalamanController;
use App\Http\Controllers\StatistikController;
use App\Http\Middleware\AlquranAktif;
use App\Http\Middleware\HanyaLokal;
use App\Http\Middleware\KunciStatistik;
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
        Route::middleware(AlquranAktif::class)->group(function () {
            Route::get('/quran', 'quran')->name('quran');
            Route::get('/quran/{surah}', 'baca')->where('surah', '[1-9]\d{0,2}')->name('baca');
            Route::get('/quran/{surah}/{ayat}.json', 'ayat')->where(['surah' => '[1-9]\d{0,2}', 'ayat' => '[1-9]\d{0,2}']);
        });
        Route::get('/luring', 'luring');
        Route::get('/manifest.webmanifest', 'manifes');
        Route::get('/tentang', 'tentang')->name('tentang');
        Route::get('/sitemap.xml', 'sitemap');
        Route::get('/robots.txt', 'robots');
    });
    Route::get('/sw.js', 'pekerjaLatar');
    Route::get('/komponen', 'komponen')->middleware(HanyaLokal::class);
});

Route::controller(StatistikController::class)->group(function () {
    Route::post('/statistik', 'catat')->middleware('throttle:catat');
    Route::get('/statistik', 'tampil')->middleware(['throttle:statistik', KunciStatistik::class]);
});
