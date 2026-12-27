<?php

namespace App\Pwa;

/** Menyusun isi /sw.js. Versinya berubah kalau aset, skrip, atau saklar terjemahan berubah. */
class PekerjaLatar
{
    public static function isi(): string
    {
        if (! config('situs.pwa')) {
            return file_get_contents(resource_path('js/sw-mati.js'));
        }
        $skrip = file_get_contents(resource_path('js/sw.js'));
        $aset = [...self::asetVite(), '/ikon.svg', '/ikon/192.png', '/manifest.webmanifest'];
        $halaman = config('quran.aktif') ? ['/luring', '/', '/quran'] : ['/luring', '/'];
        $versi = substr(hash('sha256', implode('|', [$skrip, ...$aset, ...$halaman, json_encode(config('quran.terjemahan')), config('quran.versi_arti')])), 0, 12);

        return strtr($skrip, ['__VERSI__' => $versi, '__HALAMAN__' => json_encode($halaman, JSON_UNESCAPED_SLASHES), '__ASET__' => json_encode($aset, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)]);
    }

    /** @return list<string> */
    private static function asetVite(): array
    {
        $manifest = json_decode(file_get_contents(public_path('build/manifest.json')), true, flags: JSON_THROW_ON_ERROR);

        return array_values(array_unique(array_map(fn ($m) => '/build/'.$m['file'], $manifest)));
    }
}
