<?php

use App\Console\Commands\ImporJadwal;
use App\Jadwal\Jadwal;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Sleep;

test('38 kota punya data lengkap', function () {
    $kota = app(Jadwal::class)->semuaKota();
    expect($kota)->toHaveCount(38);
    foreach (array_keys($kota) as $slug) {
        $isi = json_decode(file_get_contents(public_path("data/jadwal/$slug/2027.json")), true);
        expect($isi['kota'])->toBe($slug)->and($isi['tahun'])->toBe(2027)->and($isi['kolom'])->toBe(Jadwal::KOLOM);
        ImporJadwal::periksa($isi['jadwal'], 2027);
        expect(app(Jadwal::class)->hari($slug, '2026-12-01'))->toHaveCount(8);
    }
});

test('data yang tidak ada bernilai null', function () {
    $j = app(Jadwal::class);
    expect($j->hari('kota-surabaya', '2028-01-01'))->toBeNull()
        ->and($j->hari('kota-jakarta', '2027-01-01'))->toBeNull()
        ->and($j->hari('../jadwal/kota-surabaya', '2027-01-01'))->toBeNull();
});

function setahun(): array
{
    return json_decode(file_get_contents(public_path('data/jadwal/kota-surabaya/2027.json')), true)['jadwal'];
}

test('pemeriksaan menolak data rusak', function (Closure $rusak, string $pesan) {
    $hari = setahun();
    $rusak($hari);
    expect(fn () => ImporJadwal::periksa($hari, 2027))->toThrow(RuntimeException::class, $pesan);
})->with([
    'hari hilang' => [function (&$h) {
        unset($h['2027-06-05']);
    }, 'data 2027-06-05 tidak ada'],
    'hari berlebih' => [function (&$h) {
        $h['2028-01-01'] = $h['2027-01-01'];
    }, 'jumlah hari'],
    'urutan' => [function (&$h) {
        $h['2027-01-01'][1] = '05:30';
    }, 'urutan waktu'],
    'lompatan' => [function (&$h) {
        $h['2027-03-03'][7] = '19:30';
    }, 'lompatan'],
    'jam kosong' => [function (&$h) {
        $h['2027-01-01'][3] = '';
    }, 'jam tidak sah'],
]);

test('impor yang gagal di tengah tidak mengubah berkas', function () {
    Sleep::fake();
    Http::fake(fn () => Http::response(['data' => ['prov' => 'JAWA TIMUR', 'jadwal' => []]]));
    $berkas = public_path('data/jadwal/kota-surabaya/2027.json');
    $lama = md5_file($berkas);
    $this->artisan('jadwal:impor 2027')->expectsOutputToContain('Tidak ada berkas yang diubah')->assertFailed();
    expect(md5_file($berkas))->toBe($lama);
    $this->artisan('jadwal:impor abc')->assertFailed();
});

test('impor yang berhasil menghasilkan berkas yang sama dengan sumber', function () {
    Sleep::fake();
    $folder = sys_get_temp_dir().'/impor-'.uniqid();
    app()->usePublicPath($folder);
    $asli = base_path('public/data/jadwal');
    $slug = array_column(app(Jadwal::class)->semuaKota(), 'slug', 'id_sumber');
    $sumber = ['imsak', 'subuh', 'terbit', 'dhuha', 'dzuhur', 'ashar', 'maghrib', 'isya'];
    Http::fake(function ($r) use ($asli, $slug, $sumber) {
        [$id, $bulan] = array_slice(explode('/', parse_url($r->url(), PHP_URL_PATH)), -2);
        $hari = json_decode(file_get_contents("$asli/{$slug[$id]}/2027.json"), true)['jadwal'];
        $isi = array_filter($hari, fn ($t) => str_starts_with($t, $bulan), ARRAY_FILTER_USE_KEY);

        return Http::response(['data' => ['prov' => 'JAWA TIMUR', 'jadwal' => array_map(fn ($w) => array_combine($sumber, $w), $isi)]]);
    });
    $this->artisan('jadwal:impor 2027')->assertSuccessful();
    expect(json_decode(file_get_contents("$folder/data/jadwal/kota-malang/2027.json"), true))
        ->toBe(json_decode(file_get_contents("$asli/kota-malang/2027.json"), true));
    File::deleteDirectory($folder);
});
