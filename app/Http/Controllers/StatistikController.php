<?php

namespace App\Http\Controllers;

use App\Statistik\Statistik;
use Illuminate\Http\Request;

class StatistikController
{
    private const ROBOT = '/bot|crawl|spider|slurp|lighthouse|headless|preview|facebookexternalhit|curl|wget|python|monitor/i';

    public function __construct(private Statistik $statistik) {}

    public function catat(Request $request)
    {
        $peramban = (string) $request->userAgent();
        if ($peramban === '' || preg_match(self::ROBOT, $peramban) || ! in_array($request->header('Sec-Fetch-Site', 'same-origin'), ['same-origin', 'none'], true)) {
            return response()->noContent();
        }

        $alamat = $request->json('h');
        abort_unless(is_string($alamat) && $this->statistik->nama($alamat) !== null, 422);
        $angka = function (string $k, int $maks) use ($request) {
            $n = $request->json($k, 0);
            abort_unless(is_int($n) && $n >= 0 && $n <= $maks, 422);

            return $n;
        };

        $this->statistik->catat(match ($request->json('j')) {
            'k' => ['j' => 'k', 'h' => $alamat, 'b' => $angka('b', 1), 'l' => $angka('l', 1), 'r' => $this->sumber($request)],
            'b' => ['j' => 'b', 'h' => $alamat, 'd' => $angka('d', 14400), 'a' => $angka('a', $this->statistik->jumlahAyat($alamat)), 'm' => $angka('m', 1), 'p' => $angka('p', 1)],
            default => abort(422),
        });

        return response()->noContent();
    }

    private function sumber(Request $request): ?string
    {
        $r = $request->json('r');

        return is_string($r) && $r !== $request->getHttpHost() && preg_match('/^[a-z0-9-]+(\.[a-z0-9-]+)+\z/i', $r) && strlen($r) <= 100 ? strtolower($r) : null;
    }

    public function tampil(Request $request)
    {
        $jumlah = in_array($request->query('hari'), ['7', '90'], true) ? (int) $request->query('hari') : 30;
        $data = $this->statistik->rentang($jumlah);
        $halaman = collect($data['halaman'])->map(fn ($a, $alamat) => [...$a, 'nama' => $this->statistik->nama($alamat) ?? $alamat]);

        return response()->view('halaman.statistik', [
            'jumlah' => $jumlah,
            'hari' => $data['hari'],
            'total' => $data['total'],
            'surah' => $halaman->filter(fn ($a, $k) => str_starts_with($k, '/quran/'))->sortByDesc(fn ($a) => [$a['dibaca'], $a['ayat'], $a['dibuka']])->take(10),
            'lain' => $halaman->reject(fn ($a, $k) => str_starts_with($k, '/quran/'))->sortByDesc('dibuka')->take(10),
            'sumber' => array_slice($data['sumber'], 0, 8, true),
        ])->header('Cache-Control', 'no-store, private')->header('X-Robots-Tag', 'noindex');
    }
}
