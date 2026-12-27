<?php

use App\Quran\Quran;

test('daftar surah memuat 114 tautan dan tanpa cookie', function () {
    $r = $this->get('/quran')->assertOk()->assertSee('Al-Mulk')->assertSee('Hidangan, 120 ayat');
    expect(substr_count($r->getContent(), 'class="surah"'))->toBe(114)
        ->and($r->headers->getCookies())->toBe([])
        ->and($r->headers->get('Cache-Control'))->toContain('public');
});

test('teks setiap ayat di halaman sama persis dengan sumber', function () {
    $sumber = json_decode(file_get_contents(base_path('tests/sumber-quran/arab.json')), true);
    $judul = [];
    foreach ($sumber as $s) {
        $html = $this->get("/quran/{$s['id']}")->assertOk()->getContent();
        preg_match_all('#class="arab mt-1">(.*?)</p>#s', $html, $m);
        expect(array_map('html_entity_decode', $m[1]) === array_column($s['verses'], 'text'))->toBeTrue("surah {$s['id']}")
            ->and(substr_count($html, '<p lang="ar" dir="rtl"'))->toBe(count($s['verses']) + (in_array($s['id'], [1, 9]) ? 0 : 1));
        preg_match('#<title>(.*?)</title>#', $html, $t);
        $judul[] = $t[1];
    }
    expect(array_unique($judul))->toHaveCount(114);
});

test('arti dan catatan tampil, beserta kredit yang diwajibkan', function () {
    $this->get('/quran/1')->assertSee('Pemilik hari pembalasan.[1]')->assertSee('[1] Yaumiddīn')
        ->assertSee('Kementerian Agama RI')->assertSee('QuranEnc.com')->assertSee('versi 1.0.1');
});

test('terjemahan bisa dimatikan di semua tempat', function () {
    config(['quran.terjemahan' => false]);
    $this->get('/quran/1')->assertOk()->assertDontSee('Pemilik hari pembalasan')->assertDontSee('Yaumiddīn')
        ->assertDontSee('Sembunyikan arti')->assertDontSee('QuranEnc')->assertDontSee('Artinya');
    $this->getJson('/quran/1/4.json')->assertOk()->assertJson(['arti' => null]);
    $this->get('/tentang')->assertDontSee('QuranEnc');
    $this->get('/quran')->assertDontSee('terjemahan');
});

test('tautan surah sebelum dan sesudah', function () {
    $this->get('/quran/1')->assertDontSee('rel="prev"', false)->assertSee('rel="next"', false);
    $this->get('/quran/67')->assertSee('/quran/66"', false)->assertSee('/quran/68"', false);
    $this->get('/quran/114')->assertSee('rel="prev"', false)->assertDontSee('rel="next"', false);
});

test('satu ayat sebagai JSON', function () {
    $this->getJson('/quran/67/3.json')->assertOk()
        ->assertExactJson(['surah' => 67, 'ayat' => 3, 'nama' => 'Al-Mulk', 'arab' => (new Quran)->ayat(67)[2]['arab'], 'arti' => (new Quran)->ayat(67)[2]['arti']]);
});

test('alamat yang salah menjadi 404 dengan tautan ke daftar surah', function (string $url) {
    $this->get($url)->assertNotFound()->assertSee('Daftar surah');
})->with(['/quran/0', '/quran/115', '/quran/067', '/quran/al-mulk', '/quran/67/31.json', '/quran/67/0.json']);

test('sitemap memuat semua surah', function () {
    $this->get('/sitemap.xml')->assertSee('https://uji.test/quran</loc>', false)->assertSee('https://uji.test/quran/114</loc>', false);
});
