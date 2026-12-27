<?php

namespace App\Statistik;

use App\Jadwal\Jadwal;
use App\Quran\Quran;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Cache;

/** Satu berkas JSON per baris untuk tiap hari WIB. Tidak ada IP, peramban, atau penanda pengunjung di dalamnya. */
class Statistik
{
    private const KOSONG = ['pengunjung' => 0, 'dibuka' => 0, 'hp' => 0, 'pembaca' => 0, 'ayat' => 0, 'detik_quran' => 0, 'detik' => 0];

    private const HALAMAN = ['dibuka' => 0, 'detik' => 0, 'dibaca' => 0, 'ayat' => 0];

    public function __construct(private Jadwal $jadwal, private Quran $quran) {}

    /** Mengembalikan null kalau halamannya tidak ada, supaya berkas tidak bisa diisi alamat karangan. */
    public function nama(string $alamat): ?string
    {
        $tetap = ['/' => 'Beranda', '/quran' => 'Daftar surah', '/imsakiyah' => 'Imsakiyah', '/tentang' => 'Tentang'];
        if (isset($tetap[$alamat])) {
            return $tetap[$alamat];
        }
        if (preg_match('#^/quran/([1-9]\d{0,2})\z#', $alamat, $c)) {
            return $this->surah((int) $c[1])['nama'] ?? null;
        }
        if (preg_match('#^/(jadwal|imsakiyah)/([a-z-]+)\z#', $alamat, $c) && $kota = $this->jadwal->kota($c[2])) {
            return ($c[1] === 'imsakiyah' ? 'Imsakiyah ' : '').$kota['nama'];
        }

        return null;
    }

    public function jumlahAyat(string $alamat): int
    {
        return preg_match('#^/quran/(\d+)\z#', $alamat, $c) ? $this->surah((int) $c[1])['jumlah'] ?? 0 : 0;
    }

    private function surah(int $nomor): ?array
    {
        return collect($this->quran->daftar())->firstWhere('nomor', $nomor);
    }

    public function catat(array $isi): void
    {
        $folder = config('statistik.folder');
        $berkas = $folder.'/'.CarbonImmutable::now('Asia/Jakarta')->toDateString().'.jsonl';
        if (! is_dir($folder)) {
            @mkdir($folder, 0755, true);
        }
        clearstatcache(true, $berkas);
        if (is_file($berkas) && filesize($berkas) > config('statistik.batas_berkas')) {
            return;
        }
        file_put_contents($berkas, json_encode($isi)."\n", FILE_APPEND | LOCK_EX);
    }

    /** @return array{hari: array, total: array, halaman: array, sumber: array} */
    public function rentang(int $jumlah): array
    {
        $kini = CarbonImmutable::now('Asia/Jakarta')->startOfDay();
        $hasil = ['hari' => [], 'total' => self::KOSONG, 'halaman' => [], 'sumber' => []];
        for ($i = $jumlah - 1; $i >= 0; $i--) {
            $tanggal = $kini->subDays($i)->toDateString();
            $h = $this->hari($tanggal, $i > 0);
            $hasil['hari'][$tanggal] = $h['angka'];
            foreach ($h['angka'] as $k => $n) {
                $hasil['total'][$k] += $n;
            }
            foreach ($h['halaman'] as $alamat => $angka) {
                foreach ($angka as $k => $n) {
                    $hasil['halaman'][$alamat][$k] = ($hasil['halaman'][$alamat][$k] ?? 0) + $n;
                }
            }
            foreach ($h['sumber'] as $s => $n) {
                $hasil['sumber'][$s] = ($hasil['sumber'][$s] ?? 0) + $n;
            }
        }
        arsort($hasil['sumber']);

        return $hasil;
    }

    private function hari(string $tanggal, bool $selesai): array
    {
        $berkas = config('statistik.folder')."/$tanggal.jsonl";
        if (! is_file($berkas)) {
            return ['angka' => self::KOSONG, 'halaman' => [], 'sumber' => []];
        }
        $hitung = fn () => $this->jumlahkan($berkas);

        // Hari yang sudah lewat tidak berubah lagi, jadi cukup dijumlahkan sekali.
        return $selesai ? Cache::remember("statistik:$tanggal:".filesize($berkas), now()->addDays(100), $hitung) : $hitung();
    }

    private function jumlahkan(string $berkas): array
    {
        $a = self::KOSONG;
        $halaman = $sumber = [];
        foreach (new \SplFileObject($berkas) as $baris) {
            $b = json_decode($baris, true);
            if (! is_array($b) || ! isset($b['j'], $b['h'])) {
                continue;
            }
            $h = $halaman[$b['h']] ?? self::HALAMAN;
            if ($b['j'] === 'k') {
                $a['dibuka']++;
                $h['dibuka']++;
                $a['pengunjung'] += $b['b'];
                $a['hp'] += $b['l'];
                if ($b['r']) {
                    $sumber[$b['r']] = ($sumber[$b['r']] ?? 0) + 1;
                }
            } else {
                $a['detik'] += $b['d'];
                $a['ayat'] += $b['a'];
                $a['pembaca'] += $b['p'];
                $a['detik_quran'] += preg_match('#^/quran/#', $b['h']) ? $b['d'] : 0;
                $h['detik'] += $b['d'];
                $h['ayat'] += $b['a'];
                $h['dibaca'] += $b['m'];
            }
            $halaman[$b['h']] = $h;
        }

        return ['angka' => $a, 'halaman' => $halaman, 'sumber' => $sumber];
    }
}
