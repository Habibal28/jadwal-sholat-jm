<?php

function berkasAset(string $isi): array
{
    preg_match('/const ASET = (\[.*?\]);/', $isi, $m);

    return json_decode($m[1], true);
}

test('service worker tidak di-cache dan semua asetnya ada', function () {
    $r = $this->get('/sw.js')->assertOk()->assertHeader('Content-Type', 'text/javascript; charset=utf-8');
    expect($r->headers->get('Cache-Control'))->toContain('no-cache')
        ->and($r->getContent())->not->toContain('__VERSI__')->not->toContain('__ASET__');
    $aset = berkasAset($r->getContent());
    expect(count($aset))->toBeGreaterThanOrEqual(7);
    foreach ($aset as $a) {
        expect(is_file(public_path($a)) || $this->get($a)->isOk())->toBeTrue($a);
    }
});

test('versi simpanan berubah saat terjemahan dimatikan, supaya arti lama ikut terhapus', function () {
    $versi = fn () => preg_match("/VERSI = '(\w{12})'/", $this->get('/sw.js')->getContent(), $m) ? $m[1] : null;
    $lama = $versi();
    config(['quran.terjemahan' => false]);
    expect($lama)->not->toBeNull()->and($versi())->not->toBe($lama);
});

test('PWA=false mencabut service worker', function () {
    config(['situs.pwa' => false]);
    $this->get('/sw.js')->assertOk()->assertSee('registration.unregister()', false)->assertDontSee('respondWith');
});

test('manifest sah dan ukuran ikonnya benar', function () {
    $m = json_decode($this->get('/manifest.webmanifest')->assertOk()->getContent(), true, flags: JSON_THROW_ON_ERROR);
    expect($m['start_url'])->toBe('/')->and($m['display'])->toBe('standalone');
    foreach ($m['icons'] as $i) {
        [$l, $t] = getimagesize(public_path($i['src']));
        expect("{$l}x$t")->toBe($i['sizes']);
    }
    $this->get('/tentang')->assertSee('rel="manifest"', false)->assertSee('apple-touch-icon');
    $this->get('/luring')->assertOk()->assertSee('noindex')->assertSee('belum tersimpan');
});
