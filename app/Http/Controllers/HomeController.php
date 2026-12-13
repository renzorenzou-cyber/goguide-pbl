<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Guide;
use App\Models\PaketWisata;
use Illuminate\Http\Request;
use App\Models\Booking;

class HomeController extends Controller
{
    /** Jumlah paket yang tampil di halaman utama. Sisanya ada di halaman /paket. */
    private const PAKET_DI_HOME = 6;
    /** Jumlah slide di hero beranda. */
    private const HERO_SLIDE = 5;

    public function index(Request $request)
    {
        $areas = Area::orderBy('nama_area')->get();

        // Filter dasar (dipakai untuk menghitung total dan mengambil data)
        $dasar = PaketWisata::aktif()
            // Filter area (chip)
            ->when($request->area, fn ($q, $idArea) =>
                $q->whereHas('objek', fn ($o) => $o->where('objek_wisata.id_area', $idArea)))
            // Pencarian: nama paket, deskripsi, atau nama objek
            ->when($request->q, function ($q, $kata) {
                $q->where(function ($w) use ($kata) {
                    $w->where('nama_paket', 'like', "%{$kata}%")
                      ->orWhere('deskripsi', 'like', "%{$kata}%")
                      ->orWhereHas('objek', fn ($o) => $o->where('nama_objek', 'like', "%{$kata}%"));
                });
            });

        $totalPaket = (clone $dasar)->count();

        $pakets = (clone $dasar)
    ->with(['objek.area', 'objek.kategori', 'guide' => fn ($q) => $q->disetujui()->orderByDesc('rating')])
    ->withCount(['guide as jumlah_guide' => fn ($q) => $q->where('guide.status_verifikasi', 'Terverifikasi')->where('guide.status', 'Aktif')])
    ->withCount(['ulasan as jumlah_ulasan' => fn ($q) => $q->whereNotNull('rating_paket')])
    ->withAvg(['ulasan as rating_rata' => fn ($q) => $q->whereNotNull('rating_paket')], 'rating_paket')
    ->orderByDesc('paket_wisata.id_paket')
    ->take(self::PAKET_DI_HOME)
    ->get();

        // Maksimal 3 guide di beranda (1 baris). Aturan sama dengan halaman /guides.
        $guides = Guide::disetujui()
            ->has('paket')
            ->with(['user', 'bahasa', 'paket.objek.kategori'])
            ->withCount(['paket', 'ulasan'])
            ->orderByDesc('rating')
            ->take(3)
            ->get();


                // Slide hero: satu slide = satu paket + guide yang BENAR-BENAR menjual paket itu
        // (lewat tour_guide). Putaran 1 mengutamakan guide yang beda di tiap slide,
        // putaran 2 mengisi sisa slot kalau guide-nya memang tidak cukup banyak.
        $kandidat = PaketWisata::aktif()
            ->whereHas('guide', fn ($q) => $q->disetujui())
            ->with([
                'galeri',
                'objek.area',
                'guide' => fn ($q) => $q->disetujui()->with('user')->withCount('ulasan')->orderByDesc('rating'),
            ])
            ->orderByDesc('paket_wisata.id_paket')
            ->take(30)
            ->get()
            ->filter(fn ($p) => $p->guide->isNotEmpty());

        $heroSlides    = collect();
        $paketTerpakai = [];
        $guideTerpakai = [];
        $hitungGuide   = [];   // berapa kali tiap guide sudah tampil

        foreach ([true, false] as $wajibGuideBeda) {
            foreach ($kandidat as $p) {
                if ($heroSlides->count() >= self::HERO_SLIDE) {
                    break 2;
                }
                if (in_array($p->id_paket, $paketTerpakai)) {
                    continue;
                }

                $g = $p->guide->first(fn ($x) => ! in_array($x->id_guide, $guideTerpakai));
                if (! $g) {
                    if ($wajibGuideBeda) {
                        continue;
                    }
                    // pilih guide yang paling jarang tampil
                    $g = $p->guide->sortBy(fn ($x) => $hitungGuide[$x->id_guide] ?? 0)->first();
                }

                $paketTerpakai[] = $p->id_paket;
                $guideTerpakai[] = $g->id_guide;
                $hitungGuide[$g->id_guide] = ($hitungGuide[$g->id_guide] ?? 0) + 1;

                // Foto: cover paket, lalu galeri, lalu foto objek, lalu foto default
                $foto = $p->foto_url
                    ?: $p->galeri->map(fn ($f) => $f->foto_url)->filter()->first()
                    ?: $p->objek->map(fn ($o) => $o->foto_url)->filter()->first()
                    ?: asset('images/hero.jpg');

                $area = $p->objek->first()?->area?->nama_area;

                $heroSlides->push([
                    'paket'         => $p->nama_paket,
                    'harga'         => (int) $p->harga_paket,
                    'durasi'        => $p->durasi,
                    'foto'          => $foto,
                    'url'           => route('paket.show', $p),
                    'guide'         => $g->nama_guide,
                    'guide_foto'    => $g->foto_url,
                    'guide_label'   => $area ? "Guide {$area}" : 'Guide Lokal',
                    'guide_rating'  => (float) $g->rating,
                    'guide_ulasan'  => (int) $g->ulasan_count,
                    'guide_lisensi' => filled($g->sertifikat_file),
                    'guide_url'     => route('guides.show', $g),
                     'guide_tersedia' => ($t = $g->tanggalTersedia(1)->first())
                        ? \Carbon\Carbon::parse($t)->locale('id')->translatedFormat('j M') : null,
                ]);
            }
        }

                // Angka asli untuk baris "dipercaya" di hero
        $jumlahGuide = Guide::disetujui()->count();
        $jumlahTour  = Booking::where('status', 'selesai')->count();
        $ratingRata  = (float) Guide::disetujui()->where('rating', '>', 0)->avg('rating');
        $guideAvatar = Guide::disetujui()->orderByDesc('rating')->take(4)->get();

               return view('home', compact(
            'areas', 'pakets', 'totalPaket', 'guides', 'heroSlides',
            'jumlahGuide', 'jumlahTour', 'ratingRata', 'guideAvatar'
        ));
    }
}