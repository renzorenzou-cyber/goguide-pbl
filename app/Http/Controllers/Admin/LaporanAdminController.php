<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Guide;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanAdminController extends Controller
{
    public function index(Request $request)
    {
        $data = $this->data($request);
        $data['guides'] = Guide::disetujui()->orderBy('nama_guide')->get(['id_guide', 'nama_guide']);

        return view('admin.laporan.index', $data);
    }

    public function pdf(Request $request)
    {
        $d = $this->data($request);

        return Pdf::loadView('pdf.laporan', $d)
            ->setPaper('a4', 'landscape')
            ->download("laporan-tour-{$d['dari']}-sd-{$d['sampai']}.pdf");
    }

    public function csv(Request $request)
    {
        $d = $this->data($request);

        return response()->streamDownload(function () use ($d) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM supaya Excel membaca UTF-8
            fputcsv($out, ['No', 'Tanggal tour', 'Kode booking', 'Paket', 'Guide', 'Wisatawan', 'Peserta',
                'Total bayar', 'Fee guide', 'Status fee', 'BBM', 'Sisa pengelola'], ';');

            foreach ($d['rows'] as $i => $r) {
                fputcsv($out, [$i + 1, $r['tanggal'], $r['kode'], $r['paket'], $r['guide'], $r['wisatawan'],
                    $r['peserta'], $r['total'], $r['fee'], $r['fee_status'], $r['bbm'], $r['sisa']], ';');
            }
            fclose($out);
        }, "laporan-tour-{$d['dari']}-sd-{$d['sampai']}.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Data laporan: tour selesai pada rentang tanggal tour, boleh difilter per guide. */
    private function data(Request $request): array
    {
        $dari   = $this->tanggal($request->query('dari')) ?? now()->startOfMonth()->toDateString();
        $sampai = $this->tanggal($request->query('sampai')) ?? now()->endOfMonth()->toDateString();
        if ($sampai < $dari) {
            [$dari, $sampai] = [$sampai, $dari];
        }

        $filterGuide = $request->filled('guide') ? Guide::find($request->query('guide')) : null;

        $booking = Booking::with(['guide', 'paket', 'wisatawan', 'bahanBakar'])
            ->where('status', 'selesai')
            ->whereBetween('tanggal_booking', [$dari, $sampai])
            ->when($filterGuide, fn ($q) => $q->where('id_guide', $filterGuide->id_guide))
            ->orderBy('tanggal_booking')
            ->orderBy('id_booking')
            ->get();

        $rows = $booking->map(function ($b) {
            $bbm = (int) $b->bahanBakar->sum('total_biaya');

            return [
                'tanggal'    => $b->tanggal_booking->format('d/m/Y'),
                'kode'       => $b->kode_booking,
                'paket'      => $b->paket?->nama_paket ?? '-',
                'id_guide'   => $b->id_guide,
                'guide'      => $b->guide?->nama_guide ?? '-',
                'wisatawan'  => $b->wisatawan?->nama_wisatawan ?? '-',
                'peserta'    => (int) $b->jumlah_peserta,
                'total'      => (int) $b->total_bayar,
                'fee'        => (int) $b->fee_guide,
                'fee_status' => $b->status_bayar_guide === 'sudah' ? 'Sudah dibayar' : 'Belum dibayar',
                'bbm'        => $bbm,
                'sisa'       => (int) $b->total_bayar - (int) $b->fee_guide - $bbm,
            ];
        });

        $perGuide = $rows->groupBy('id_guide')->map(fn ($g) => [
            'id'        => $g->first()['id_guide'],
            'nama'      => $g->first()['guide'],
            'tour'      => $g->count(),
            'peserta'   => $g->sum('peserta'),
            'total'     => $g->sum('total'),
            'fee'       => $g->sum('fee'),
            'fee_belum' => $g->where('fee_status', 'Belum dibayar')->sum('fee'),
            'bbm'       => $g->sum('bbm'),
            'sisa'      => $g->sum('sisa'),
        ])->sortByDesc('total')->values();

        $ringkas = [
            'tour'      => $rows->count(),
            'peserta'   => $rows->sum('peserta'),
            'total'     => $rows->sum('total'),
            'fee'       => $rows->sum('fee'),
            'fee_belum' => $rows->where('fee_status', 'Belum dibayar')->sum('fee'),
            'bbm'       => $rows->sum('bbm'),
            'sisa'      => $rows->sum('sisa'),
        ];

        return compact('dari', 'sampai', 'filterGuide', 'rows', 'perGuide', 'ringkas');
    }

    private function tanggal($nilai): ?string
    {
        try {
            return $nilai ? Carbon::createFromFormat('Y-m-d', $nilai)->toDateString() : null;
        } catch (\Throwable $e) {
            return null;
        }
    }
}