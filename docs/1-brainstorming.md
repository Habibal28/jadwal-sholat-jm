# 1. Brainstorming

Status: selesai, 28 Desember 2026.

## Masalah yang dicari

Produk web yang bisa dikerjakan sendiri, tidak rawan diblokir, tidak bergantung pada kebiasaan orang lain, dan datanya bisa didapat otomatis.

## Ide yang dipertimbangkan

| Ide | Hasil | Alasan |
|---|---|---|
| Portal pesan iklan dan alat penagihan | Dilewati | Klien besar tidak memesan sendiri, alur internal sulit diubah |
| Kalkulator gaji, direktori sekolah, kuis | Dilewati | Datanya tidak otomatis atau trafiknya musiman |
| Cuaca dan gempa BMKG | Dilewati | Pemakaian komersial mungkin perlu izin tertulis |
| **Jadwal salat, imsakiyah, dan Alquran** | **Dipilih** | Dipakai tiap hari, data tersedia setahun penuh, hampir tanpa perawatan |

## Keputusan

- Subdomain terpisah dari WordPress.
- Laravel 13 dan PHP 8.3, dengan Alpine.js untuk bagian yang berganti tanpa muat ulang.
- Pembeda: ringan, tanpa iklan yang mengganggu, khas Jawa Timur.
- Jadwal dan imsakiyah dirilis dulu, Alquran menyusul.
