<?php

namespace App\Console\Commands;

use App\Jadwal\Jadwal;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Sleep;
use RuntimeException;

class ImporJadwal extends Command
{
    protected $signature = 'jadwal:impor {tahun : Contoh: 2028}';

    protected $description = 'Mengambil jadwal setahun untuk semua kota, dan hanya menyimpannya kalau semuanya lengkap';

    private const SUMBER = 'https://api.myquran.com/v3/sholat/jadwal';

    private const KOLOM_SUMBER = ['imsak', 'subuh', 'terbit', 'dhuha', 'dzuhur', 'ashar', 'maghrib', 'isya'];

    public function handle(Jadwal $jadwal): int
    {
        $tahun = $this->argument('tahun');
        if (! preg_match('/^20\d\d$/', $tahun)) {
            $this->error('Tahun harus empat angka, misalnya 2028.');

            return self::FAILURE;
        }

        // Semua kota dikumpulkan dulu. Berkas lama baru diganti setelah semuanya lolos.
        $siap = [];
        try {
            foreach ($jadwal->semuaKota() as $slug => $kota) {
                $this->line("Mengambil {$kota['nama']}");
                $hari = $this->ambil($kota, (int) $tahun);
                self::periksa($hari, (int) $tahun);
                $siap[$slug] = json_encode(
                    ['kota' => $slug, 'tahun' => (int) $tahun, 'kolom' => Jadwal::KOLOM, 'jadwal' => $hari],
                    JSON_THROW_ON_ERROR,
                );
            }
        } catch (\Throwable $e) {
            $this->error(($kota['nama'] ?? '').': '.$e->getMessage());
            $this->error('Tidak ada berkas yang diubah.');

            return self::FAILURE;
        }

        foreach ($siap as $slug => $isi) {
            $berkas = public_path("data/jadwal/$slug/$tahun.json");
            File::ensureDirectoryExists(dirname($berkas));
            File::replace($berkas, $isi);
        }
        $this->info(count($siap)." kota tersimpan untuk $tahun.");

        return self::SUCCESS;
    }

    private function ambil(array $kota, int $tahun): array
    {
        $hari = [];
        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $data = Http::timeout(25)->retry(4, 2000)
                ->get(sprintf('%s/%s/%d-%02d', self::SUMBER, $kota['id_sumber'], $tahun, $bulan), ['tz' => 'Asia/Jakarta'])
                ->json('data');
            if (($data['prov'] ?? null) !== 'JAWA TIMUR') {
                throw new RuntimeException("jawaban sumber untuk bulan $bulan tidak dikenali");
            }
            foreach ($data['jadwal'] as $tanggal => $waktu) {
                $hari[$tanggal] = array_map(fn ($k) => $waktu[$k] ?? '', self::KOLOM_SUMBER);
            }
            Sleep::for(200)->milliseconds();
        }
        ksort($hari);

        return $hari;
    }

    /** @param array<string, list<string>> $hari */
    public static function periksa(array $hari, int $tahun): void
    {
        $jumlah = 365 + (int) date('L', mktime(0, 0, 0, 1, 1, $tahun));
        $sebelum = null;
        for ($i = 0; $i < $jumlah; $i++) {
            $tanggal = date('Y-m-d', mktime(12, 0, 0, 1, 1 + $i, $tahun));
            $menit = array_map(function ($jam) use ($tanggal) {
                if (! preg_match('/^([01]\d|2[0-3]):([0-5]\d)$/', $jam, $m)) {
                    throw new RuntimeException("jam tidak sah pada $tanggal");
                }

                return $m[1] * 60 + $m[2];
            }, $hari[$tanggal] ?? throw new RuntimeException("data $tanggal tidak ada"));
            $urut = $menit;
            sort($urut);
            if (count($menit) !== 8 || $urut !== $menit || count(array_unique($menit)) !== 8) {
                throw new RuntimeException("urutan waktu salah pada $tanggal");
            }
            foreach ($sebelum ?? [] as $k => $lama) {
                if (abs($lama - $menit[$k]) > 3) {
                    throw new RuntimeException("lompatan lebih dari 3 menit pada $tanggal");
                }
            }
            $sebelum = $menit;
        }
        if (count($hari) !== $jumlah) {
            throw new RuntimeException("jumlah hari bukan $jumlah");
        }
    }
}
