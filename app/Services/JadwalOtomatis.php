<?php

namespace App\Services;

use App\Models\Guide;
use App\Models\JadwalGuide;
use Carbon\Carbon;

class JadwalOtomatis
{
    /**
     * Aktifkan semua hari pada bulan $bulan (paling cepat mulai besok) memakai jam layanan guide.
     * Tanggal yang sudah ada dilewati (jam, catatan, dan statusnya, termasuk Libur, tidak diubah).
     * Mengembalikan jumlah tanggal baru.
     */
    public static function isiBulan(Guide $guide, Carbon $bulan): int
    {
        $awal  = $bulan->copy()->startOfMonth()->startOfDay();
        $akhir = $bulan->copy()->endOfMonth()->startOfDay();
        $besok = today()->addDay();
        $dari  = $awal->lt($besok) ? $besok->copy() : $awal;

        if ($dari->gt($akhir)) {
            return 0;
        }

        $jamMulai   = substr((string) ($guide->jam_layanan_mulai ?: '08:00'), 0, 5);
        $jamSelesai = substr((string) ($guide->jam_layanan_selesai ?: '17:00'), 0, 5);

        $sudahAda = $guide->jadwal()
            ->whereBetween('tanggal_aktif', [$dari->toDateString(), $akhir->toDateString()])
            ->pluck('tanggal_aktif')
            ->map(fn ($t) => $t->toDateString())
            ->all();

        $baris = [];
        for ($t = $dari->copy(); $t->lte($akhir); $t->addDay()) {
            $tgl = $t->toDateString();

            if (! in_array($tgl, $sudahAda, true)) {
                $baris[] = [
                    'id_guide'      => $guide->id_guide,
                    'tanggal_aktif' => $tgl,
                    'jam_mulai'     => $jamMulai,
                    'jam_selesai'   => $jamSelesai,
                    'status'        => 'Tersedia',
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ];
            }
        }

        return $baris ? (int) JadwalGuide::insertOrIgnore($baris) : 0;
    }

    /** Bulan berjalan; di 7 hari terakhir bulan, bulan depan ikut disiapkan supaya tanggal 1 sudah aktif. */
    public static function perbaruiOtomatis(Guide $guide): int
    {
        $baru = self::isiBulan($guide, now());

        if (now()->endOfMonth()->day - now()->day <= 6) {
            $baru += self::isiBulan($guide, now()->addMonthNoOverflow());
        }

        return $baru;
    }
}