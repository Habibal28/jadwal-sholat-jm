<?php

namespace App\Quran;

/** Membaca berkas hasil `quran:impor`. Teks tidak pernah diolah di sini. */
class Quran
{
    private ?array $daftar = null;

    /** @return array<int, array{nomor:int,nama:string,arti:string,arab:string,jumlah:int,alias:string}> */
    public function daftar(): array
    {
        return $this->daftar ??= array_column(self::baca('surah'), null, 'nomor');
    }

    /** @return list<array{arab:string,arti:?string,catatan:string}> */
    public function ayat(int $surah): array
    {
        $ayat = self::baca((string) $surah);
        if (! config('quran.terjemahan')) {
            $ayat = array_map(fn ($a) => ['arab' => $a['arab'], 'arti' => null, 'catatan' => ''], $ayat);
        }

        return $ayat;
    }

    /** Basmalah di atas surah, disalin dari surah 1 ayat 1 (PRD Q4). */
    public function basmalah(int $surah): ?string
    {
        return in_array($surah, [1, 9], true) ? null : self::baca('1')[0]['arab'];
    }

    private static function baca(string $nama): array
    {
        return json_decode(file_get_contents(resource_path("data/quran/$nama.json")), true, flags: JSON_THROW_ON_ERROR);
    }
}
