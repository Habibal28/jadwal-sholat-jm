@php($adaArti = config('quran.terjemahan'))
<x-tata-letak :judul="'Surah '.$surah['nama'].' '.$surah['jumlah'].' Ayat'.($adaArti ? ' dan Artinya' : '')" :deskripsi="'Baca surah '.$surah['nama'].' ('.$surah['arti'].'), surah ke-'.$surah['nomor'].', '.$surah['jumlah'].' ayat. Teks Arab Mushaf Standar Indonesia'.($adaArti ? ' dengan terjemahan Kementerian Agama.' : '.')" :kanonik="route('baca', $surah['nomor'])" menu="quran" arab>
<header class="sticky top-0 z-10 border-b border-emas bg-white">
<div class="mx-auto flex max-w-200 items-center gap-2 py-2.5 pr-5 pl-2">
<a href="{{ route('quran') }}" aria-label="Kembali ke daftar surah" class="flex size-11 flex-none items-center justify-center"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 5l-7 7 7 7"/></svg></a>
<div class="min-w-0 flex-1"><p class="judul text-xl/6.25" aria-hidden="true">{{ $surah['nama'] }}</p><p class="text-sm/4.75 text-redup">{{ $surah['arti'] }}, {{ $surah['jumlah'] }} ayat</p></div>
<x-menu posisi="atas" aktif="quran" class="mr-2" />
<span lang="ar" dir="rtl" class="nama-arab hidden text-[28px] text-emas-tua min-[360px]:block" aria-hidden="true">{{ $surah['arab'] }}</span>
</div>
</header>
<main id="isi" class="flex-1 bg-kertas"><div class="mx-auto w-full max-w-200 px-5 pt-5 md:pt-8"><div class="gelap panel bingkai rounded-[26px]!">
<span lang="ar" dir="rtl" class="nama-arab block text-[60px] leading-[1.6]! text-emas-muda md:text-[84px]" aria-hidden="true">{{ $surah['arab'] }}</span>
<h1 class="judul mt-1 text-[34px]/10 md:text-[42px]/12">{{ $surah['nama'] }}</h1>
<p class="mt-1">{{ $surah['arti'] }}, {{ $surah['jumlah'] }} ayat</p>
</div></div>
<div id="bacaan" class="mx-auto w-full max-w-200 px-5" data-surah="{{ $surah['nomor'] }}">
@if($basmalah)<p lang="ar" dir="rtl" class="arab border-b border-garis pt-6 pb-4 text-center! text-emas-tua">{{ $basmalah }}</p>@endif
@foreach($ayat as $i => $a)
<x-ayat :nomor="$i + 1" :isi="$a" />
@endforeach
<nav aria-label="Surah lain" class="flex justify-between gap-4 py-6 font-semibold">
@if($sebelum)<a rel="prev" class="inline-flex min-h-11 items-center underline underline-offset-4" href="{{ route('baca', $sebelum['nomor']) }}"><span class="sr-only">Surah sebelumnya: </span>{{ $sebelum['nama'] }}</a>@endif
@if($sesudah)<a rel="next" class="ml-auto inline-flex min-h-11 items-center underline underline-offset-4" href="{{ route('baca', $sesudah['nomor']) }}"><span class="sr-only">Surah berikutnya: </span>{{ $sesudah['nama'] }}</a>@endif
</nav>
</div></main>
<x-slot:bawah>
<div class="kendali perlu-js" x-data="kendaliBaca">
<div class="mx-auto flex max-w-200 items-center justify-between px-5 pt-2.5 pb-3.5">
@if($adaArti)<x-tombol varian="garis" class="px-4.5! text-[15px]!" @click="gantiArti" x-text="labelArti">Sembunyikan arti</x-tombol>@else<span class="text-sm text-redup">Ukuran huruf</span>@endif
<div class="flex gap-2">
<button type="button" class="bulat text-[15px]" aria-label="Perkecil huruf Arab" @click="perkecil" :disabled="terkecil">A</button>
<button type="button" class="bulat text-[23px]" aria-label="Perbesar huruf Arab" @click="perbesar" :disabled="terbesar">A</button>
</div>
</div>
<p class="sr-only" role="status" x-text="pengumuman"></p>
</div>
</x-slot:bawah>
</x-tata-letak>
