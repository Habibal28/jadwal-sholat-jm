<?php

use App\Jadwal\Jadwal;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\File;

beforeEach(fn () => $this->travelTo(CarbonImmutable::parse('2026-12-28 16:37', 'Asia/Jakarta')));

test('jadwal tampil dari server, tanpa cookie, dan boleh di-cache', function () {
    $r = $this->get('/jadwal/kota-surabaya')->assertOk()
        ->assertSee('<title>Jadwal Salat Kota Surabaya Hari Ini</title>', false)
        ->assertSee('Magrib 1 jam 13 menit lagi')->assertSee('17.50')->assertSee('Senin, 28 Desember 2026')
        ->assertSee('Alquran');
    expect($r->headers->get('Cache-Control'))->toContain('public')->toContain('max-age=300')
        ->and($r->headers->getCookies())->toBe([])
        ->and($r->headers->get('Content-Security-Policy'))->toContain("script-src 'self' 'sha256-")->not->toContain('unsafe');
});

test('beranda menunjuk ke Surabaya sebagai alamat utama', function () {
    $this->get('/')->assertOk()->assertSee('<link rel="canonical" href="https://uji.test/jadwal/kota-surabaya">', false);
});

test('hash CSP cocok dengan skrip di halaman', function () {
    $r = $this->get('/');
    preg_match('#<script>(.*?)</script>#s', $r->getContent(), $m);
    expect($r->headers->get('Content-Security-Policy'))->toContain(base64_encode(hash('sha256', $m[1], true)));
});

test('semua kota punya halaman jadwal dan imsakiyah dengan judul unik', function () {
    $judul = [];
    foreach (array_keys(app(Jadwal::class)->semuaKota()) as $slug) {
        foreach (["/jadwal/$slug", "/imsakiyah/$slug"] as $url) {
            preg_match('#<title>(.*?)</title>#', $this->get($url)->assertOk()->getContent(), $m);
            $judul[] = $m[1];
        }
    }
    expect(array_unique($judul))->toHaveCount(76);
});

test('alamat tidak dikenal menjadi 404 dengan daftar kota', function (string $url) {
    $this->get($url)->assertNotFound()->assertSee('Halaman tidak ditemukan')->assertSee('Kabupaten Sumenep');
})->with(['/jadwal/kota-jakarta', '/imsakiyah/x', '/tidak-ada', '/komponen', '/jadwal/x/pengingat.ics']);

test('tahun tanpa data tidak menampilkan jam apa pun', function () {
    $this->travelTo(CarbonImmutable::parse('2028-01-05 10:00', 'Asia/Jakarta'));
    $isi = $this->get('/jadwal/kota-surabaya')->assertOk()->assertSee('Jadwal tahun 2028 belum tersedia.')->getContent();
    expect(preg_match('/>\d\d\.\d\d</', $isi))->toBe(0);
    $this->get('/jadwal/kota-surabaya/pengingat.ics')->assertNotFound();
});

test('pengingat berisi lima waktu untuk 30 hari dalam UTC', function () {
    $r = $this->get('/jadwal/kota-surabaya/pengingat.ics')->assertOk()->assertHeader('Content-Type', 'text/calendar; charset=utf-8');
    $isi = $r->getContent();
    expect(substr_count($isi, 'BEGIN:VEVENT'))->toBe(150)->and(substr_count($isi, 'TRIGGER:PT0S'))->toBe(150)
        ->and($isi)->toContain("DTSTART:20261228T105000Z\r\n") // Magrib 17.50 WIB
        ->toContain("DTSTART:20261227T205100Z\r\n")             // Subuh 03.51 WIB
        ->not->toContain('Terbit');
    preg_match_all('/UID:(.+)/', $isi, $m);
    expect(array_unique($m[1]))->toHaveCount(150)->and(max(array_map('strlen', explode("\r\n", $isi))))->toBeLessThanOrEqual(75);
});

test('imsakiyah: 30 hari, dan catatan perkiraan mengikuti config', function () {
    $r = $this->get('/imsakiyah/kota-surabaya')->assertSee('Perkiraan awal puasa 8 Februari. Tanggal pasti menunggu sidang isbat.')->assertSee('17.58');
    expect(substr_count($r->getContent(), 'data-tanggal='))->toBe(30);
    config(['ramadan.mulai' => '2027-02-09', 'ramadan.sudah_pasti' => true]);
    $this->get('/imsakiyah/kota-surabaya')->assertDontSee('Perkiraan')->assertSee('data-tanggal="2027-03-10"', false)->assertDontSee('data-tanggal="2027-02-08"', false);
    config(['ramadan.mulai' => '2028-01-28']);
    $this->get('/imsakiyah/kota-surabaya')->assertOk()->assertSee('Imsakiyah tahun 2028 belum tersedia.');
});

test('38 PDF satu halaman', function () {
    $folder = sys_get_temp_dir().'/pdf-'.uniqid();
    $this->artisan('imsakiyah:pdf', ['--ke' => $folder])->assertSuccessful();
    expect(glob("$folder/*.pdf"))->toHaveCount(38);
    foreach (glob("$folder/*.pdf") as $f) {
        expect(preg_match_all('#/Type /Page\b#', file_get_contents($f)))->toBe(1);
    }
    File::deleteDirectory($folder);
});

test('sitemap dan robots memakai APP_URL', function () {
    $this->get('/sitemap.xml')->assertOk()->assertSee('https://uji.test/jadwal/kota-malang')->assertSee('https://uji.test/imsakiyah/kota-malang');
    $this->get('/robots.txt')->assertOk()->assertSee('Sitemap: https://uji.test/sitemap.xml');
});

it('memakai https di semua alamat kalau APP_URL https, juga di belakang proxy', function () {
    $this->get('http://uji.test/jadwal/kota-malang')->assertOk()->assertSee('rel="canonical" href="https://uji.test/jadwal/kota-malang"', false)->assertDontSee('http://uji.test', false);
    $this->get('http://uji.test/sitemap.xml')->assertDontSee('http://uji.test', false);
});
