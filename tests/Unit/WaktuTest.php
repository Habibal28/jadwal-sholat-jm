<?php

use App\Jadwal\Waktu;
use Carbon\CarbonImmutable;

$data = json_decode(file_get_contents(__DIR__.'/../fixtures/waktu.json'), true);

test('salat berikutnya', function (array $k) use ($data) {
    $h = Waktu::hitung($data['hari'], CarbonImmutable::parse($k['wib'], 'Asia/Jakarta')->utc());
    expect($h['berikut'])->toMatchArray(['nama' => $k['nama'], 'jam' => $k['jam'], 'sisa' => $k['sisa'], 'tanggal' => $k['tanggal']]);
    $aktif = array_values(array_filter($h['baris'], fn ($b) => $b['keadaan'] === 'berikut'));
    expect($aktif)->toHaveCount(1)->and($aktif[0]['jam'])->toBe($k['jam']);
})->with(array_combine(array_column($data['kasus'], 'wib'), array_map(fn ($k) => [$k], $data['kasus'])));

test('akhir data tidak meminjam jam tahun lain', function () use ($data) {
    $h = Waktu::hitung($data['hari'], CarbonImmutable::parse('2027-12-31 21:00', 'Asia/Jakarta'));
    expect($h['ada'])->toBeTrue()->and($h['berikut'])->toBeNull();
    expect(Waktu::hitung($data['hari'], CarbonImmutable::parse('2028-01-01 08:00', 'Asia/Jakarta'))['ada'])->toBeFalse();
});

test('format tanggal', function () {
    expect(Waktu::panjang('2026-12-28'))->toBe('Senin, 28 Desember 2026')
        ->and(Waktu::pendek('2026-12-28'))->toBe('Senin, 28 Des 2026')
        ->and(Waktu::ringkas('2027-02-08'))->toBe('Sen 8 Feb')
        ->and(Waktu::tanggalBulan('2027-02-08'))->toBe('8 Februari');
});
