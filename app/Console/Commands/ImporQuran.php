<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class ImporQuran extends Command
{
    protected $signature = 'quran:impor
        {--unduh : Ambil ulang dari sumber, bukan dari tests/sumber-quran}
        {--cek : Hanya periksa apakah terjemahan punya versi baru}
        {--ke= : Folder hasil, bawaan resources/data/quran}';

    protected $description = 'Memecah teks Alquran dan terjemahan menjadi satu berkas per surah, tanpa mengubah isinya';

    public function handle(): int
    {
        try {
            return $this->option('cek') ? $this->cek() : $this->impor();
        } catch (\Throwable $e) {
            $this->error($e->getMessage());
            $this->error('Tidak ada berkas yang diubah.');

            return self::FAILURE;
        }
    }

    private function cek(): int
    {
        $daftar = Http::timeout(25)->get(config('quran.daftar_versi'))->throw()->json('translations') ?? [];
        $baru = array_column($daftar, 'version', 'key')[config('quran.kunci_arti')]
            ?? throw new RuntimeException('Terjemahan tidak ditemukan di daftar QuranEnc.');
        if ($baru !== config('quran.versi_arti')) {
            $this->warn('Ada versi baru: '.$baru.'. Yang dipakai: '.config('quran.versi_arti').'. Perbarui config/quran.php.');

            return self::FAILURE;
        }
        $this->info("Terjemahan masih versi terbaru ($baru).");

        return self::SUCCESS;
    }

    private function impor(): int
    {
        $mentah = array_map($this->ambil(...), config('quran.sumber'));
        $hasil = self::susun($mentah);

        $ke = $this->option('ke') ?: resource_path('data/quran');
        File::ensureDirectoryExists($ke);
        foreach ($hasil as $nama => $isi) {
            File::replace("$ke/$nama.json", json_encode($isi, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
        }
        if ($this->option('unduh')) {
            foreach (config('quran.sumber') as $k => $s) {
                File::put(base_path('tests/sumber-quran/'.$s['berkas']), $mentah[$k]);
            }
        }
        $this->info('114 surah dan 6.236 ayat tersimpan.');

        return self::SUCCESS;
    }

    private function ambil(array $sumber): string
    {
        $isi = $this->option('unduh')
            ? Http::timeout(60)->get($sumber['url'])->throw()->body()
            : File::get(base_path('tests/sumber-quran/'.$sumber['berkas']));
        if (! hash_equals($sumber['sha256'], hash('sha256', $isi))) {
            throw new RuntimeException("Isi {$sumber['berkas']} berbeda dari yang sudah diperiksa.");
        }

        return $isi;
    }

    /** @param array<string, string> $mentah */
    private static function susun(array $mentah): array
    {
        $arab = json_decode($mentah['arab'], true, flags: JSON_THROW_ON_ERROR);
        $nama = array_column(json_decode($mentah['nama'], true, flags: JSON_THROW_ON_ERROR)['data'], null, 'nomor');
        $namaArab = array_column(json_decode($mentah['nama_arab'], true, flags: JSON_THROW_ON_ERROR), null, 'id');
        $arti = self::bacaCsv($mentah['arti']);

        $hasil = ['surah' => []];
        $jumlah = 0;
        foreach ($arab as $s) {
            $n = $s['id'];
            $ayat = [];
            foreach ($s['verses'] as $i => $v) {
                [$teks, $catatan] = $arti[$n][$v['id']] ?? throw new RuntimeException("Arti $n:{$v['id']} tidak ada.");
                if ($v['id'] !== $i + 1 || $v['text'] === '' || $teks === '') {
                    throw new RuntimeException("Ayat $n:{$v['id']} kosong atau tidak urut.");
                }
                $ayat[] = ['arab' => $v['text'], 'arti' => $teks, 'catatan' => $catatan];
            }
            if (count($ayat) !== $nama[$n]['jumlahAyat'] || count($ayat) !== $namaArab[$n]['total_verses'] || count($ayat) !== count($arti[$n])) {
                throw new RuntimeException("Jumlah ayat surah $n tidak sama antar-sumber.");
            }
            $jumlah += count($ayat);
            $hasil[$n] = $ayat;
            $hasil['surah'][] = [
                'nomor' => $n, 'nama' => $nama[$n]['namaLatin'], 'arti' => $nama[$n]['arti'],
                'arab' => $namaArab[$n]['name'], 'jumlah' => count($ayat), 'alias' => $namaArab[$n]['transliteration'],
            ];
        }
        if (array_column($hasil['surah'], 'nomor') !== range(1, 114) || $jumlah !== 6236) {
            throw new RuntimeException('Bukan 114 surah dan 6.236 ayat.');
        }

        return $hasil;
    }

    /** @return array<int, array<int, array{string, string}>> */
    private static function bacaCsv(string $isi): array
    {
        $f = fopen('php://temp', 'r+');
        fwrite($f, $isi);
        rewind($f);
        $arti = [];
        while (($b = fgetcsv($f, escape: '')) !== false) {
            // Baris pertama berisi keterangan QuranEnc, baris kedua nama kolom.
            if (ctype_digit((string) $b[0])) {
                $arti[(int) $b[1]][(int) $b[2]] = [$b[3], $b[4] ?? ''];
            }
        }
        fclose($f);

        return $arti;
    }
}
