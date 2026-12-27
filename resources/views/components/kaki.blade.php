@props(['quran' => false])
<footer class="wadah mt-auto flex flex-wrap items-center gap-x-6 pt-6 pb-4 text-sm text-redup">
@if($quran)
<span class="py-2">Teks Arab: Mushaf Standar Indonesia.@if(config('quran.terjemahan')) Terjemahan: Kementerian Agama RI, dari <a class="underline underline-offset-4" href="https://quranenc.com">QuranEnc.com</a> versi {{ config('quran.versi_arti') }}.@endif</span>
@else
<span class="py-2">Jadwal bersumber dari Bimas Islam Kemenag.</span>
@endif
<a class="inline-flex min-h-11 items-center underline underline-offset-4" href="{{ route('tentang') }}">Tentang</a>
@if(config('situs.situs_utama'))<a class="inline-flex min-h-11 items-center underline underline-offset-4" href="{{ config('situs.situs_utama') }}">Jatim Mandiri</a>@endif
</footer>
