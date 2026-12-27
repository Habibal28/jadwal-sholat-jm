<?php

namespace App\Jadwal;

use Carbon\CarbonImmutable;

/**
 * Padanan resources/js/waktu.js untuk tampilan awal dari server.
 * Keduanya diuji dengan kasus yang sama di tests/fixtures/waktu.json.
 */
class Waktu
{
    public const SALAT = ['Subuh', 'Terbit', 'Zuhur', 'Asar', 'Magrib', 'Isya'];

    /** Letak enam waktu di atas dalam kolom data. */
    public const LETAK = [1, 2, 4, 5, 6, 7];

    private const HARI = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    private const BULAN = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    /** @param array<string, list<string>> $hari */
    public static function hitung(array $hari, CarbonImmutable $kini): array
    {
        $kini = $kini->setTimezone('Asia/Jakarta');
        $tanggal = $kini->format('Y-m-d');
        $besok = $kini->startOfDay()->addDay()->format('Y-m-d');
        $dasar = ['tanggal' => $tanggal, 'besok' => $besok, 'ada' => false, 'baris' => [], 'berikut' => null];
        if (! isset($hari[$tanggal])) {
            return $dasar;
        }

        $jam = array_map(fn (int $i) => $hari[$tanggal][$i], self::LETAK);
        $indeks = null;
        foreach ($jam as $i => $j) {
            if ($kini < self::saat($tanggal, $j)) {
                $indeks = $i;
                break;
            }
        }

        $berikut = null;
        if ($indeks !== null) {
            $berikut = ['indeks' => $indeks, 'nama' => self::SALAT[$indeks], 'jam' => $jam[$indeks], 'tanggal' => $tanggal];
        } elseif (isset($hari[$besok])) {
            $berikut = ['indeks' => 0, 'nama' => 'Subuh', 'jam' => $hari[$besok][1], 'tanggal' => $besok];
        }
        if ($berikut) {
            $berikut['sisa'] = self::sisa((self::saat($berikut['tanggal'], $berikut['jam'])->getTimestampMs() - $kini->getTimestampMs()));
        }

        $baris = [];
        foreach ($jam as $i => $j) {
            $aktif = $berikut && $berikut['indeks'] === $i;
            $esok = $aktif && $berikut['tanggal'] === $besok;
            $baris[] = [
                'nama' => self::SALAT[$i].($esok ? ' besok' : ''),
                'jam' => $esok ? $berikut['jam'] : $j,
                'keadaan' => $aktif ? 'berikut' : ($indeks === null || $i < $indeks ? 'lewat' : 'nanti'),
            ];
        }

        return ['ada' => true, 'baris' => $baris, 'berikut' => $berikut] + $dasar;
    }

    public static function sisa(int $ms): string
    {
        if ($ms < 60_000) {
            return 'kurang dari 1 menit lagi';
        }
        $menit = (int) ceil($ms / 60_000);
        $jam = intdiv($menit, 60);
        $menit %= 60;

        return implode(' ', array_filter([$jam ? "$jam jam" : '', $menit ? "$menit menit" : '', 'lagi']));
    }

    public static function saat(string $tanggal, string $jam): CarbonImmutable
    {
        return CarbonImmutable::createFromFormat('!Y-m-d H:i', "$tanggal $jam", 'Asia/Jakarta');
    }

    public static function titik(string $jam): string
    {
        return str_replace(':', '.', $jam);
    }

    public static function panjang(string $tanggal): string
    {
        [$t, $b, $h] = array_map('intval', explode('-', $tanggal));

        return self::HARI[(int) date('w', mktime(12, 0, 0, $b, $h, $t))].", $h ".self::BULAN[$b - 1]." $t";
    }

    public static function pendek(string $tanggal): string
    {
        [, $b, $h] = array_map('intval', explode('-', $tanggal));

        return substr(self::panjang($tanggal), 0, strpos(self::panjang($tanggal), ',')).", $h ".substr(self::BULAN[$b - 1], 0, 3).' '.substr($tanggal, 0, 4);
    }

    /** Contoh: "Sen 8 Feb". */
    public static function ringkas(string $tanggal): string
    {
        [, $b, $h] = array_map('intval', explode('-', $tanggal));

        return substr(self::panjang($tanggal), 0, 3)." $h ".substr(self::BULAN[$b - 1], 0, 3);
    }

    /** Contoh: "8 Februari". */
    public static function tanggalBulan(string $tanggal): string
    {
        [, $b, $h] = array_map('intval', explode('-', $tanggal));

        return "$h ".self::BULAN[$b - 1];
    }

    public static function pesanWhatsApp(string $nama, array $hitungan, string $url): string
    {
        $isi = ["Jadwal salat $nama", self::panjang($hitungan['tanggal']), ''];
        foreach ($hitungan['baris'] as $b) {
            $isi[] = $b['nama'].' '.self::titik($b['jam']);
        }

        return 'https://wa.me/?text='.rawurlencode(implode("\n", [...$isi, '', $url]));
    }
}
