<x-tata-letak judul="Halaman tidak ditemukan" deskripsi="Halaman tidak ditemukan." robots="noindex">
<x-kepala judul="Halaman tidak ditemukan" />
<main id="isi" class="mx-auto w-full max-w-240 px-5 py-6 md:px-6 md:py-10">
<p>Alamatnya mungkin salah ketik. Pilih kota di bawah, atau buka jadwal hari ini.</p>
<x-tombol class="mt-5" :href="route('beranda')">Buka jadwal salat</x-tombol>
@if(config('quran.aktif'))<x-tombol varian="garis" class="mt-5 ml-2" :href="route('quran')">Daftar surah</x-tombol>@endif
<h2 class="mt-10 text-xl font-bold">Daftar kota</h2>
<ul class="mt-2 grid sm:grid-cols-2 sm:gap-x-10 lg:grid-cols-3">
@foreach(app(\App\Jadwal\Jadwal::class)->semuaKota() as $k)
<li><a class="flex min-h-12 items-center border-b border-garis hover:underline" href="{{ route('jadwal', $k['slug']) }}">{{ $k['nama'] }}</a></li>
@endforeach
</ul>
</main>
</x-tata-letak>
