@props(['nama'])
@php($jalur = [
    'subuh' => 'M3 18h18M7 18a5 5 0 0 1 10 0M12 4v3M5 9l1.500 1.500M19 9l-1.500 1.500',
    'terbit' => 'M3 18h18M7 18a5 5 0 0 1 10 0M12 9V3M9.500 5.500L12 3l2.500 2.500',
    'zuhur' => 'M12 8a4 4 0 1 0 0 8a4 4 0 0 0 0-8M12 2v2.500M12 19.500V22M2 12h2.500M19.500 12H22M5 5l1.700 1.700M17.300 17.300L19 19M19 5l-1.700 1.700M6.700 17.300L5 19',
    'asar' => 'M9 10a4 4 0 1 0 0 8a4 4 0 0 0 0-8M9 4v2.500M3 8l1.700 1.700M15 8l-1.700 1.700M16 13h5M16 16.500h5',
    'magrib' => 'M3 18h18M7 18a5 5 0 0 1 10 0M12 3v6M9.500 6.500L12 9l2.500-2.500',
    'isya' => 'M20 14.500A8.500 8.500 0 1 1 9.500 4a7 7 0 0 0 10.500 10.500M17 3v4M15 5h4',
    'jadwal' => 'M12 3a9 9 0 1 0 0 18a9 9 0 0 0 0-18M12 7.500V12l3 2',
    'quran' => 'M12 6.500C10 5 7 4.500 3 4.500v13c4 0 7 .5 9 2c2-1.500 5-2 9-2v-13c-4 0-7 .5-9 2zM12 6.500v13',
    'imsakiyah' => 'M20 14.500A8.500 8.500 0 1 1 9.500 4a7 7 0 0 0 10.500 10.500',
][$nama])
<svg {{ $attributes }} aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.600" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $jalur }}"/></svg>
