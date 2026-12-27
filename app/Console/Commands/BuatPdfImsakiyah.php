<?php

namespace App\Console\Commands;

use App\Jadwal\Imsakiyah;
use App\Jadwal\Jadwal;
use Dompdf\Dompdf;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class BuatPdfImsakiyah extends Command
{
    protected $signature = 'imsakiyah:pdf {--ke= : Folder tujuan, bawaan public/pdf/imsakiyah}';

    protected $description = 'Membuat PDF imsakiyah A4 satu halaman untuk semua kota';

    public function handle(Jadwal $jadwal, Imsakiyah $imsakiyah): int
    {
        $folder = $this->option('ke') ?: public_path('pdf/imsakiyah');
        $siap = [];
        foreach ($jadwal->semuaKota() as $slug => $kota) {
            $tabel = $imsakiyah->tabel($slug);
            if (! $tabel) {
                $this->error("Data Ramadan {$kota['nama']} tidak lengkap. Tidak ada PDF yang diubah.");

                return self::FAILURE;
            }
            $pdf = new Dompdf(['isRemoteEnabled' => false, 'defaultFont' => 'Helvetica']);
            $pdf->setPaper('A4');
            $pdf->loadHtml(view('pdf.imsakiyah', compact('kota', 'tabel'))->render());
            $pdf->render();
            if (($n = $pdf->getCanvas()->get_page_count()) !== 1) {
                $this->error("PDF {$kota['nama']} menjadi $n halaman. Tidak ada PDF yang diubah.");

                return self::FAILURE;
            }
            $siap[$slug] = $pdf->output();
        }
        File::ensureDirectoryExists($folder);
        foreach ($siap as $slug => $isi) {
            File::put("$folder/$slug.pdf", $isi);
        }
        $this->info(count($siap).' PDF dibuat.');

        return self::SUCCESS;
    }
}
