@extends('layouts.site')

@section('title', $paket->nama_paket . ' - GoGuide')

@section('content')
@php
    $besok      = now()->addDay()->toDateString();
    $tanggal    = request('tanggal');
    $maxPeserta = (int) config('goguide.max_peserta', 20);
    $peserta    = max(1, min((int) request('peserta', 1), $maxPeserta));

    $areaPaket     = $paket->objek->map(fn ($o) => $o->area->nama_area)->unique()->implode(', ');
    $kategoriPaket = $paket->objek->map(fn ($o) => $o->kategori->nama_kategori)->unique()->implode(', ');
    $lokasiUtama   = $paket->objek->pluck('nama_objek')->take(2)->implode(', ');
    $fasilitas     = collect(preg_split('/\r\n|\r|\n/', (string) $paket->fasilitas))
                        ->map(fn ($f) => trim($f))->filter()->values();
    $jam           = fn ($j) => str_replace(':', '.', $j);

    // ---- Data untuk pemilih guide ----
    $guideDipilihId = request('guide') ? (int) request('guide') : optional($guides->first())->id_guide;
    $jmlBesok       = $guides->filter(fn ($g) => $g->tanggal_terdekat->first() === $besok)->count();
    // Daftar bahasa yang dipakai guide di paket ini + jumlah guide per bahasa
    $daftarBahasa = $guides->flatMap(fn ($g) => $g->bahasa->pluck('nama_bahasa')->unique())->countBy()->sortDesc();

    // Tombol "Lanjutkan" aktif bila hasil cek dari server sukses untuk guide + tanggal ini
    $serverOk = ($hasil && $hasil[0] && $guidePilihan)
        ? ['guide' => $guidePilihan->id_guide, 'tanggal' => $tanggal]
        : null;
    $peran      = auth()->user()?->role;
    $bolehBooking = ! in_array($peran, ['admin', 'guide'], true);
@endphp

<style>
    /* Kartu guide (versi ringkas) */
    .gcard { border: 2px solid #e2e8f0; background: #fff; transition: border-color .15s, background-color .15s, box-shadow .15s; cursor: pointer; }
    .gcard:hover { border-color: #cbd5e1; }
    .gcard.is-sel { border-color: #f26522; background: #fff7f2; box-shadow: 0 4px 14px rgba(242,101,34,.18); }
    .gcard .g-radio { width: 16px; height: 16px; border-radius: 999px; border: 2px solid #cbd5e1; background: #fff; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .gcard.is-sel .g-radio { border-color: #133961; }
    .gcard.is-sel .g-radio::after { content: ""; width: 8px; height: 8px; border-radius: 999px; background: #133961; }
    .gcard .g-badge { display: none; }
    .gcard.is-sel .g-badge { display: inline-flex; }
    .gchip.is-on { background: #133961; border-color: #133961; color: #fff; }
    /* Filter di atas latar biru: aktif = orange */
    .gfilter.is-on { background: #f26522; border-color: #f26522; color: #fff; }
    #guide-list { scrollbar-width: thin; scrollbar-color: rgba(255,255,255,.65) rgba(255,255,255,.12); }
    #guide-list::-webkit-scrollbar { width: 8px; }
    #guide-list::-webkit-scrollbar-track { background: rgba(255,255,255,.12); border-radius: 999px; }
    #guide-list::-webkit-scrollbar-thumb { background: rgba(255,255,255,.65); border-radius: 999px; }
    
    /* ===== Kartu guide diperbesar (biar jelas dilihat wisatawan) ===== */
    .gcard { padding: 14px; }
    .gcard .g-foto { width: 72px; height: 72px; }
    .gcard .g-lisensi { width: 22px; height: 22px; font-size: 11px; }
    .gcard .g-nama { font-size: 17px; line-height: 1.25; white-space: normal; overflow: visible; }
    .gcard .g-meta { font-size: 13.5px; line-height: 1.4; margin-top: 3px; }
    .gcard .g-meta .fa-star { font-size: 13px; }
    .gcard .g-spes { font-size: 13px; margin-top: 4px; white-space: normal; overflow: visible; }
    .gcard .g-chip { font-size: 13px; padding: 4px 10px; border-radius: 8px; }
    .gcard .g-status { font-size: 12.5px; padding: 3px 9px; border-radius: 8px; }
    .gcard .g-link { font-size: 13px; }
    .gcard .g-badge { font-size: 11px; padding: 3px 8px; }
    .gcard .g-radio { width: 20px; height: 20px; }
    .gcard.is-sel .g-radio::after { width: 10px; height: 10px; }
</style>

<section class="py-10">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">

        <a href="{{ route('home') }}#paket" class="text-sm text-slate-500 hover:text-brand-blue">
            <i class="fa-solid fa-arrow-left text-xs mr-1"></i> Kembali ke Semua Paket
        </a>

        <div class="mt-4 grid gap-8 lg:grid-cols-3">

            {{-- ================= KOLOM KIRI ================= --}}
            <div class="lg:col-span-2 min-w-0">

                <h1 class="text-3xl font-extrabold text-slate-900">{{ $paket->nama_paket }}</h1>

                {{-- Chip info --}}
                <div class="mt-3 flex flex-wrap gap-2 text-xs text-slate-600">
                    <span class="px-3 py-1 rounded-full bg-slate-100">Durasi: <b>{{ $paket->durasi }}</b></span>
                    @if($areaPaket)
                        <span class="px-3 py-1 rounded-full bg-slate-100">Area: <b>{{ $areaPaket }}</b></span>
                    @endif
                    <span class="px-3 py-1 rounded-full bg-slate-100">
                        Rating:
                        @if($jumlahUlasan > 0)
                            <i class="fa-solid fa-star text-amber-400"></i>
                            <b>{{ number_format($ratingPaket, 1) }}</b> ({{ $jumlahUlasan }} ulasan)
                        @else
                            <b>Belum ada ulasan</b>
                        @endif
                    </span>
                    @if($kategoriPaket)
                        <span class="px-3 py-1 rounded-full bg-slate-100">Kategori: <b>{{ $kategoriPaket }}</b></span>
                    @endif
                </div>

                {{-- Galeri --}}
                <div class="mt-5">
                    @include('partials.galeri-paket', ['paket' => $paket])
                </div>

                @if($paket->deskripsi)
                    <p class="text-slate-600 mt-5 leading-relaxed">{{ $paket->deskripsi }}</p>
                @endif

                {{-- ===== Itinerary ===== --}}
                <h2 class="text-xl font-extrabold text-slate-900 mt-10">Rencana Perjalanan (Itinerary)</h2>
                <p class="text-sm text-slate-500 mt-1">
                    Mulai {{ $jam($rencana['mulai']) }} &bull; Durasi {{ $paket->durasi }} &bull;
                    Perkiraan selesai {{ $jam($rencana['selesai']) }} &bull; Jam mulai bisa disesuaikan saat booking.
                </p>

                <ol class="mt-6">
                    @foreach($rencana['stops'] as $s)
                        @php $o = $s['objek']; @endphp
                        <li class="relative flex gap-4 pb-7 last:pb-0">
                            @if(! $loop->last)
                                <span class="absolute left-4 top-9 bottom-0 w-px bg-slate-200" aria-hidden="true"></span>
                            @endif

                            <div class="relative z-10 w-8 h-8 rounded-full bg-brand-darkBlue text-white flex items-center justify-center text-sm font-extrabold shrink-0">
                                {{ $loop->iteration }}
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-start justify-between gap-x-3 gap-y-1">
                                    <p class="font-bold text-slate-900">
                                        <span class="text-brand-blue">{{ $jam($s['tiba']) }} &ndash; {{ $jam($s['selesai']) }}</span>
                                        <span class="ml-2"><i class="fa-solid fa-location-dot text-brand-orange text-sm"></i> {{ $o->nama_objek }}</span>
                                    </p>
                                    <span class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full">
                                        <i class="fa-regular fa-clock"></i> Durasi {{ \App\Models\PaketWisata::labelMenit($s['lama']) }}
                                    </span>
                                </div>

                                <p class="text-xs text-slate-400 mt-0.5">
                                    {{ $o->kategori->nama_kategori }} &middot; {{ $o->area->nama_area }}, {{ $o->area->kabupaten }}
                                </p>
                                @if($o->deskripsi)
                                    <p class="text-sm text-slate-600 mt-1.5">{{ $o->deskripsi }}</p>
                                @endif

                                @if(! $loop->last && $rencana['jeda'] > 0)
                                    <p class="mt-3 text-xs text-slate-400">
                                        <i class="fa-solid fa-route mr-1"></i>
                                        Perjalanan dan istirahat &plusmn; {{ \App\Models\PaketWisata::labelMenit($rencana['jeda']) }}
                                    </p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ol>

                {{-- ===== Ulasan peserta ===== --}}
                <div id="ulasan-paket" class="mt-12">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-xl font-extrabold text-slate-900">Ulasan Peserta ({{ $jumlahUlasan }})</h2>
                        @if($jumlahUlasan > 0)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-slate-100 text-xs font-bold text-slate-700">
                                <i class="fa-solid fa-star text-amber-400"></i>
                                {{ number_format($ratingPaket, 1) }} / 5
                                <span class="font-medium text-slate-400">&middot; {{ $jumlahUlasan }} Ulasan</span>
                            </span>
                        @endif
                    </div>

                    @if($ulasanPaket->isEmpty())
                        <div class="mt-4 rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-10 text-center">
                            <div class="w-12 h-12 mx-auto rounded-full bg-amber-50 text-amber-400 flex items-center justify-center text-xl">
                                <i class="fa-regular fa-star"></i>
                            </div>
                            <p class="mt-3 font-bold text-slate-800">Belum ada ulasan</p>
                            <p class="mt-1 text-sm text-slate-500">Jadilah yang pertama! Ulasan muncul setelah peserta menyelesaikan tour paket ini.</p>
                        </div>
                    @else
                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            @foreach($ulasanPaket as $u)
                                @php
                                    $namaU    = $u->wisatawan->nama_wisatawan ?? 'Wisatawan';
                                    $inisialU = collect(explode(' ', $namaU))->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->implode('');
                                    $waktuU   = $u->created_at?->locale('id')->diffForHumans();
                                @endphp
                                <div class="ulasan-item bg-white rounded-2xl border border-slate-200 p-4 {{ $loop->index >= 2 ? 'hidden' : '' }}">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-blue-50 text-brand-blue flex items-center justify-center text-xs font-extrabold shrink-0">{{ $inisialU }}</div>
                                        <div class="min-w-0">
                                            <p class="font-bold text-slate-900 text-sm leading-tight truncate">{{ $namaU }}</p>
                                            <p class="text-xs text-slate-400 flex items-center gap-1.5">
                                                @include('partials.bintang', ['nilai' => $u->rating_paket])
                                                @if($waktuU) <span>&middot; {{ $waktuU }}</span> @endif
                                            </p>
                                        </div>
                                    </div>
                                    <p class="mt-3 text-sm text-slate-600 leading-relaxed">{{ $u->komentar }}</p>
                                </div>
                            @endforeach
                        </div>

                        @if($ulasanPaket->count() > 2)
                            <button type="button" id="btn-semua-ulasan"
                                    class="mt-4 w-full py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-sm font-bold text-slate-700 transition">
                                <span id="teks-semua-ulasan">Lihat Semua Ulasan ({{ $jumlahUlasan }})</span>
                                <i class="fa-solid fa-arrow-right text-xs ml-1"></i>
                            </button>
                        @endif
                    @endif
                </div>

                {{-- ===== Pilih guide dan tanggal ===== --}}
                <div id="cek" class="mt-12 scroll-mt-40">
                    <div class="relative overflow-hidden rounded-3xl p-5 sm:p-6 shadow-lg"
                         style="background: linear-gradient(135deg, #133961 0%, #1e5288 100%);">
                        <div class="absolute -top-20 -right-12 w-56 h-56 rounded-full bg-white/5" aria-hidden="true"></div>
                        <div class="absolute -bottom-24 -left-10 w-64 h-64 rounded-full bg-white/5" aria-hidden="true"></div>

                        <div class="relative">
                            <span class="inline-flex items-center gap-2 text-brand-orange font-bold text-xs uppercase tracking-wide">
                                <i class="fa-solid fa-bolt"></i> Booking Guide
                            </span>
                            <h2 class="mt-1 text-xl font-extrabold text-white">Pilih Guide dan Tanggal</h2>

                            @if($guides->isEmpty())
                                <p class="mt-4 text-white/80">Belum ada guide yang menangani paket ini.</p>
                            @else
                                <form id="form-cek" method="GET" action="{{ route('paket.show', $paket->id_paket) }}#cek" class="mt-4">

                                    <div class="flex flex-wrap items-center gap-2">
                                        <div class="relative">
                                            <i class="fa-solid fa-arrow-down-wide-short absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                                            <select id="urut" class="pl-8 pr-8 py-2 rounded-xl border-0 bg-white text-sm text-slate-700 focus:ring-2 focus:ring-brand-orange">
                                                <option value="rating">Urutkan: Rating Tertinggi</option>
                                                <option value="tour">Urutkan: Tour Terbanyak</option>
                                                <option value="cepat">Urutkan: Tersedia Terdekat</option>
                                            </select>
                                        </div>
                                        <div class="relative flex-1 min-w-[180px]">
                                            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                                            <input id="cari" type="search" placeholder="Cari nama, spesialisasi, atau bahasa..."
                                                   class="w-full pl-9 pr-3 py-2 rounded-xl border-0 bg-white text-sm focus:ring-2 focus:ring-brand-orange">
                                        </div>
                                    </div>

                                    <div class="mt-3 flex flex-wrap gap-2 text-xs font-semibold">
                                        <button type="button" data-filter="semua" class="gfilter is-on px-3 py-1.5 rounded-full border border-white/25 bg-white/10 hover:bg-white/20 text-white transition">
                                            Semua ({{ $guides->count() }})
                                        </button>
                                        <button type="button" data-filter="besok" class="gfilter px-3 py-1.5 rounded-full border border-white/25 bg-white/10 hover:bg-white/20 text-white transition">
                                            <i class="fa-regular fa-calendar mr-1"></i>Tersedia Besok ({{ $jmlBesok }})
                                        </button>
                                        
                                        @foreach($daftarBahasa as $namaB => $jmlB)
                                            <button type="button" data-filter="bahasa" data-nilai="{{ mb_strtolower($namaB) }}"
                                                    class="gfilter px-3 py-1.5 rounded-full border border-white/25 bg-white/10 hover:bg-white/20 text-white transition">
                                                {{ \Illuminate\Support\Str::startsWith(mb_strtolower($namaB), 'bahasa') ? $namaB : 'Bahasa ' . $namaB }} ({{ $jmlB }})
                                            </button>
                                        @endforeach
                                    </div>

                                    <div class="mt-4 grid gap-4 md:grid-cols-5">

                                        <div class="md:col-span-3 min-w-0">
                                            <div id="guide-list" class="space-y-2 overflow-y-auto pr-2" style="max-height: 560px;">
                                                @foreach($guides as $g)
                                                    @php
                                                        $inisial  = collect(explode(' ', $g->nama_guide))->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->implode('');
                                                        $dipilih  = $guideDipilihId === (int) $g->id_guide;
                                                        $berlisensi = filled($g->sertifikat_file);
                                                        $namaBahasa = $g->bahasa->pluck('nama_bahasa');
                                                        $spesialis  = $g->spesialis ?? '';
                                                        $tglList    = $g->tanggal_terdekat;
                                                        $tglPertama = $tglList->first();
                                                        $statusTeks = ! $tglPertama
                                                            ? 'Belum ada jadwal'
                                                            : ($tglPertama === $besok
                                                                ? 'Tersedia besok'
                                                                : 'Tersedia mulai ' . \Carbon\Carbon::parse($tglPertama)->locale('id')->translatedFormat('d M'));
                                                        $cariTeks = mb_strtolower($g->nama_guide . ' ' . $spesialis . ' ' . $namaBahasa->implode(' '));
                                                    @endphp

                                                    <div class="gcard rounded-xl p-2.5 {{ $dipilih ? 'is-sel' : '' }}"
                                                         data-guide-card
                                                         data-id="{{ $g->id_guide }}"
                                                         data-rating="{{ (float) $g->rating }}"
                                                         data-tour="{{ (int) $g->tour_selesai }}"
                                                         data-cepat="{{ $tglPertama ? strtotime($tglPertama) : 9999999999 }}"
                                                         data-besok="{{ $tglPertama === $besok ? 1 : 0 }}"
                                                         data-lisensi="{{ $berlisensi ? 1 : 0 }}"
                                                         data-bahasa="|{{ $namaBahasa->map(fn ($b) => mb_strtolower($b))->implode('|') }}|"
                                                         data-cari="{{ $cariTeks }}"
                                                         data-tanggal='@json($tglList->values())'>

                                                        <input type="radio" name="guide" value="{{ $g->id_guide }}" class="sr-only" @checked($dipilih)>

                                                        <div class="flex gap-2.5">
                                                            <div class="relative shrink-0">
                                                                @if($g->foto_url)
                                                                    <img src="{{ $g->foto_url }}" alt="{{ $g->nama_guide }}" loading="lazy" class="g-foto rounded-full object-cover object-top">
                                                                @else
                                                                    <div class="g-foto rounded-full bg-brand-blue text-white flex items-center justify-center text-lg font-extrabold">{{ $inisial }}</div>
                                                                @endif
                                                                @if($berlisensi)
                                                                    <span class="g-lisensi absolute -bottom-0.5 -right-0.5 rounded-full bg-emerald-500 text-white flex items-center justify-center border-2 border-white" title="Guide berlisensi">
                                                                        <i class="fa-solid fa-check"></i>
                                                                    </span>
                                                                @endif
                                                            </div>

                                                            <div class="min-w-0 flex-1">
                                                                <div class="flex items-start justify-between gap-2">
                                                                    <div class="min-w-0">
                                                                        <p class="g-nama font-extrabold text-slate-900">{{ $g->nama_guide }}</p>
                                                                        <p class="g-meta text-slate-600">
                                                                            <i class="fa-solid fa-star text-amber-400 text-[10px]"></i>
                                                                            <b>{{ number_format($g->rating, 1) }}</b>
                                                                            <span class="text-slate-400">({{ $g->tour_selesai }} tour)</span>
                                                                            @if($namaBahasa->isNotEmpty())
                                                                                &middot; {{ $namaBahasa->take(3)->implode(', ') }}
                                                                            @endif
                                                                        </p>
                                                                    </div>
                                                                    <div class="flex items-center gap-1.5 shrink-0">
                                                                        <span class="g-badge items-center px-1.5 py-0.5 rounded-full bg-orange-100 text-brand-orange text-[9px] font-bold">Terpilih</span>
                                                                        <span class="g-radio" aria-hidden="true"></span>
                                                                    </div>
                                                                </div>

                                                                @if($spesialis)
                                                                    <p class="g-spes text-slate-500">Spesialis: {{ $spesialis }}</p>
                                                                @endif

                                                                <div class="mt-1.5 flex flex-wrap gap-1">
                                                                    @forelse($tglList as $t)
                                                                        <button type="button" data-tgl="{{ $t }}"
                                                                                class="gchip g-chip border border-slate-200 bg-white font-semibold text-slate-600 hover:border-brand-blue hover:text-brand-blue transition">
                                                                            {{ \Carbon\Carbon::parse($t)->locale('id')->translatedFormat('d M') }}
                                                                        </button>
                                                                    @empty
                                                                        <span class="g-spes text-slate-400">Belum ada jadwal tersedia.</span>
                                                                    @endforelse
                                                                </div>

                                                                <div class="mt-1.5 flex items-center justify-between gap-2">
                                                                    <span class="g-status inline-flex items-center gap-1 font-semibold {{ $tglPertama ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                                                        <i class="fa-regular fa-circle-check text-[9px]"></i> {{ $statusTeks }}
                                                                    </span>
                                                                    <a href="{{ route('guides.show', $g) }}" target="_blank" rel="noopener"
                                                                       class="g-link font-semibold text-brand-blue hover:text-brand-orange">
                                                                        Detail Profil <i class="fa-solid fa-arrow-right text-[9px]"></i>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach

                                                <p id="guide-kosong" class="hidden text-center text-sm text-white/70 py-8">Tidak ada guide yang cocok dengan pencarian.</p>
                                            </div>
                                            <p class="text-[11px] text-white/70 text-center mt-2">
                                                <span id="guide-jumlah">{{ $guides->count() }}</span> guide menangani paket ini
                                            </p>
                                        </div>

                                        <div class="md:col-span-2 bg-white rounded-2xl p-5 self-start md:sticky md:top-44 shadow-md">
                                            <h3 class="font-bold text-slate-900">Tanggal Booking &amp; Peserta</h3>

                                            <label for="tanggal" class="block text-xs font-semibold text-slate-500 mt-4">Tanggal Booking</label>
                                            <input id="tanggal" type="date" name="tanggal" min="{{ $besok }}" value="{{ $tanggal }}"
                                                   class="mt-1 block w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:border-brand-blue focus:ring-brand-blue">

                                            <label class="block text-xs font-semibold text-slate-500 mt-4">Jumlah Peserta</label>
                                            <div class="mt-1 inline-flex items-center rounded-xl border border-slate-200 overflow-hidden">
                                                <button type="button" data-step="-1" class="w-10 h-10 text-lg text-slate-500 hover:bg-slate-100" aria-label="Kurangi">&minus;</button>
                                                <input id="peserta" type="number" name="peserta" min="1" max="{{ $maxPeserta }}" value="{{ $peserta }}"
                                                       class="w-14 h-10 text-center text-sm font-bold border-0 focus:ring-0 [appearance:textfield]">
                                                <button type="button" data-step="1" class="w-10 h-10 text-lg text-slate-500 hover:bg-slate-100" aria-label="Tambah">+</button>
                                            </div>
                                            <p class="text-[11px] text-slate-400 mt-1">Maksimal {{ $maxPeserta }} orang.</p>

                                            <button type="submit" class="mt-5 w-full py-3 rounded-xl bg-brand-darkBlue hover:bg-brand-blue text-white font-bold text-sm transition">
                                                <i class="fa-solid fa-magnifying-glass mr-1"></i> Cek Ketersediaan
                                            </button>

                                            @if($hasil)
                                                <div class="mt-3 rounded-xl px-3 py-2.5 text-xs {{ $hasil[0] ? 'bg-green-50 border border-green-200 text-green-700' : 'bg-red-50 border border-red-200 text-red-700' }}">
                                                    <i class="fa-solid {{ $hasil[0] ? 'fa-circle-check' : 'fa-circle-xmark' }} mr-1"></i>
                                                    {{ $hasil[1] }}
                                                </div>
                                            @endif

                                            <p class="text-[11px] text-slate-400 text-center mt-3">Klik tanggal pada kartu guide, atau pilih tanggal sendiri lalu cek ketersediaan.</p>
                                        </div>
                                    </div>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- ================= SIDEBAR ================= --}}
            <aside class="space-y-4 lg:sticky lg:top-44 self-start">

                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                    <span class="text-xs text-slate-500">Harga Total</span>
                    <p class="text-3xl font-extrabold text-slate-900 leading-tight">
                        Rp {{ number_format($paket->harga_paket, 0, ',', '.') }}
                        <span class="text-sm font-normal text-slate-500">/ peserta</span>
                    </p>

                    <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-sm">
                        <span class="font-bold text-slate-900">Total (<span id="total-peserta">{{ $peserta }}</span> Peserta)</span>
                        <span id="total-harga" class="font-extrabold text-slate-900">Rp {{ number_format($paket->harga_paket * $peserta, 0, ',', '.') }}</span>
                    </div>

                    @if($guides->isNotEmpty())
                        @if($bolehBooking)
                            <a id="btn-lanjut" href="#cek" aria-disabled="true"
                               class="mt-4 flex items-center justify-center gap-2 py-3 rounded-xl bg-brand-orange hover:bg-orange-600 text-white font-bold text-sm transition">
                                <span id="btn-lanjut-teks">Pilih Guide &amp; Tanggal</span> <i class="fa-solid fa-arrow-right text-xs"></i>
                            </a>
                            <p id="lanjut-info" class="text-[11px] text-slate-500 text-center mt-2">Pilih guide dan tanggal dulu, lalu lanjut ke pembayaran.</p>
                        @else
                            <span class="mt-4 block px-4 py-3 rounded-xl bg-slate-100 text-slate-500 text-xs font-semibold text-center">
                                Akun {{ $peran }} tidak bisa memesan. Gunakan akun wisatawan untuk booking.
                            </span>
                        @endif
                    @endif
                    <p class="text-xs text-slate-500 text-center mt-3">{{ $guides->count() }} guide berpengalaman siap menangani paket ini</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                    <h3 class="font-bold text-slate-900 text-sm">Ringkasan Perjalanan</h3>
                    <dl class="mt-4 space-y-4 text-sm">
                        <div class="flex gap-3">
                            <i class="fa-regular fa-clock text-brand-orange mt-0.5 w-4 text-center"></i>
                            <div>
                                <dt class="font-bold text-slate-900">Durasi</dt>
                                <dd class="text-slate-600">{{ $paket->durasi }} ({{ $jam($rencana['mulai']) }}&ndash;{{ $jam($rencana['selesai']) }})</dd>
                            </div>
                        </div>
                        @if($lokasiUtama)
                            <div class="flex gap-3">
                                <i class="fa-solid fa-location-dot text-brand-orange mt-0.5 w-4 text-center"></i>
                                <div>
                                    <dt class="font-bold text-slate-900">Lokasi Utama</dt>
                                    <dd class="text-slate-600">{{ $lokasiUtama }}</dd>
                                </div>
                            </div>
                        @endif
                        @if($fasilitas->isNotEmpty())
                            <div class="flex gap-3">
                                <i class="fa-solid fa-clipboard-check text-brand-orange mt-0.5 w-4 text-center"></i>
                                <div>
                                    <dt class="font-bold text-slate-900">Fasilitas Termasuk</dt>
                                    <dd class="text-slate-600">{{ $fasilitas->implode(', ') }}</dd>
                                </div>
                            </div>
                        @endif
                        <div class="flex gap-3">
                            <i class="fa-regular fa-note-sticky text-brand-orange mt-0.5 w-4 text-center"></i>
                            <div>
                                <dt class="font-bold text-slate-900">Catatan</dt>
                                <dd class="text-slate-600">Jam mulai bisa disesuaikan saat booking. Pemesanan paling cepat untuk besok.</dd>
                            </div>
                        </div>
                    </dl>
                </div>
            </aside>
        </div>
    </div>
</section>

@if($guides->isNotEmpty())
<script>
(function () {
    var HARGA     = {{ (int) $paket->harga_paket }};
    var URL_BOOK  = @json(Route::has('booking.create') ? route('booking.create') : null);
    var ID_PAKET  = {{ (int) $paket->id_paket }};
    var SERVER_OK = @json($serverOk);

    var form    = document.getElementById('form-cek');
    var list    = document.getElementById('guide-list');
    var cards   = Array.prototype.slice.call(list.querySelectorAll('[data-guide-card]'));
    var tgl     = document.getElementById('tanggal');
    var jml     = document.getElementById('peserta');
    var btn     = document.getElementById('btn-lanjut');
    var btnTeks = document.getElementById('btn-lanjut-teks');
    var info    = document.getElementById('lanjut-info');
    var aktifBesok  = false;   // chip "Tersedia Besok" menyala?
    var aktifBahasa = [];      // bahasa yang dipilih (boleh lebih dari satu)

    function rupiah(n) { return 'Rp ' + String(n).replace(/\B(?=(\d{3})+(?!\d))/g, '.'); }
    function terpilih() { return cards.filter(function (c) { return c.classList.contains('is-sel'); })[0] || null; }
    function tanggalCard(c) { try { return JSON.parse(c.getAttribute('data-tanggal')) || []; } catch (e) { return []; } }

    function tandaiChip() {
        var sel = terpilih();
        cards.forEach(function (c) {
            c.querySelectorAll('.gchip').forEach(function (b) {
                b.classList.toggle('is-on', c === sel && b.getAttribute('data-tgl') === tgl.value);
            });
        });
    }

    function pilihGuide(card) {
        cards.forEach(function (c) { c.classList.toggle('is-sel', c === card); });
        card.querySelector('input[type=radio]').checked = true;
        tandaiChip();
        sinkron();
    }

    // ----- Tombol Lanjutkan ke Pembayaran -----
    function sinkron() {
        var n = Math.max(1, parseInt(jml.value, 10) || 1);
        document.getElementById('total-peserta').textContent = n;
        document.getElementById('total-harga').textContent = rupiah(HARGA * n);

        if (!btn) return;
        var sel = terpilih();
        var gid = sel ? parseInt(sel.getAttribute('data-id'), 10) : null;
        var siap = false;

        if (sel && tgl.value) {
            siap = tanggalCard(sel).indexOf(tgl.value) !== -1
                || (SERVER_OK && SERVER_OK.guide === gid && SERVER_OK.tanggal === tgl.value);
        }

        if (siap && URL_BOOK) {
            btn.href = URL_BOOK + '?paket=' + ID_PAKET + '&guide=' + gid + '&tanggal=' + encodeURIComponent(tgl.value) + '&peserta=' + n;
            btn.setAttribute('aria-disabled', 'false');
            btn.classList.remove('opacity-60', 'pointer-events-none');
            btnTeks.textContent = 'Lanjutkan ke Pembayaran';
            if (info) info.textContent = 'Guide dan tanggal sudah tersedia. Silakan lanjut.';
        } else {
            btn.href = '#cek';
            btn.setAttribute('aria-disabled', 'true');
            btnTeks.textContent = 'Pilih Guide & Tanggal';
            if (info) info.textContent = (sel && tgl.value)
                ? 'Klik "Cek Ketersediaan" dulu untuk tanggal ini.'
                : 'Pilih guide dan tanggal dulu, lalu lanjut ke pembayaran.';
        }
    }

    // ----- Klik kartu / chip tanggal -----
    cards.forEach(function (card) {
        card.addEventListener('click', function (e) {
            if (e.target.closest('a')) return;               // link profil jalan normal
            var chip = e.target.closest('.gchip');
            pilihGuide(card);
            if (chip) { tgl.value = chip.getAttribute('data-tgl'); tandaiChip(); sinkron(); }
        });
    });

    tgl.addEventListener('input', function () { tandaiChip(); sinkron(); });

    // ----- Stepper peserta -----
    document.querySelectorAll('[data-step]').forEach(function (b) {
        b.addEventListener('click', function () {
            var min = parseInt(jml.min, 10) || 1, max = parseInt(jml.max, 10) || 20;
            var n = (parseInt(jml.value, 10) || min) + parseInt(b.getAttribute('data-step'), 10);
            jml.value = Math.min(max, Math.max(min, n));
            sinkron();
        });
    });
    jml.addEventListener('input', sinkron);

    // ----- Cari, filter, urutkan -----
    var cari = document.getElementById('cari'), urut = document.getElementById('urut');

    function terapkan() {
        var q = cari.value.trim().toLowerCase(), tampil = 0;
        cards.forEach(function (c) {
            var okBesok = !aktifBesok || c.getAttribute('data-besok') === '1';
            var bahasaCard = c.getAttribute('data-bahasa');
            // Guide harus menguasai SEMUA bahasa yang dipilih
            var okBahasa = aktifBahasa.every(function (b) { return bahasaCard.indexOf('|' + b + '|') !== -1; });
            var ok = (!q || c.getAttribute('data-cari').indexOf(q) !== -1) && okBesok && okBahasa;
        });
        document.getElementById('guide-kosong').classList.toggle('hidden', tampil > 0);
        document.getElementById('guide-jumlah').textContent = tampil;
    }

    function urutkan() {
        var k = urut.value;
        cards.sort(function (a, b) {
            var x = parseFloat(a.getAttribute('data-' + k)), y = parseFloat(b.getAttribute('data-' + k));
            return k === 'cepat' ? x - y : y - x;
        });
        var kosong = document.getElementById('guide-kosong');
        cards.forEach(function (c) { list.insertBefore(c, kosong); });
    }

    cari.addEventListener('input', terapkan);
    urut.addEventListener('change', urutkan);
        function segarkanChip() {
        document.querySelectorAll('.gfilter').forEach(function (x) {
            var jenis = x.getAttribute('data-filter');
            var nyala = jenis === 'semua'  ? (!aktifBesok && aktifBahasa.length === 0)
                      : jenis === 'besok'  ? aktifBesok
                      : aktifBahasa.indexOf(x.getAttribute('data-nilai')) !== -1;
            x.classList.toggle('is-on', nyala);
        });
    }

    document.querySelectorAll('.gfilter').forEach(function (b) {
        b.addEventListener('click', function () {
            var jenis = b.getAttribute('data-filter');
            if (jenis === 'semua') {
                aktifBesok = false; aktifBahasa = [];
            } else if (jenis === 'besok') {
                aktifBesok = !aktifBesok;
            } else {
                var nilai = b.getAttribute('data-nilai'), i = aktifBahasa.indexOf(nilai);
                if (i === -1) aktifBahasa.push(nilai); else aktifBahasa.splice(i, 1);
            }
            segarkanChip();
            terapkan();
        });
    });

    // Awal
    urutkan(); tandaiChip(); sinkron();
    // Pilih guide pertama bila belum ada yang terpilih
    if (!terpilih() && cards.length) pilihGuide(cards[0]);
})();
</script>
@endif
<script>
    // Tombol "Lihat Semua Ulasan"
    (function () {
        var btn = document.getElementById('btn-semua-ulasan');
        if (!btn) return;
        var items = document.querySelectorAll('.ulasan-item');
        var teks  = document.getElementById('teks-semua-ulasan');
        var total = {{ (int) $jumlahUlasan }};
        var buka  = false;
        btn.addEventListener('click', function () {
            buka = !buka;
            items.forEach(function (el, i) { if (i >= 2) el.classList.toggle('hidden', !buka); });
            teks.textContent = buka ? 'Tampilkan Lebih Sedikit' : 'Lihat Semua Ulasan (' + total + ')';
        });
    })();
</script>
@endsection