<?php

namespace App\Http\Controllers;

use App\Jadwal\Imsakiyah;
use App\Jadwal\Jadwal;
use App\Jadwal\Pengingat;
use App\Jadwal\Waktu;
use App\Pwa\PekerjaLatar;
use App\Quran\Quran;
use Carbon\CarbonImmutable;

class HalamanController
{
    public function __construct(private Jadwal $jadwal) {}

    public function beranda()
    {
        return $this->halamanJadwal(config('situs.kota_bawaan'), true);
    }

    public function jadwal(string $kota)
    {
        return $this->halamanJadwal($kota, false);
    }

    private function halamanJadwal(string $slug, bool $beranda)
    {
        $kota = $this->jadwal->kota($slug) ?? abort(404);
        $kini = CarbonImmutable::now('Asia/Jakarta');
        $hari = [];
        foreach (array_unique([$slug, ...config('situs.kota_lain')]) as $s) {
            $hari[$s] = $this->jadwal->rentang($s, $kini->startOfDay(), 2);
        }
        $hitungan = Waktu::hitung($hari[$slug], $kini);

        return view('halaman.jadwal', [
            'kota' => $kota,
            'hitungan' => $hitungan,
            'lain' => $this->kotaLain($slug, $hari, $hitungan),
            'awal' => [
                'kota' => $slug, 'nama' => $kota['nama'], 'dasar' => '/jadwal/', 'ingat' => $beranda,
                'hari' => array_map(fn ($h) => (object) $h, $hari),
                'lain' => array_map(fn ($s) => [$s, $this->namaPendek($s)], config('situs.kota_lain')),
            ],
        ]);
    }

    private function kotaLain(string $slug, array $hari, array $hitungan): array
    {
        $daftar = array_slice(array_diff(config('situs.kota_lain'), [$slug]), 0, 3);
        $b = $hitungan['berikut'];

        return array_map(fn ($s) => [
            'slug' => $s,
            'nama' => $this->namaPendek($s),
            'jam' => $b ? ($hari[$s][$b['tanggal']][Waktu::LETAK[$b['indeks']]] ?? null) : null,
        ], $daftar);
    }

    private function namaPendek(string $slug): string
    {
        return preg_replace('/^(Kota|Kabupaten) /', '', $this->jadwal->kota($slug)['nama']);
    }

    public function pengingat(string $kota)
    {
        $kota = $this->jadwal->kota($kota) ?? abort(404);
        $hari = $this->jadwal->rentang($kota['slug'], CarbonImmutable::now('Asia/Jakarta')->startOfDay(), 30);
        abort_if($hari === [], 404);

        return response(Pengingat::ics($kota, $hari, url('/')), 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"salat-{$kota['slug']}.ics\"",
        ]);
    }

    public function imsakiyah(Imsakiyah $imsakiyah, ?string $kota = null)
    {
        $data = $this->jadwal->kota($kota ?? config('situs.kota_bawaan')) ?? abort(404);

        return view('halaman.imsakiyah', [
            'kota' => $data,
            'tabel' => $imsakiyah->tabel($data['slug']),
            'pdf' => Imsakiyah::urlPdf($data['slug']),
            'awal' => ['kota' => $data['slug'], 'dasar' => '/imsakiyah/', 'ingat' => $kota === null],
        ]);
    }

    public function quran(Quran $quran)
    {
        return view('halaman.quran', ['daftar' => $quran->daftar()]);
    }

    public function baca(Quran $quran, int $surah)
    {
        $daftar = $quran->daftar();

        return view('halaman.baca', [
            'surah' => $daftar[$surah] ?? abort(404),
            'ayat' => $quran->ayat($surah),
            'basmalah' => $quran->basmalah($surah),
            'sebelum' => $daftar[$surah - 1] ?? null,
            'sesudah' => $daftar[$surah + 1] ?? null,
        ]);
    }

    /** Satu ayat untuk "Lanjut baca" di halaman jadwal. */
    public function ayat(Quran $quran, int $surah, int $ayat)
    {
        $data = $quran->daftar()[$surah] ?? abort(404);
        $isi = $quran->ayat($surah)[$ayat - 1] ?? abort(404);

        return response()->json(['surah' => $surah, 'ayat' => $ayat, 'nama' => $data['nama'], 'arab' => $isi['arab'], 'arti' => $isi['arti']]);
    }

    public function tentang()
    {
        return view('halaman.tentang');
    }

    public function luring()
    {
        return view('halaman.luring');
    }

    public function manifes()
    {
        $m = json_decode(file_get_contents(resource_path('data/manifest.json')), true, flags: JSON_THROW_ON_ERROR);
        if (! config('quran.aktif')) {
            $m['name'] = 'Jadwal Salat Jawa Timur';
            $m['description'] = 'Jadwal salat dan imsakiyah untuk 38 kabupaten dan kota di Jawa Timur.';
            $m['shortcuts'] = array_values(array_filter($m['shortcuts'], fn ($p) => $p['url'] !== '/quran'));
        }

        return response()->json($m, 200, ['Content-Type' => 'application/manifest+json'], JSON_UNESCAPED_SLASHES);
    }

    public function pekerjaLatar()
    {
        return response(PekerjaLatar::isi(), 200, ['Content-Type' => 'text/javascript; charset=utf-8', 'Cache-Control' => 'no-cache']);
    }

    public function komponen()
    {
        return view('halaman.komponen');
    }

    public function sitemap()
    {
        $url = [url('/imsakiyah'), url('/tentang')];
        if (config('quran.aktif')) {
            array_push($url, url('/quran'), ...array_map(fn ($n) => url("/quran/$n"), range(1, 114)));
        }
        foreach (array_keys($this->jadwal->semuaKota()) as $slug) {
            array_push($url, url("/jadwal/$slug"), url("/imsakiyah/$slug"));
        }

        return response()->view('sitemap', ['url' => $url])->header('Content-Type', 'application/xml');
    }

    public function robots()
    {
        return response("User-agent: *\nAllow: /\n\nSitemap: ".url('/sitemap.xml')."\n", 200, ['Content-Type' => 'text/plain; charset=utf-8']);
    }
}
