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
@endphp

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

                {{-- ===== Pilih guide dan tanggal ===== --}}
                <div id="cek" class="mt-12 scroll-mt-40">
                    <h2 class="text-xl font-extrabold text-slate-900">Pilih Guide dan Tanggal</h2>

                    @if($guides->isEmpty())
                        <p class="mt-4 text-slate-500">Belum ada guide yang menangani paket ini.</p>
                    @else
                        <form method="GET" action="{{ route('paket.show', $paket->id_paket) }}#cek" class="mt-4 grid gap-4 md:grid-cols-2">

                            {{-- Kartu kiri: guide --}}
                            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                                <h3 class="font-bold text-slate-900 text-sm">Pilih Guide Lokal</h3>

                                <div class="mt-3 space-y-3">
                                    @foreach($guides as $g)
                                        @php
                                            $inisial = collect(explode(' ', $g->nama_guide))->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->implode('');
                                            $dipilih = request('guide')
                                                ? (int) request('guide') === $g->id_guide
                                                : $loop->first;
                                        @endphp
                                        <label class="block cursor-pointer">
                                            <input type="radio" name="guide" value="{{ $g->id_guide }}" class="peer sr-only" @checked($dipilih)>
                                            <div class="rounded-xl border-2 border-slate-100 p-3 transition peer-checked:border-brand-orange peer-checked:bg-orange-50/40">
                                                <div class="flex items-center gap-3">
                                                    @if($g->foto_url)
                                                        <img src="{{ $g->foto_url }}" alt="" class="w-12 h-12 rounded-full object-cover shrink-0">
                                                    @else
                                                        <div class="w-12 h-12 rounded-full bg-brand-blue text-white flex items-center justify-center font-extrabold shrink-0">{{ $inisial }}</div>
                                                    @endif
                                                    <div class="min-w-0">
                                                        <p class="font-bold text-slate-900 leading-tight">{{ $g->nama_guide }}</p>
                                                        <p class="text-xs text-slate-500">
                                                            <i class="fa-solid fa-star text-amber-400"></i>
                                                            {{ number_format($g->rating, 1) }}
                                                            <span class="text-slate-400">({{ $g->tour_selesai }} tour)</span>
                                                        </p>
                                                        <span class="inline-block mt-1 px-2 py-0.5 rounded-md bg-slate-100 text-[11px] text-slate-600">Guide lokal terverifikasi</span>
                                                    </div>
                                                </div>

                                                <p class="text-[11px] font-semibold text-slate-500 mt-3">Tanggal tersedia terdekat</p>
                                                <div class="mt-1 flex flex-wrap gap-1.5">
                                                    @forelse($g->tanggal_terdekat as $t)
                                                        @php $aktif = (int) request('guide') === $g->id_guide && $tanggal === $t; @endphp
                                                        <a href="{{ route('paket.show', ['paket' => $paket->id_paket, 'guide' => $g->id_guide, 'tanggal' => $t, 'peserta' => $peserta]) }}#cek"
                                                           class="px-2 py-1 rounded-md text-[11px] font-semibold border
                                                                  {{ $aktif ? 'bg-emerald-50 border-emerald-300 text-emerald-700' : 'bg-white border-slate-200 text-slate-600 hover:border-brand-blue hover:text-brand-blue' }}">
                                                            @if($aktif)<i class="fa-solid fa-check text-[10px]"></i>@endif
                                                            {{ \Carbon\Carbon::parse($t)->format('d M') }}
                                                        </a>
                                                    @empty
                                                        <span class="text-xs text-slate-400">Belum ada jadwal.</span>
                                                    @endforelse
                                                </div>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Kartu kanan: tanggal, peserta, cek --}}
                            <div class="bg-white rounded-2xl border border-slate-200 p-5 self-start">
                                <h3 class="font-bold text-slate-900 text-sm">Pilih Tanggal &amp; Cek Ketersediaan</h3>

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
                            </div>
                        </form>

                        {{-- Hasil pengecekan --}}
                        @if($hasil)
                            <div class="mt-5 rounded-2xl px-4 py-3 text-sm {{ $hasil[0] ? 'bg-green-50 border border-green-200 text-green-700' : 'bg-red-50 border border-red-200 text-red-700' }}">
                                <i class="fa-solid {{ $hasil[0] ? 'fa-circle-check' : 'fa-circle-xmark' }} mr-1"></i>
                                {{ $hasil[1] }}
                            </div>

                            @if($hasil[0] && $guidePilihan)
                                <div class="mt-4 bg-white rounded-2xl border border-slate-200 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div class="text-sm text-slate-600">
                                        <p class="font-bold text-slate-900">{{ $paket->nama_paket }}</p>
                                        <p>Guide: {{ $guidePilihan->nama_guide }}</p>
                                        <p>Tanggal: {{ \Carbon\Carbon::parse($tanggal)->format('d M Y') }} &middot; {{ $peserta }} peserta</p>
                                    </div>
                                    @php $peran = auth()->user()?->role; @endphp
                                    @if(in_array($peran, ['admin', 'guide'], true))
                                        <span class="px-4 py-3 rounded-xl bg-slate-100 text-slate-500 text-xs font-semibold text-center sm:max-w-xs">
                                            Akun {{ $peran }} tidak bisa memesan. Gunakan akun wisatawan untuk booking.
                                        </span>
                                    @elseif(Route::has('booking.create'))
                                        <a href="{{ route('booking.create', ['paket' => $paket->id_paket, 'guide' => $guidePilihan->id_guide, 'tanggal' => $tanggal, 'peserta' => $peserta]) }}"
                                           class="px-6 py-3 rounded-xl bg-brand-orange hover:bg-orange-600 text-white font-bold text-sm text-center">
                                            Booking
                                        </a>
                                    @else
                                        <span class="px-6 py-3 rounded-xl bg-slate-200 text-slate-500 font-bold text-sm text-center">Booking (tahap 2)</span>
                                    @endif
                                </div>
                            @endif
                        @endif
                    @endif
                </div>
            </div>

            {{-- ================= SIDEBAR ================= --}}
            <aside class="space-y-4 lg:sticky lg:top-44 self-start">

                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                    <span class="text-xs text-slate-500">Harga Mulai</span>
                    <p class="text-3xl font-extrabold text-slate-900 leading-tight">
                        Rp {{ number_format($paket->harga_paket, 0, ',', '.') }}
                        <span class="text-sm font-normal text-slate-500">/ peserta</span>
                    </p>
                    <p class="text-xs text-slate-500 mt-1">{{ $guides->count() }} guide berpengalaman menangani paket ini</p>
                    <a href="#cek" class="block text-center mt-4 py-3 rounded-xl bg-brand-orange hover:bg-orange-600 text-white font-bold text-sm transition">
                        Pilih Guide &amp; Tanggal
                    </a>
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

<script>
    // Tombol + dan - jumlah peserta
    (function () {
        var input = document.getElementById('peserta');
        if (!input) return;
        document.querySelectorAll('[data-step]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var min = parseInt(input.min, 10) || 1;
                var max = parseInt(input.max, 10) || 20;
                var n = (parseInt(input.value, 10) || min) + parseInt(btn.getAttribute('data-step'), 10);
                input.value = Math.min(max, Math.max(min, n));
            });
        });
    })();
</script>
@endsection