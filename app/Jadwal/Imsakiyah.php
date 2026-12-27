<?php

namespace App\Jadwal;

use Carbon\CarbonImmutable;

class Imsakiyah
{
    public function __construct(private Jadwal $jadwal) {}

    /** Null bila data satu hari saja tidak ada, supaya tabel tidak pernah bolong diam-diam. */
    public function tabel(string $slug): ?array
    {
        $jumlah = config('ramadan.jumlah_hari');
        $hari = $this->jadwal->rentang($slug, CarbonImmutable::parse(config('ramadan.mulai'), 'Asia/Jakarta'), $jumlah);

        return count($hari) === $jumlah ? $hari : null;
    }

    public static function judul(): string
    {
        return 'Imsakiyah Ramadan '.config('ramadan.hijriah').' H';
    }

    public static function tahun(): string
    {
        return substr(config('ramadan.mulai'), 0, 4);
    }

    public static function catatan(): ?string
    {
        return config('ramadan.sudah_pasti')
            ? null
            : 'Perkiraan awal puasa '.Waktu::tanggalBulan(config('ramadan.mulai')).'. Tanggal pasti menunggu sidang isbat.';
    }

    public static function urlPdf(string $slug): ?string
    {
        $berkas = public_path("pdf/imsakiyah/$slug.pdf");

        return is_file($berkas) ? asset("pdf/imsakiyah/$slug.pdf").'?v='.substr(md5_file($berkas), 0, 8) : null;
    }
}
