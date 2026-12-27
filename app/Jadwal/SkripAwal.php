<?php

namespace App\Jadwal;

/** Skrip kecil di <head>. Hash-nya didaftarkan di CSP, jadi tidak perlu 'unsafe-inline'. */
class SkripAwal
{
    private static ?string $isi = null;

    public static function isi(): string
    {
        return self::$isi ??= trim(str_replace("\r\n", "\n", file_get_contents(resource_path('js/awal.js'))));
    }

    public static function hash(): string
    {
        return "'sha256-".base64_encode(hash('sha256', self::isi(), true))."'";
    }
}
