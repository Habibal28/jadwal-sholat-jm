@props(['dasar', 'terpilih', 'nama', 'tombol' => false])
{{-- Tanpa JavaScript, tautan #pilih-kota membuka daftar lewat :target di CSS. --}}
<div x-data="pilihKota">
<a href="#pilih-kota" aria-haspopup="dialog" @click="buka" {{ $attributes->class(['tombol tombol-garis w-full' => $tombol, 'inline-flex min-h-11 items-center gap-1.5 text-lg font-bold md:gap-2 md:text-xl' => ! $tombol]) }}>
@if($tombol)
Ganti kota
@else
<span class="sr-only">Ganti kota, sekarang </span><span x-text="nama">{{ $nama }}</span>
<svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>
@endif
</a>
<dialog id="pilih-kota" class="dialog" x-ref="dialog" aria-labelledby="judul-pilih-kota" @click="tutupDiLuar">
<div class="flex min-h-0 flex-1 flex-col">
<div class="px-5 pt-4 pb-4">
<div class="flex items-center justify-between">
<h2 id="judul-pilih-kota" class="text-xl font-bold">Pilih kota</h2>
<a href="#" role="button" aria-label="Tutup" class="-mr-2 flex size-11 items-center justify-center" @click="tutup"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg></a>
</div>
<div class="perlu-js">
<label for="cari-kota" class="mt-1 block text-sm text-redup">Cari kota atau kabupaten</label>
<input id="cari-kota" type="search" autocomplete="off" placeholder="Contoh: Malang" x-ref="cari" x-model="cari" @input="saring" class="mt-1.5 h-12 w-full rounded-[10px] border-[1.5px] border-(--garis-input) px-4">
</div>
</div>
<ul x-ref="daftar" class="min-h-0 flex-1 overflow-y-auto overscroll-contain border-t border-garis" @click="pilih">
@foreach(app(\App\Jadwal\Jadwal::class)->semuaKota() as $k)
<li><a href="{{ $dasar.$k['slug'] }}" data-kota="{{ $k['slug'] }}" data-nama="{{ $k['nama'] }}" @if($k['slug'] === $terpilih) aria-current="true" @endif>{{ $k['nama'] }}</a></li>
@endforeach
</ul>
<p role="status" class="px-5"><span x-show="kosong" x-cloak class="block py-5">Kota tidak ditemukan. Baru tersedia untuk Jawa Timur.</span></p>
</div>
</dialog>
</div>
