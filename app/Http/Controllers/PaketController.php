<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\PaketWisata;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PaketController extends Controller
{
    /**
     * Daftar paket aktif: pencarian, filter beberapa area sekaligus, dan pagination.
     * Bila wisatawan memilih beberapa area (mis. Ubud dan Nusa Penida), paket yang mencakup
     * semua area pilihan tampil paling atas, lalu paket yang mencakup sebagian.
     */
    public function index(Request $request)
    {
        // Mendukung ?area[]=2&area[]=5 maupun ?area=2 (tautan lama)
        $areaDipilih = collect(Arr::wrap($request->input('area')))
            ->filter(fn ($v) => is_numeric($v))
            ->map(fn ($v) => (int) $v)
            ->unique()
            ->values();

        $pakets = PaketWisata::aktif()
            ->select('paket_wisata.*')
            ->with('objek.area', 'objek.kategori')
            ->withCount(['guide as jumlah_guide' => fn ($q) => $q->where('guide.status_verifikasi', 'Terverifikasi')->where('guide.status', 'Aktif')])
            ->withCount(['ulasan as jumlah_ulasan' => fn ($q) => $q->whereNotNull('rating_paket')])
            ->withAvg(['ulasan as rating_rata' => fn ($q) => $q->whereNotNull('rating_paket')], 'rating_paket')
            ->when($areaDipilih->isNotEmpty(), function ($q) use ($areaDipilih) {
                $q->whereHas('objek', fn ($o) => $o->whereIn('objek_wisata.id_area', $areaDipilih))
                  // Jumlah area pilihan yang tercakup paket ini
                  ->addSelect(['area_cocok' => DB::table('detail_paket_wisata as d')
                      ->join('objek_wisata as o', 'o.id_objek', '=', 'd.id_objek')
                      ->whereColumn('d.id_paket', 'paket_wisata.id_paket')
                      ->whereIn('o.id_area', $areaDipilih)
                      ->selectRaw('count(distinct o.id_area)')])
                  ->orderByDesc('area_cocok');
            })
            ->when($request->q, function ($q, $kata) {
                $q->where(function ($w) use ($kata) {
                    $w->where('nama_paket', 'like', "%{$kata}%")
                      ->orWhere('deskripsi', 'like', "%{$kata}%")
                      ->orWhereHas('objek', fn ($o) => $o->where('nama_objek', 'like', "%{$kata}%"));
                });
            })
            ->orderByDesc('paket_wisata.id_paket')
            ->paginate(9)
            ->withQueryString();

        $areas = Area::orderBy('nama_area')->get();

        // Ada paket yang mencakup semua area pilihan? (dipakai untuk pesan di halaman)
        $adaSemuaCocok = $areaDipilih->count() > 1
            && $pakets->contains(fn ($p) => (int) $p->area_cocok === $areaDipilih->count());

        return view('paket.index', compact('pakets', 'areas', 'areaDipilih', 'adaSemuaCocok'));
    }

        public function show(Request $request, PaketWisata $paket)
    {
        abort_unless($paket->status === 'Aktif', 404);

        $paket->load('objek.area', 'objek.kategori');

        $guides = $paket->guide()->disetujui()
    ->with(['user', 'bahasa', 'paket.objek.kategori'])
    ->withCount(['booking as tour_selesai' => fn ($q) => $q->where('status', 'selesai')])
    ->orderByDesc('rating')
    ->get();
foreach ($guides as $g) {
    $g->tanggal_terdekat = $g->tanggalTersedia();
    // Spesialisasi diambil dari kategori wisata paket yang ditangani guide
    $g->spesialis = $g->paket->flatMap(fn ($p) => $p->objek)
        ->pluck('kategori.nama_kategori')->filter()->unique()->take(3)->implode(', ');
}

        
                // Rating wisata dihitung dari kolom rating_paket (bukan rating guide)
        $ratingPaket  = $paket->ulasan()->whereNotNull('ulasan.rating_paket')->avg('ulasan.rating_paket');
        $jumlahUlasan = $paket->ulasan()->whereNotNull('ulasan.rating_paket')->count();
        // Ulasan peserta untuk paket ini (yang ada komentarnya), terbaru dulu
        $ulasanPaket = $paket->ulasan()
    ->whereNotNull('ulasan.rating_paket')
    ->whereNotNull('ulasan.komentar')
    ->where('ulasan.komentar', '!=', '')
    ->with('wisatawan')
    ->orderByDesc('ulasan.created_at')
    ->limit(30)
    ->get();

        // Cek ketersediaan (dijalankan bila guide atau tanggal dikirim lewat form)
        $hasil = null;
        $guidePilihan = null;

        if ($request->filled('guide') || $request->filled('tanggal')) {
            $v = Validator::make($request->query(), [
                'guide'   => ['required', 'integer'],
                'tanggal' => ['required', 'date_format:Y-m-d'],
            ], [
                'guide.required'   => 'Pilih guide terlebih dahulu.',
                'tanggal.required' => 'Pilih tanggal terlebih dahulu.',
                'date_format'      => 'Format tanggal tidak valid.',
            ]);

            if ($v->fails()) {
                $hasil = [false, $v->errors()->first()];
            } else {
                $guidePilihan = $guides->firstWhere('id_guide', (int) $request->query('guide'));
                $hasil = $guidePilihan
                    ? $guidePilihan->cekKetersediaan($request->query('tanggal'))
                    : [false, 'Guide tersebut tidak menangani paket ini.'];
            }
        }

        $rencana = $paket->rencanaKunjungan(config('goguide.jam_mulai_default', '08:00'));

        return view('paket.show', compact(
    'paket', 'guides', 'hasil', 'guidePilihan', 'rencana', 'ratingPaket', 'jumlahUlasan', 'ulasanPaket'
));
    }
}