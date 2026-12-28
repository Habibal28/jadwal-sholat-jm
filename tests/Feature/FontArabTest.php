<?php

use Illuminate\Support\Facades\Vite;

const FONT_ARAB = 'resources/fonts/lpmq-isep-misbah.woff2';

it('memakai font resmi Lajnah tanpa diubah', function () {
    // Berkas asli dari quran.kemenag.go.id. Kalau diganti, periksa ulang kelengkapan tanda bacanya.
    expect(hash_file('sha256', base_path(FONT_ARAB)))->toBe('01b53fe8f37bb203cd4689a27b25815fa045b3ba6c50a686ea738116d5b24f16');
});

it('hasil build memuat font yang sama', function () {
    $manifes = json_decode(file_get_contents(public_path('build/manifest.json')), true);
    expect($manifes)->toHaveKey(FONT_ARAB);
    expect(hash_file('sha256', public_path('build/'.$manifes[FONT_ARAB]['file'])))->toBe(hash_file('sha256', base_path(FONT_ARAB)));
    expect(array_filter(array_keys($manifes), fn ($k) => str_contains($k, 'scheherazade')))->toBe([]);
});

it('halaman baca memuat font lebih awal dan halaman Tentang menyebut asalnya', function () {
    $this->get('/quran/1')->assertOk()->assertSee(Vite::asset(FONT_ARAB), false);
    $this->get('/tentang')->assertOk()->assertSee('LPMQ Isep Misbah')->assertDontSee('Scheherazade');
});
