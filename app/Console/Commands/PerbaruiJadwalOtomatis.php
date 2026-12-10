<?php

namespace App\Console\Commands;

use App\Models\Guide;
use App\Services\JadwalOtomatis;
use Illuminate\Console\Command;

class PerbaruiJadwalOtomatis extends Command
{
    protected $signature = 'jadwal:perbarui';
    protected $description = 'Aktifkan jadwal bulan berjalan untuk guide yang menghidupkan jadwal otomatis';

    public function handle(): int
    {
        $jumlahGuide = 0;
        $total = 0;

        Guide::where('jadwal_otomatis', true)
            ->where('status_verifikasi', 'Terverifikasi')
            ->where('status', 'Aktif')
            ->each(function (Guide $guide) use (&$jumlahGuide, &$total) {
                $total += JadwalOtomatis::perbaruiOtomatis($guide);
                $jumlahGuide++;
            });

        $this->info("Jadwal otomatis: {$jumlahGuide} guide diproses, {$total} tanggal baru diaktifkan.");

        return self::SUCCESS;
    }
}