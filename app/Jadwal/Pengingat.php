<?php

namespace App\Jadwal;

/** Berkas kalender berisi lima waktu salat dengan alarm tepat waktu. */
class Pengingat
{
    /** @param array<string, list<string>> $hari */
    public static function ics(array $kota, array $hari, string $url): string
    {
        $host = parse_url($url, PHP_URL_HOST) ?: 'jadwal-salat';
        $cap = now()->utc()->format('Ymd\THis\Z');
        $baris = ['BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//Jadwal Salat Jawa Timur//ID', 'CALSCALE:GREGORIAN', 'METHOD:PUBLISH', 'X-WR-CALNAME:Salat '.$kota['nama']];
        foreach ($hari as $tanggal => $waktu) {
            foreach (Waktu::SALAT as $i => $nama) {
                if ($nama === 'Terbit') {
                    continue;
                }
                $mulai = Waktu::saat($tanggal, $waktu[Waktu::LETAK[$i]])->utc();
                array_push($baris,
                    'BEGIN:VEVENT',
                    'UID:'.strtolower($nama)."-$tanggal-{$kota['slug']}@$host",
                    "DTSTAMP:$cap",
                    'DTSTART:'.$mulai->format('Ymd\THis\Z'),
                    'DTEND:'.$mulai->addMinutes(10)->format('Ymd\THis\Z'),
                    "SUMMARY:$nama, {$kota['nama']}",
                    'TRANSP:TRANSPARENT',
                    'BEGIN:VALARM', 'ACTION:DISPLAY', "DESCRIPTION:Waktu $nama", 'TRIGGER:PT0S', 'END:VALARM',
                    'END:VEVENT',
                );
            }
        }

        return implode("\r\n", [...$baris, 'END:VCALENDAR', '']);
    }
}
