@props(['surah'])
<li data-nomor="{{ $surah['nomor'] }}" data-nama="{{ $surah['nama'] }}" data-alias="{{ $surah['alias'] }}" data-jumlah="{{ $surah['jumlah'] }}">
<a href="{{ route('baca', $surah['nomor']) }}" class="surah">
<span class="medali">{{ $surah['nomor'] }}</span>
<span class="min-w-0 flex-1"><span class="judul block text-[20px]/6">{{ $surah['nama'] }}</span><span class="block text-sm/5 text-redup">{{ $surah['arti'] }}, {{ $surah['jumlah'] }} ayat</span></span>
<span lang="ar" dir="rtl" class="nama-arab text-[29px] text-emas-tua">{{ $surah['arab'] }}</span>
</a>
</li>
