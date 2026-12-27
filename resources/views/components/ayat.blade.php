@props(['nomor', 'isi', 'ditandai' => false])
{{-- Teks ayat dan arti ditulis tanpa spasi tambahan di sekitarnya, supaya sama persis dengan sumber. --}}
<article id="ayat-{{ $nomor }}" class="ayat" data-ayat="{{ $nomor }}">
<div class="flex items-center justify-between">
<h2 class="text-[15px] font-semibold text-redup">Ayat {{ $nomor }}</h2>
<button type="button" class="tandai perlu-js" aria-label="{{ $ditandai ? 'Terakhir dibaca' : 'Tandai' }} ayat {{ $nomor }}">{{ $ditandai ? 'Terakhir dibaca' : 'Tandai' }}</button>
</div>
<p lang="ar" dir="rtl" class="arab mt-1">{{ $isi['arab'] }}</p>
@if($isi['arti'] !== null)
<div class="arti"><p class="mt-3 text-teks">{{ $isi['arti'] }}</p>
@if($isi['catatan'] !== '')<details class="catatan"><summary>Catatan</summary><p>{{ $isi['catatan'] }}</p></details>@endif
</div>
@endif
</article>
