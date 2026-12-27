@props(['surah'])
<li data-nomor="{{ $surah['nomor'] }}" data-nama="{{ $surah['nama'] }}" data-alias="{{ $surah['alias'] }}" data-jumlah="{{ $surah['jumlah'] }}">
<a href="{{ route('baca', $surah['nomor']) }}" class="surah">
<span class="w-8 font-semibold text-redup">{{ $surah['nomor'] }}</span>
<span class="min-w-0 flex-1"><span class="block text-[17px]/5.75 font-semibold">{{ $surah['nama'] }}</span><span class="block text-sm/5 text-redup">{{ $surah['arti'] }}, {{ $surah['jumlah'] }} ayat</span></span>
<span lang="ar" dir="rtl" class="nama-arab text-[27px]">{{ $surah['arab'] }}</span>
</a>
</li>
