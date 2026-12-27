<?php

namespace App\Jadwal;

use Carbon\CarbonImmutable;

/** Pembaca data kota dan jadwal. Data tidak pernah ditebak: yang tidak ada bernilai null. */
class Jadwal
{
    public const KOLOM = ['imsak', 'subuh', 'terbit', 'dhuha', 'zuhur', 'asar', 'magrib', 'isya'];

    private ?array $kota = null;

    private array $tahun = [];

    public function __construct(private ?string $folder = null)
    {
        $this->folder ??= public_path('data/jadwal');
    }

    /** @return array<string, array{slug: string, nama: string, id_sumber: string}> */
    public function semuaKota(): array
    {
        return $this->kota ??= array_column(
            json_decode(file_get_contents(resource_path('data/kota.json')), true, flags: JSON_THROW_ON_ERROR),
            null,
            'slug',
        );
    }

    public function kota(string $slug): ?array
    {
        return $this->semuaKota()[$slug] ?? null;
    }

    /** @return list<string>|null Delapan waktu sesuai KOLOM. */
    public function hari(string $slug, string $tanggal): ?array
    {
        return $this->tahun($slug, (int) substr($tanggal, 0, 4))[$tanggal] ?? null;
    }

    /** @return array<string, list<string>> Hanya tanggal yang datanya ada. */
    public function rentang(string $slug, CarbonImmutable $mulai, int $jumlah): array
    {
        $hasil = [];
        for ($i = 0; $i < $jumlah; $i++) {
            $tanggal = $mulai->addDays($i)->format('Y-m-d');
            if ($waktu = $this->hari($slug, $tanggal)) {
                $hasil[$tanggal] = $waktu;
            }
        }

        return $hasil;
    }

    private function tahun(string $slug, int $tahun): array
    {
        return $this->tahun["$slug/$tahun"] ??= $this->baca($slug, $tahun);
    }

    private function baca(string $slug, int $tahun): array
    {
        $berkas = "{$this->folder}/$slug/$tahun.json";
        if (! $this->kota($slug) || ! is_file($berkas)) {
            return [];
        }
        $isi = json_decode(file_get_contents($berkas), true, flags: JSON_THROW_ON_ERROR);

        return $isi['kota'] === $slug && $isi['tahun'] === $tahun && $isi['kolom'] === self::KOLOM
            ? $isi['jadwal']
            : [];
    }
}
