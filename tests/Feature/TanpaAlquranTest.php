<?php

beforeEach(fn () => config(['quran.aktif' => false]));

it('menutup semua alamat Alquran', function (string $alamat) {
    $this->get($alamat)->assertNotFound();
})->with(['/quran', '/quran/67', '/quran/67/3.json']);

it('tidak menyebut Alquran di halaman lain', function (string $alamat) {
    $isi = $this->get($alamat)->getContent();
    expect($isi)->not->toContain('/quran')->not->toContain('Alquran')->not->toContain('surah');
})->with(['/', '/jadwal/kota-malang', '/imsakiyah/kota-malang', '/tentang', '/luring', '/sitemap.xml', '/tidak-ada']);

it('tidak menyimpan halaman Alquran untuk mode offline', function () {
    expect($this->get('/sw.js')->assertOk()->getContent())->toContain('["/luring","/"]')->not->toContain('["/luring","/","/quran"]');
});

it('tidak menawarkan Alquran di pintasan aplikasi', function () {
    expect($this->get('/manifest.webmanifest')->assertOk()->getContent())->not->toContain('quran')->not->toContain('Alquran')->toContain('/imsakiyah');
});
