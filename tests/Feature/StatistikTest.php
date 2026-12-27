<?php

use App\Statistik\Statistik;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\File;

beforeEach(function () {
    $this->folder = storage_path('framework/testing/statistik-'.uniqid());
    config(['statistik.folder' => $this->folder, 'statistik.sandi' => 'sandi-uji']);
    $this->travelTo(CarbonImmutable::parse('2026-12-28 23:30', 'Asia/Jakarta'));
    $this->kirim = fn (array $isi, array $kepala = []) => $this->postJson('/statistik', $isi, ['User-Agent' => 'Mozilla/5.0 Chrome/140', ...$kepala]);
    $this->berkas = fn () => File::exists("$this->folder/2026-12-28.jsonl") ? File::lines("$this->folder/2026-12-28.jsonl")->filter()->values()->all() : [];
});
afterEach(fn () => File::deleteDirectory($this->folder));

it('mencatat kunjungan dan bacaan, lalu menjumlahkannya per hari WIB', function () {
    ($this->kirim)(['j' => 'k', 'h' => '/quran/67', 'b' => 1, 'l' => 1, 'r' => 'www.google.com'])->assertNoContent();
    ($this->kirim)(['j' => 'k', 'h' => '/quran/67', 'b' => 0])->assertNoContent();
    ($this->kirim)(['j' => 'b', 'h' => '/quran/67', 'd' => 90, 'a' => 5, 'm' => 1, 'p' => 1])->assertNoContent();
    ($this->kirim)(['j' => 'b', 'h' => '/quran/67', 'd' => 30, 'a' => 2])->assertNoContent();
    ($this->kirim)(['j' => 'b', 'h' => '/tentang', 'd' => 10])->assertNoContent();

    $r = app(Statistik::class)->rentang(7);
    expect($r['total'])->toMatchArray(['pengunjung' => 1, 'dibuka' => 2, 'hp' => 1, 'pembaca' => 1, 'ayat' => 7, 'detik_quran' => 120])
        ->and(array_keys($r['hari']))->toHaveCount(7)->and(array_key_last($r['hari']))->toBe('2026-12-28')
        ->and($r['halaman']['/quran/67'])->toBe(['dibuka' => 2, 'detik' => 120, 'dibaca' => 1, 'ayat' => 7])
        ->and($r['sumber'])->toBe(['www.google.com' => 1]);
});

it('tidak menyimpan alamat IP, peramban, atau cookie', function () {
    $r = $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.9'])->postJson('/statistik', ['j' => 'k', 'h' => '/', 'b' => 1, 'nama' => 'x'], ['User-Agent' => 'Mozilla/5.0 Rahasia']);
    expect($r->headers->getCookies())->toBe([]);
    expect(($this->berkas)())->toBe(['{"j":"k","h":"\/","b":1,"l":0,"r":null}']);
});

it('menolak isi yang tidak dikenal', function (array $isi) {
    ($this->kirim)($isi)->assertStatus(422);
    expect(($this->berkas)())->toBe([]);
})->with([
    'jenis' => [['j' => 'x', 'h' => '/']],
    'surah 115' => [['j' => 'k', 'h' => '/quran/115']],
    'kota karangan' => [['j' => 'k', 'h' => '/jadwal/kota-atlantis']],
    'halaman lain' => [['j' => 'k', 'h' => '/statistik']],
    'baris baru' => [['j' => 'k', 'h' => "/\n{}"]],
    'detik negatif' => [['j' => 'b', 'h' => '/', 'd' => -1]],
    'detik terlalu lama' => [['j' => 'b', 'h' => '/', 'd' => 999999]],
    'ayat kebanyakan' => [['j' => 'b', 'h' => '/quran/112', 'd' => 9, 'a' => 5]],
    'ayat di luar Alquran' => [['j' => 'b', 'h' => '/tentang', 'd' => 9, 'a' => 1]],
]);

it('mengabaikan robot dan kiriman dari situs lain', function (array $kepala) {
    ($this->kirim)(['j' => 'k', 'h' => '/'], $kepala)->assertNoContent();
    expect(($this->berkas)())->toBe([]);
})->with([
    'Googlebot' => [['User-Agent' => 'Mozilla/5.0 (compatible; Googlebot/2.1)']],
    'Lighthouse' => [['User-Agent' => 'Mozilla/5.0 Chrome-Lighthouse']],
    'tanpa nama' => [['User-Agent' => '']],
    'situs lain' => [['Sec-Fetch-Site' => 'cross-site']],
]);

it('membuang sumber yang bukan nama situs', function () {
    ($this->kirim)(['j' => 'k', 'h' => '/', 'r' => '<script>']);
    ($this->kirim)(['j' => 'k', 'h' => '/', 'r' => 'uji.test']);
    expect(app(Statistik::class)->rentang(7)['sumber'])->toBe([]);
});

it('membatasi kiriman beruntun', function () {
    for ($i = 0; $i < 300; $i++) {
        ($this->kirim)(['j' => 'x']);
    }
    ($this->kirim)(['j' => 'k', 'h' => '/'])->assertTooManyRequests();
});

it('mengunci halaman statistik', function () {
    $this->get('/statistik')->assertUnauthorized()->assertHeader('WWW-Authenticate');
    $this->withBasicAuth('admin', 'salah')->get('/statistik')->assertUnauthorized();
    $this->withBasicAuth('admin', 'sandi-uji')->get('/statistik?hari=90')->assertOk()
        ->assertSee('Statistik')->assertSee('noindex')->assertHeader('Cache-Control', 'no-store, private');
});

it('menyembunyikan halaman statistik kalau sandi belum diisi', function () {
    config(['statistik.sandi' => null]);
    $this->get('/statistik')->assertNotFound();
});

it('tetap tampil tanpa data dan dengan baris rusak', function () {
    File::ensureDirectoryExists($this->folder);
    File::put("$this->folder/2026-12-28.jsonl", "{rusak\n".'{"j":"k","h":"\/quran\/18","b":1,"l":0,"r":null}'."\n");
    $this->withBasicAuth('admin', 'sandi-uji')->get('/statistik')->assertOk()->assertSee('Al-Kahf');
    $this->withBasicAuth('admin', 'sandi-uji')->get('/statistik?hari=abc')->assertOk();
});

it('tidak menyebut statistik di sitemap', fn () => $this->get('/sitemap.xml')->assertDontSee('statistik'));
