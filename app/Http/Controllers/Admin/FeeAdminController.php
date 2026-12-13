<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Guide;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class FeeAdminController extends Controller
{
    /** Rekap fee guide dari booking yang sudah selesai. */
    public function index(Request $request)
    {
        $tab = $request->query('status') === 'sudah' ? 'sudah' : 'belum';

        $selesai = fn () => Booking::where('status', 'selesai');

        $ringkas = [
            'belum_total' => (int) $selesai()->where('status_bayar_guide', 'belum')->sum('fee_guide'),
            'belum_n'     => $selesai()->where('status_bayar_guide', 'belum')->count(),
            'sudah_total' => (int) $selesai()->where('status_bayar_guide', 'sudah')->sum('fee_guide'),
            'sudah_n'     => $selesai()->where('status_bayar_guide', 'sudah')->count(),
        ];

        // Fee yang masih harus dibayar, dikelompokkan per guide
        $perGuide = $selesai()->where('status_bayar_guide', 'belum')
            ->selectRaw('id_guide, count(*) as jumlah, sum(fee_guide) as total_fee')
            ->groupBy('id_guide')
            ->with('guide')
            ->get()
            ->sortByDesc('total_fee')
            ->values();

        $filterGuide = $request->filled('guide') ? Guide::find($request->query('guide')) : null;

        $bookings = $selesai()->with(['guide', 'paket', 'wisatawan'])
            ->where('status_bayar_guide', $tab)
            ->when($filterGuide, fn ($q) => $q->where('id_guide', $filterGuide->id_guide))
            ->when($request->q, fn ($q, $kw) => $q->where('kode_booking', 'like', "%{$kw}%"))
            ->orderByDesc('tanggal_booking')
            ->paginate(10)
            ->withQueryString();

        return view('admin.fee.index', compact('tab', 'ringkas', 'perGuide', 'bookings', 'filterGuide'));
    }
    /** Unduh rekap fee sebagai PDF, mengikuti tab dan filter yang sedang dibuka. */
public function pdf(Request $request)
{
    $tab = $request->query('status') === 'sudah' ? 'sudah' : 'belum';
    $filterGuide = $request->filled('guide') ? Guide::find($request->query('guide')) : null;

    $bookings = Booking::with(['guide', 'paket'])
        ->where('status', 'selesai')
        ->where('status_bayar_guide', $tab)
        ->when($filterGuide, fn ($q) => $q->where('id_guide', $filterGuide->id_guide))
        ->when($request->q, fn ($q, $kw) => $q->where('kode_booking', 'like', "%{$kw}%"))
        ->orderBy('id_guide')
        ->orderByDesc('tanggal_booking')
        ->get();

    $totalFee = $bookings->sum('fee_guide');

    $perGuide = $bookings->groupBy('id_guide')->map(fn ($g) => [
        'nama'   => $g->first()->guide?->nama_guide ?? 'Guide #' . $g->first()->id_guide,
        'jumlah' => $g->count(),
        'total'  => $g->sum('fee_guide'),
    ])->sortByDesc('total')->values();

    return Pdf::loadView('pdf.fee', compact('bookings', 'perGuide', 'totalFee', 'tab', 'filterGuide'))
        ->setPaper('a4', 'landscape')
        ->download('rekap-fee-' . $tab . '-' . now()->format('Ymd') . '.pdf');
}

        

        /** Tandai fee satu booking sudah dibayarkan ke guide, wajib lampirkan bukti transfer. */
    public function bayar(Request $request, $id)
    {
        $booking = Booking::with(['guide', 'paket'])->findOrFail($id);

        if ($booking->status !== 'selesai') {
            return back()->with('error', 'Fee hanya bisa dibayarkan setelah tour selesai.');
        }
        if ($booking->status_bayar_guide === 'sudah') {
            return back()->with('error', 'Fee booking ini sudah ditandai dibayar.');
        }

        $request->validate([
            'bukti' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:2048'],
        ], [
            'bukti.required' => 'Unggah bukti pembayaran fee (foto atau PDF).',
            'bukti.mimes'    => 'Bukti harus berformat JPG, PNG, WebP, atau PDF.',
            'bukti.max'      => 'Ukuran bukti maksimal 2 MB.',
        ]);

        $path = $request->file('bukti')->store('bukti-fee');   // privat

        $booking->update([
            'status_bayar_guide' => 'sudah',
            'tanggal_bayar_guide' => now(),
            'bukti_bayar_guide'  => $path,
        ]);

        $rp = 'Rp' . number_format($booking->fee_guide, 0, ',', '.');

        if ($booking->guide?->id_user) {
            Notifikasi::create([
                'id_user' => $booking->guide->id_user, 'id_booking' => $booking->id_booking,
                'jenis' => 'fee_dibayar', 'judul' => 'Fee tour dibayarkan',
                'isi' => "Fee {$rp} untuk booking {$booking->kode_booking} sudah dibayarkan admin. Bukti pembayaran ada di dashboard dan email kamu.",
                'dibaca' => false,
            ]);
        }

        $terkirim = $this->emailFee($booking, $rp, $path);

        return back()->with('success', "Fee {$rp} untuk {$booking->kode_booking} ditandai sudah dibayar ke {$booking->guide?->nama_guide}."
            . ($terkirim ? ' Rincian dan bukti dikirim ke email guide.' : ' Email ke guide gagal terkirim (lihat laravel.log).'));
    }

    /** Email rincian fee + bukti transfer ke guide. True bila terkirim. */
    private function emailFee(Booking $booking, string $rp, string $pathBukti): bool
    {
        $guide = $booking->guide;
        if (! $guide?->email) {
            return false;
        }

        $persen   = $booking->total_bayar > 0 ? round($booking->fee_guide / $booking->total_bayar * 100, 1) : 0;
        $komponen = collect(config('goguide.komponen_fee', []))->map(fn ($k) => "  - {$k}")->implode("\n");

        $isi = "Halo {$guide->nama_guide},\n\n"
            . "Fee tour kamu sudah dibayarkan oleh admin. Bukti pembayaran terlampir.\n\n"
            . "Kode booking          : {$booking->kode_booking}\n"
            . 'Paket                 : ' . ($booking->paket?->nama_paket ?? '-') . "\n"
            . 'Tanggal tour          : ' . $booking->tanggal_booking->format('d M Y') . "\n"
            . "Peserta               : {$booking->jumlah_peserta} orang\n"
            . 'Total bayar wisatawan : Rp' . number_format($booking->total_bayar, 0, ',', '.') . "\n"
            . "Fee guide ({$persen}%)    : {$rp}\n\n"
            . "Fee tersebut sudah mencakup:\n{$komponen}\n\n"
            . "Salam,\nGo Guide";

        try {
            Mail::raw($isi, function ($m) use ($guide, $booking, $pathBukti) {
                $m->to($guide->email)->subject("Fee tour {$booking->kode_booking} sudah dibayarkan");
                $m->attach(Storage::path($pathBukti));
            });

            return true;
        } catch (\Throwable $e) {
            Log::warning('Email fee guide gagal dikirim: ' . $e->getMessage(), ['tujuan' => $guide->email]);

            return false;
        }
    }
}