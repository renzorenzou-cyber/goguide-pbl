<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Guide;
use App\Models\ObjekWisata;
use App\Models\PaketWisata;
use App\Models\Wisatawan;

class DashboardController extends Controller
{
    public function index()
    {
        // Semua angka dihitung dari data di database
        $stat = [
            'wisatawan'     => Wisatawan::count(),
            'guide'         => Guide::disetujui()->count(),
            'objek'         => ObjekWisata::count(),
            'paket'         => PaketWisata::count(),
            'booking'       => Booking::count(),
            'pemasukan'     => Booking::whereIn('status', ['sudah_bayar', 'dikonfirmasi', 'selesai'])->sum('total_bayar'),
            'perlu_approve' => Booking::where('status', 'sudah_bayar')->count(),
        ];

        $perStatus = Booking::selectRaw('status, count(*) as jumlah')->groupBy('status')->pluck('jumlah', 'status');

        $menunggu = Guide::where('status_verifikasi', 'Menunggu')->latest()->get();

        $bookingTerbaru = Booking::with(['wisatawan', 'paket', 'guide'])
            ->orderByDesc('tanggal_transaksi')
            ->take(10)
            ->get();

                    // Ringkasan bulan berjalan: tour selesai pada bulan ini (sama dengan halaman Laporan)
        $tourBulanIni = Booking::with('bahanBakar')
            ->where('status', 'selesai')
            ->whereBetween('tanggal_booking', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
            ->get();

        $bulan = [
            'tour'      => $tourBulanIni->count(),
            'pemasukan' => (int) $tourBulanIni->sum('total_bayar'),
            'fee'       => (int) $tourBulanIni->sum('fee_guide'),
            'bbm'       => (int) $tourBulanIni->flatMap(fn ($b) => $b->bahanBakar)->sum('total_biaya'),
        ];
        $bulan['sisa'] = $bulan['pemasukan'] - $bulan['fee'] - $bulan['bbm'];

                return view('admin.dashboard', compact('stat', 'perStatus', 'menunggu', 'bookingTerbaru', 'bulan'));
    }
}
