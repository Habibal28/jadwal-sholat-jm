<?php

use App\Quran\Quran;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;

function sumberArab(): array
{
    return json_decode(file_get_contents(base_path('tests/sumber-quran/arab.json')), true);
}

test('berkas sumber sama dengan yang sudah diperiksa', function () {
    foreach (config('quran.sumber') as $s) {
        expect(hash_file('sha256', base_path('tests/sumber-quran/'.$s['berkas'])))->toBe($s['sha256']);
    }
});

test('114 surah, 6.236 ayat, teks Arab sama persis dengan sumber', function () {
    $quran = new Quran;
    $jumlah = 0;
    expect(array_keys($quran->daftar()))->toBe(range(1, 114));
    foreach (sumberArab() as $s) {
        $hasil = array_column($quran->ayat($s['id']), 'arab');
        expect($hasil === array_column($s['verses'], 'text'))->toBeTrue("surah {$s['id']} berubah")
            ->and($quran->daftar()[$s['id']]['jumlah'])->toBe(count($hasil));
        $jumlah += count($hasil);
    }
    expect($jumlah)->toBe(6236);
});

test('arti dan catatan sama persis dengan CSV, dibaca dengan cara lain', function () {
    // Sengaja tidak memakai fgetcsv seperti importir.
    $csv = file_get_contents(base_path('tests/sumber-quran/arti.csv'));
    $n = preg_match_all('/^\d+,(\d+),(\d+),("(?:[^"]|"")*"|[^,\r\n]*),("(?:[^"]|"")*"|[^\r\n]*)\r?$/m', $csv, $m, PREG_SET_ORDER);
    expect($n)->toBe(6236);
    $buka = fn ($s) => str_starts_with($s, '"') ? str_replace('""', '"', substr($s, 1, -1)) : $s;
    $quran = new Quran;
    $surah = [];
    $catatan = 0;
    foreach ($m as [, $s, $a, $arti, $c]) {
        $ayat = ($surah[$s] ??= $quran->ayat((int) $s))[$a - 1];
        expect($ayat['arti'] === $buka($arti) && $ayat['catatan'] === $buka($c))->toBeTrue("arti $s:$a berubah");
        $catatan += $ayat['catatan'] !== '';
    }
    expect($catatan)->toBeGreaterThan(800);
});

test('basmalah disalin dari 1:1, kecuali surah 1 dan 9, dan tidak menempel di ayat 1', function () {
    $quran = new Quran;
    $basmalah = sumberArab()[0]['verses'][0]['text'];
    foreach (range(1, 114) as $n) {
        expect($quran->basmalah($n))->toBe(in_array($n, [1, 9]) ? null : $basmalah);
        if ($n > 1) {
            expect(str_starts_with($quran->ayat($n)[0]['arab'], $basmalah))->toBeFalse();
        }
    }
});

test('impor ulang menghasilkan berkas yang sama', function () {
    $ke = sys_get_temp_dir().'/quran-'.uniqid();
    $this->artisan('quran:impor', ['--ke' => $ke])->assertSuccessful();
    foreach (['surah', ...range(1, 114)] as $f) {
        expect(file_get_contents("$ke/$f.json") === file_get_contents(resource_path("data/quran/$f.json")))->toBeTrue();
    }
    File::deleteDirectory($ke);
});

test('impor menolak sumber yang berubah satu huruf', function () {
    $ke = sys_get_temp_dir().'/quran-'.uniqid();
    Http::fake(['*' => Http::response(file_get_contents(base_path('tests/sumber-quran/arab.json')).' ')]);
    $this->artisan('quran:impor', ['--unduh' => true, '--ke' => $ke])->expectsOutputToContain('Tidak ada berkas yang diubah.')->assertFailed();
    expect(is_dir($ke))->toBeFalse();
});

test('cek versi terjemahan memberi tahu kalau ada yang baru', function (string $versi, int $keluar) {
    Http::fake(['*' => Http::response(['translations' => [['key' => 'indonesian_affairs', 'version' => $versi]]])]);
    $this->artisan('quran:impor', ['--cek' => true])->assertExitCode($keluar);
})->with([['1.0.1', 0], ['1.0.2', 1]]);
