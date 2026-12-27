@props(['judul', 'aktif' => null])
<header class="gelap panel"><div class="wadah flex items-center justify-between py-7 md:py-10"><h1 class="judul text-[32px]/9 md:text-[46px]/13">{{ $judul }}</h1><x-menu posisi="atas" :aktif="$aktif" /></div></header>
