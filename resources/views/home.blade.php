@extends('layouts.site')

@section('navbar_overlay', '1')
@section('title', 'Go Guide - Paket Wisata Bali bersama Guide Lokal')

@section('content')

{{-- HERO --}}
<style>
    /* ===== Hero visual: foto tengah geser kanan-kiri, kartu guide & paket ganti otomatis ===== */
    .hv { position: relative; max-width: 440px; margin: 36px auto 0; padding: 0 0 36px; }
    .hv-frame { padding: 8px; border-radius: 28px; background: rgba(255,255,255,.22); border: 1px solid rgba(255,255,255,.45);
                box-shadow: 0 24px 60px rgba(0,0,0,.35); backdrop-filter: blur(6px); }
    .hv-viewport { position: relative; overflow: hidden; border-radius: 22px; aspect-ratio: 4 / 3.7; background: #0f2a47; }
    .hv-photo { position: absolute; inset: 0; display: block; will-change: transform; }
    .hv-photo.hv-anim { transition: transform .8s cubic-bezier(.65, 0, .35, 1); }
    .hv-photo img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .hv-photo::after { content: ""; position: absolute; inset: 0; background: linear-gradient(180deg, transparent 55%, rgba(0,0,0,.35) 100%); }

    .hv-dots { position: absolute; left: 0; right: 0; bottom: 14px; display: flex; justify-content: center; gap: 6px; z-index: 2; }
    .hv-dot { width: 8px; height: 8px; padding: 0; border: 0; border-radius: 999px; background: rgba(255,255,255,.55); cursor: pointer; transition: width .3s, background .3s; }
    .hv-dot.is-active { width: 22px; background: #f26522; }

    /* Kartu mengambang: semua item ditumpuk di 1 sel grid, yang aktif saja yang terlihat */
    .hv-card { position: absolute; z-index: 3; display: grid; border-radius: 18px; background: rgba(255,255,255,.92);
               box-shadow: 0 14px 34px rgba(0,0,0,.28); backdrop-filter: blur(8px); }
    .hv-card > .hv-item { grid-area: 1 / 1; opacity: 0; transform: translateY(8px); pointer-events: none;
                          transition: opacity .5s ease, transform .5s ease; text-decoration: none; color: inherit; }
    .hv-card > .hv-item.is-active { opacity: 1; transform: none; pointer-events: auto; }

    .hv-guide { left: -8px; top: 12%; width: 150px; padding: 8px; align-items: start; }
    .hv-guide > .hv-item { position: relative; display: block; min-width: 0; }
    .hv-guide img, .hv-guide .hv-noimg { width: 100%; aspect-ratio: 1 / 1; object-fit: cover; object-position: top; border-radius: 12px; display: block; }
    .hv-noimg { background: linear-gradient(135deg, #133961, #1e5288); color: #fff; display: flex !important; align-items: center; justify-content: center; font-size: 28px; font-weight: 800; }
    .hv-lisensi { position: absolute; top: 14px; left: 14px; display: inline-flex; align-items: center; gap: 4px; line-height: 1.2; padding: 2px 8px; border-radius: 999px; background: rgba(236,253,245,.95); color: #047857; font-size: 10px; font-weight: 700; }

    .hv-paket { right: -8px; bottom: 0; width: 170px; padding: 8px; align-items: start; }
    .hv-paket > .hv-item { display: block; min-width: 0; }
    .hv-paket img { width: 100%; aspect-ratio: 16 / 10; object-fit: cover; border-radius: 12px; display: block; }

    @media (min-width: 640px) {
        .hv-guide { left: -28px; width: 170px; }
        .hv-paket { right: -28px; width: 200px; }
    }
    @media (min-width: 1024px) {
        .hv-guide { left: -56px; }
        .hv-paket { right: -40px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .hv-photo.hv-anim, .hv-card > .hv-item { transition: none; }
    }

    /* Hero baru: backdrop oranye miring di belakang frame foto */
    .hv::before { content: ""; position: absolute; right: -14px; top: -14px; width: 72%; height: 62%;
                  border-radius: 30px; background: #f26522; opacity: .95; transform: rotate(4deg); z-index: 0; }
    .hv-frame { position: relative; z-index: 1; }
    .gg-underline { position: absolute; left: 0; bottom: -10px; width: 100%; height: 12px; }
</style>

@php
    $fotoHero = ['images/tours/nusa-penida.jpg', 'images/hero.jpg', 'images/tours/uluwatu.jpg', 'images/tours/canggu.jpg', 'images/tours/kuta.jpg'];
    $adaSlide = isset($heroSlides) && $heroSlides->count() > 0;
@endphp
<section class="relative overflow-hidden pt-28 pb-20" style="background: #133961;">
    <div id="hero-slides" class="absolute inset-0" data-interval="5000" aria-hidden="true">
        @foreach($fotoHero as $i => $foto)
            <div class="hero-slide absolute inset-0 bg-cover bg-center"
                 style="background-image: url('{{ asset($foto) }}'); opacity: {{ $i === 0 ? '1' : '0' }}; transition: opacity 1.2s ease-in-out;"></div>
        @endforeach
    </div>
    <div class="absolute inset-0" aria-hidden="true"
         style="background: linear-gradient(90deg, rgba(10,32,58,.62) 0%, rgba(10,32,58,.3) 38%, rgba(10,32,58,0) 65%), linear-gradient(180deg, rgba(10,32,58,.25) 0%, transparent 22%);"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-2 gap-12 lg:gap-8 items-center">

        {{-- Kiri: teks + angka kepercayaan --}}
        <div class="text-center lg:text-left">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 border border-white/25 backdrop-blur text-white text-xs font-bold">
                <i class="fa-solid fa-wand-magic-sparkles text-orange-300"></i> Guide Lokal Terverifikasi di Bali
            </span>

            <h1 class="mt-5 text-4xl sm:text-5xl font-extrabold text-white leading-[1.15]">
                <span class="block">Jelajahi Bali</span>
                <span class="block lg:whitespace-nowrap">Bersama
                    <span class="relative inline-block text-[#ff6a1f]">Guide Lokal
                        <svg class="gg-underline" viewBox="0 0 200 12" preserveAspectRatio="none" fill="none" aria-hidden="true">
                            <path d="M2 8 C 50 2, 120 2, 198 7" stroke="#f26522" stroke-width="3" stroke-linecap="round"/>
                        </svg>
                    </span>
                </span>
            </h1>

            <p class="mt-5 text-slate-100 text-base sm:text-lg max-w-xl mx-auto lg:mx-0 leading-relaxed">
                Temukan sudut rahasia Bali yang jarang dikunjungi turis. Pilih paket, pilih guide berlisensi, dan booking lewat QRIS.
            </p>

            {{-- Angka asli dari database --}}
            @if($jumlahGuide > 0)
                <div class="mt-8 flex items-center gap-4 justify-center lg:justify-start">
                    <div class="flex -space-x-3">
                        @foreach($guideAvatar as $ga)
                            @if($ga->foto_url)
                                <img src="{{ $ga->foto_url }}" alt="{{ $ga->nama_guide }}" class="w-10 h-10 rounded-full object-cover object-top ring-2 ring-white">
                            @else
                                <span class="w-10 h-10 rounded-full ring-2 ring-white bg-brand-blue text-white text-xs font-extrabold flex items-center justify-center">
                                    {{ mb_strtoupper(mb_substr($ga->nama_guide, 0, 1)) }}
                                </span>
                            @endif
                        @endforeach
                    </div>
                    <div class="text-left">
                        @if($ratingRata > 0)
                            <p class="text-sm text-amber-400 leading-none">
                                @for($i = 1; $i <= 5; $i++)<i class="fa-solid fa-star"></i>@endfor
                                <span class="ml-1 text-white font-bold text-xs">{{ number_format($ratingRata, 1) }}</span>
                            </p>
                        @endif
                        <p class="mt-1 text-xs text-slate-200">
                            {{ $jumlahGuide }} guide terverifikasi
                            @if($jumlahTour > 0) &bull; {{ $jumlahTour }} tour selesai @endif
                        </p>
                    </div>
                </div>
            @endif

            <div class="mt-5 flex flex-wrap gap-2 justify-center lg:justify-start">
                @foreach([['fa-circle-check', 'Guide Terverifikasi'], ['fa-qrcode', 'Bayar via QRIS'], ['fa-calendar-check', 'Jadwal Dicek Otomatis']] as [$ik, $tx])
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/15 border border-white/25 backdrop-blur text-white text-[11px] font-semibold">
                        <i class="fa-solid {{ $ik }} text-emerald-300"></i> {{ $tx }}
                    </span>
                @endforeach
            </div>
        </div>

        {{-- Kanan: foto geser + kartu guide + kartu paket (satu slide = satu paket + guide-nya) --}}
        <div class="px-6 sm:px-10 lg:px-0">
            @if($adaSlide)
                <div id="hv" class="hv" data-interval="4000" role="region" aria-roledescription="carousel" aria-label="Paket dan guide pilihan">
                    <div class="hv-frame">
                        <div class="hv-viewport">
                            @foreach($heroSlides as $i => $s)
                                <a href="{{ $s['url'] }}" class="hv-photo" aria-label="{{ $s['paket'] }}"
                                   style="transform: translateX({{ $i === 0 ? 0 : 100 }}%);" @if($i > 0) aria-hidden="true" tabindex="-1" @endif>
                                    <img src="{{ $s['foto'] }}" alt="{{ $s['paket'] }}" @if($i > 0) loading="lazy" @endif>
                                </a>
                            @endforeach
                            @if($heroSlides->count() > 1)
                                <div class="hv-dots">
                                    @foreach($heroSlides as $i => $s)
                                        <button type="button" class="hv-dot {{ $i === 0 ? 'is-active' : '' }}" aria-label="Slide {{ $i + 1 }}: {{ $s['paket'] }}"></button>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Kartu guide (kiri) --}}
                    <div class="hv-card hv-guide">
                        @foreach($heroSlides as $i => $s)
                            @php $ini = collect(explode(' ', $s['guide']))->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->implode(''); @endphp
                            <a href="{{ $s['guide_url'] }}" class="hv-item {{ $i === 0 ? 'is-active' : '' }}" style="position: relative;">
                                @if($s['guide_foto'])
                                    <img src="{{ $s['guide_foto'] }}" alt="{{ $s['guide'] }}">
                                @else
                                    <span class="hv-noimg">{{ $ini }}</span>
                                @endif
                                @if($s['guide_lisensi'])<span class="hv-lisensi"><i class="fa-solid fa-shield-halved"></i> Berlisensi</span>@endif

                                <p class="mt-2 text-sm font-extrabold text-slate-900 leading-tight truncate capitalize">{{ $s['guide'] }}</p>
                                <p class="text-xs text-slate-500 truncate">{{ $s['guide_label'] }}</p>

                                {{-- Rating guide --}}
                                <div class="mt-1.5 flex items-center gap-1 text-xs leading-none">
                                    <i class="fa-solid fa-star text-amber-400 text-[11px]"></i>
                                    @if($s['guide_rating'] > 0)
                                        <span class="font-extrabold text-slate-800">{{ number_format($s['guide_rating'], 1) }}</span>
                                        @if($s['guide_ulasan'] > 0)
                                            <span class="text-slate-500">({{ $s['guide_ulasan'] }})</span>
                                        @endif
                                    @else
                                        <span class="font-semibold text-slate-500">Baru</span>
                                    @endif
                                </div>

                                {{-- Ketersediaan --}}
                                @if($s['guide_tersedia'])
                                    <div class="mt-2 pt-2 border-t border-slate-200/70 flex items-center gap-1.5 text-[10px] font-bold text-emerald-700 leading-none">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                                        <span class="truncate">Tersedia {{ $s['guide_tersedia'] }}</span>
                                    </div>
                                @endif
                            </a>
                        @endforeach
                    </div>

                    {{-- Kartu paket (kanan bawah) --}}
                    <div class="hv-card hv-paket">
                        @foreach($heroSlides as $i => $s)
                            <a href="{{ $s['url'] }}" class="hv-item {{ $i === 0 ? 'is-active' : '' }}">
                                <img src="{{ $s['foto'] }}" alt="" @if($i > 0) loading="lazy" @endif>
                                <p class="mt-2 text-[11px] text-slate-500 font-medium">Paket pilihan{{ $s['durasi'] ? ' · ' . $s['durasi'] : '' }}</p>
                                <p class="text-sm font-extrabold text-slate-900 leading-tight line-clamp-2">{{ $s['paket'] }}</p>
                                <p class="mt-0.5 text-base font-extrabold text-brand-orange">Rp {{ number_format($s['harga'], 0, ',', '.') }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @else
                {{-- Cadangan kalau belum ada paket yang punya guide + foto --}}
                <div class="hv">
                    <div class="hv-frame"><div class="hv-viewport"><img src="{{ asset('images/hero.jpg') }}" alt="Wisata Bali" class="w-full h-full object-cover"></div></div>
                </div>
            @endif
        </div>
    </div>
</section>

{{-- SEARCH CARD: panel kaca selebar kontainer, menempel di tepi bawah hero --}}
<div class="relative z-20" style="margin-top: -84px;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <form method="GET" action="{{ route('home') }}#paket">
            <div class="inline-flex items-center gap-2 px-5 py-2.5 rounded-t-2xl bg-white text-brand-orange font-bold text-sm shadow-sm">
                <i class="fa-solid fa-suitcase-rolling"></i> Paket Wisata
            </div>

            <div class="rounded-2xl rounded-tl-none p-3 flex flex-col md:flex-row md:items-stretch gap-3 shadow-xl"
                 style="background: rgba(255,255,255,.6); -webkit-backdrop-filter: blur(14px); backdrop-filter: blur(14px); border: 1px solid rgba(255,255,255,.75);">

                {{-- Destinasi --}}
                <label class="flex-1 flex items-center gap-3 px-4 py-3 bg-white rounded-xl border border-slate-200/70 shadow-sm cursor-pointer">
                    <i class="fa-solid fa-location-dot text-brand-orange text-lg"></i>
                    <span class="block w-full">
                        <span class="block text-[11px] text-slate-500 font-medium">Destinasi / Aktivitas</span>
                        <input type="text" name="q" id="cari-hero" value="{{ request('q') }}"
                               placeholder="Cari paket atau objek wisata"
                               data-contoh='["Gunung Batur", "Ubud", "Nusa Penida", "Sunrise Trekking", "Air Terjun", "Lovina"]'
                               aria-label="Cari paket atau objek wisata"
                               class="w-full bg-transparent border-0 p-0 focus:ring-0 focus:outline-none text-sm font-semibold text-slate-800 placeholder-slate-400">
                    </span>
                </label>

                {{-- Area --}}
                <label class="flex-1 flex items-center gap-3 px-4 py-3 bg-white rounded-xl border border-slate-200/70 shadow-sm cursor-pointer">
                    <i class="fa-solid fa-map-location-dot text-brand-orange text-lg"></i>
                    <span class="block w-full">
                        <span class="block text-[11px] text-slate-500 font-medium">Area</span>
                        <select name="area" aria-label="Pilih area"
                                class="w-full bg-transparent border-0 p-0 focus:ring-0 focus:outline-none text-sm font-semibold text-slate-800">
                            <option value="">Semua area</option>
                            @foreach($areas as $a)
                                <option value="{{ $a->id_area }}" @selected((string) request('area') === (string) $a->id_area)>{{ $a->nama_area }}</option>
                            @endforeach
                        </select>
                    </span>
                </label>

                <button type="submit"
                        class="md:w-56 px-8 py-4 rounded-xl bg-brand-orange hover:bg-orange-600 text-white font-bold text-base shadow-lg shadow-orange-500/40 transition shrink-0">
                    Cari Sekarang <i class="fa-solid fa-magnifying-glass ml-1.5"></i>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- PAKET WISATA --}}
<section id="paket" class="pt-20 pb-16" style="background: #fdf9f3;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
            <div>
                <span class="inline-flex items-center gap-2 text-brand-orange font-bold text-xs uppercase tracking-wider">
                    <span class="w-1.5 h-1.5 rounded-full bg-brand-orange"></span> Paket Wisata Terpopuler
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-2">Pilih Petualangan Autentikmu</h2>
                <p class="text-slate-500 mt-2 max-w-xl">Jelajahi Bali bersama komunitas pemandu lokal berlisensi. Pilih paket, pilih pemandumu, dan pesan instan lewat QRIS.</p>
            </div>

            @if($totalPaket > 0)
                <a href="{{ route('paket.index', request()->only('q', 'area')) }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-sm font-bold text-slate-800 shadow-sm self-start md:self-auto">
                    Lihat Semua Paket ({{ $totalPaket }}) <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
            @endif
        </div>

        @if(request('q'))
            <p class="mb-6 text-sm text-slate-500">
                Hasil untuk <span class="font-bold text-slate-800">"{{ request('q') }}"</span> ({{ $totalPaket }} paket) &middot;
                <a href="{{ route('home') }}#paket" class="text-brand-blue font-semibold hover:underline">Reset</a>
            </p>
        @endif

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
            @forelse($pakets as $p)
                @include('partials.paket-card', ['p' => $p, 'idx' => $loop->index])
            @empty
                <p class="sm:col-span-2 lg:col-span-3 text-center text-slate-500 py-10">Belum ada paket untuk pilihan ini.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- GUIDE --}}
<style>
    .guide-grid { display: flex; flex-wrap: wrap; justify-content: center; gap: 24px; }
    .guide-grid > .guide-item { width: 100%; max-width: 420px; }
    @media (min-width: 640px)  { .guide-grid > .guide-item { width: calc((100% - 24px) / 2); max-width: none; } }
    @media (min-width: 1024px) { .guide-grid > .guide-item { width: calc((100% - 48px) / 3); } }
</style>

<section id="guide" class="relative overflow-hidden py-16"
         style="background: linear-gradient(135deg, #133961 0%, #1e5288 100%);">
    <div class="absolute -top-24 -right-16 w-72 h-72 rounded-full bg-white/5" aria-hidden="true"></div>
    <div class="absolute -bottom-28 -left-12 w-80 h-80 rounded-full bg-white/5" aria-hidden="true"></div>

    <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="inline-flex items-center gap-2 text-brand-orange font-bold text-xs sm:text-sm uppercase tracking-wide">
                <i class="fa-regular fa-compass"></i> Guide Kami
            </span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-white mt-2">Guide Lokal Berpengalaman</h2>
            <p class="text-sm sm:text-base mt-3" style="color: rgba(255,255,255,.8);">Temui pemandu lokal berlisensi dan ramah yang siap menemani petualanganmu di Bali.</p>
        </div>

        <div class="guide-grid">
            @forelse($guides as $g)
                <div class="guide-item">
                    @include('partials.guide-card', ['g' => $g, 'idx' => $loop->index])
                </div>
            @empty
                <p class="text-center" style="color: rgba(255,255,255,.8);">Belum ada guide.</p>
            @endforelse
        </div>

        {{-- Tombol selalu tampil, berapa pun jumlah guide --}}
        <div class="mt-10 text-center">
            <a href="{{ route('guides.index') }}"
               class="inline-flex items-center gap-2 px-6 py-3 rounded-xl text-white font-bold text-sm shadow-lg transition hover:opacity-90"
               style="background: #f26522;">
                Lihat semua guide <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>
    </div>
</section>

{{-- CARA MEMESAN --}}
<section class="py-16 bg-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <span class="text-brand-orange font-bold text-sm uppercase tracking-wider">Cara Memesan</span>
            <h2 class="text-3xl font-extrabold text-slate-900 mt-1">Empat Langkah Mudah</h2>
        </div>
        <div class="grid md:grid-cols-4 gap-6">
            @foreach([
                ['fa-map-location-dot', 'Pilih paket', 'Lihat info paket dan objek wisata yang dikunjungi.'],
                ['fa-user-group', 'Pilih guide dan tanggal', 'Sistem mengecek jadwal guide pada tanggal pilihanmu.'],
                ['fa-credit-card', 'Booking dan bayar', 'Scan QRIS, masukkan nominal, lalu tunggu verifikasi admin.'],
                ['fa-envelope-circle-check', 'Terima bukti bayar', 'Bukti bayar dan data guide dikirim ke emailmu.'],
            ] as $i => [$ikon, $judul, $isi])
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100">
                    <div class="w-12 h-12 rounded-xl bg-blue-100 text-brand-blue flex items-center justify-center text-xl mb-4">
                        <i class="fa-solid {{ $ikon }}"></i>
                    </div>
                    <p class="text-xs font-bold text-brand-orange">LANGKAH {{ $i + 1 }}</p>
                    <h3 class="text-lg font-bold text-slate-900">{{ $judul }}</h3>
                    <p class="text-slate-600 text-sm mt-2">{{ $isi }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- DAFTAR SEBAGAI GUIDE --}}
@php $linkDaftar = Route::has('guide.daftar') ? route('guide.daftar') : null; @endphp
<section id="daftar-guide" class="px-3 sm:px-4 pt-8 pb-10 bg-slate-50">
    <div class="relative overflow-hidden rounded-3xl py-12 sm:py-14 shadow-lg"
         style="background: linear-gradient(135deg, #133961 0%, #1e5288 100%);">
        {{-- dekorasi halus di latar --}}
        <div class="absolute -top-24 -right-16 w-72 h-72 rounded-full bg-white/5" aria-hidden="true"></div>
        <div class="absolute -bottom-28 -left-10 w-80 h-80 rounded-full bg-white/5" aria-hidden="true"></div>

        <div class="relative max-w-5xl mx-auto px-4 sm:px-6 grid lg:grid-cols-2 gap-8 lg:gap-10 items-center">
            {{-- Kiri: teks + tombol --}}
            <div>
                <span class="inline-flex items-center gap-2 text-brand-orange font-bold text-xs sm:text-sm uppercase tracking-wide">
                    <i class="fa-solid fa-bolt"></i> Program Guide Lokal
                </span>
                <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold text-white leading-tight">Ingin Jadi Guide di Go Guide?</h2>
                <p class="mt-3 text-blue-100 text-sm sm:text-base leading-relaxed max-w-lg">
                    Daftarkan dirimu sekarang! Admin akan meninjau datamu, dan akun aktif akan dikirim langsung ke email setelah disetujui.
                </p>
                @if($linkDaftar)
                    <a href="{{ $linkDaftar }}"
                       class="inline-flex items-center gap-2 mt-6 px-6 py-3 rounded-xl bg-brand-orange hover:bg-orange-600 text-white font-bold text-sm shadow-lg shadow-orange-900/30 transition">
                        Daftar sebagai Guide <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                @else
                    <span class="inline-block mt-6 px-6 py-3 rounded-xl bg-white/10 border border-white/30 text-white font-bold text-sm">Pendaftaran segera dibuka</span>
                @endif
            </div>

            {{-- Kanan: 3 kartu keunggulan --}}
            <div class="space-y-3">
                @foreach([
                    ['fa-regular fa-calendar', 'Jadwal Fleksibel', 'Atur waktu & trip sendiri'],
                    ['fa-solid fa-money-bill-wave', 'Penghasilan Langsung', 'Tanpa potongan tersembunyi'],
                    ['fa-solid fa-user-group', 'Dukungan Komunitas', 'Terhubung dengan ribuan wisatawan'],
                ] as [$ikon, $judul, $isi])
                    <div class="flex items-center gap-4 px-4 py-3.5 rounded-xl bg-white/10 border border-white/15 backdrop-blur-sm">
                        <div class="w-10 h-10 shrink-0 rounded-lg bg-white/15 text-white flex items-center justify-center">
                            <i class="{{ $ikon }}"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-white">{{ $judul }}</p>
                            <p class="text-xs text-blue-100">{{ $isi }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- KONTAK ADMIN --}}
<section id="kontak" class="px-4 pb-16 bg-slate-50">
    <div class="max-w-5xl mx-auto bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-7
                flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <div class="max-w-md">
            <span class="text-brand-orange font-bold text-xs sm:text-sm uppercase tracking-wide">Kontak &amp; Layanan</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Butuh Bantuan?</h2>
            <p class="text-slate-600 text-sm mt-2 leading-relaxed">
                Hubungi tim admin kami untuk pertanyaan seputar paket wisata, booking, pembayaran, atau kemitraan guide.
            </p>
        </div>
        <div class="flex flex-col md:items-end gap-3">
            <a href="mailto:support@goguide.com"
               class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-brand-darkBlue hover:bg-brand-blue text-white font-bold text-sm transition">
                <i class="fa-regular fa-envelope"></i> support@goguide.com
            </a>
            <p class="inline-flex items-center gap-2 text-xs text-slate-500 md:justify-end">
                <span>Respon cepat</span>
                <span class="w-1 h-1 rounded-full bg-slate-400" aria-hidden="true"></span>
                <span>Jam kerja 08.00 - 17.00 WITA</span>
            </p>
            {{-- Tambahkan nomor WhatsApp admin di sini bila sudah ada --}}
        </div>
    </div>
</section>

<script>
(function () {
    // ---- Slideshow hero ----
    var wadah = document.getElementById('hero-slides');
    var kurangiGerakHero = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (wadah && !kurangiGerakHero) {
        var slide = wadah.querySelectorAll('.hero-slide');
        if (slide.length > 1) {
            var idx = 0, jeda = parseInt(wadah.dataset.interval, 10) || 5000;
            setInterval(function () {
                slide[idx].style.opacity = '0';
                idx = (idx + 1) % slide.length;
                slide[idx].style.opacity = '1';
            }, jeda);
        }
    }

    // ---- Hero: foto geser kanan-kiri + kartu guide & paket ganti bareng ----
    var hv = document.getElementById('hv');
    if (hv) {
        var fotos = [].slice.call(hv.querySelectorAll('.hv-photo'));
        // urutan di DOM: semua kartu guide (0..n-1), lalu semua kartu paket (n..2n-1)
        var kartu = [].slice.call(hv.querySelectorAll('.hv-guide .hv-item, .hv-paket .hv-item'));
        var titik = [].slice.call(hv.querySelectorAll('.hv-dot'));
        var n = fotos.length, cur = 0, timerHv = null;
        var jedaHv = parseInt(hv.dataset.interval, 10) || 4000;
        var tanpaGerak = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function pindah(next) {
            if (next === cur) return;
            var a = fotos[cur], b = fotos[next];
            // siapkan slide berikutnya di sisi kanan tanpa animasi, lalu geser keduanya ke kiri
            b.classList.remove('hv-anim');
            b.style.transform = 'translateX(100%)';
            void b.offsetWidth;
            a.classList.add('hv-anim'); b.classList.add('hv-anim');
            a.style.transform = 'translateX(-100%)';
            b.style.transform = 'translateX(0)';
            a.setAttribute('aria-hidden', 'true'); a.setAttribute('tabindex', '-1');
            b.removeAttribute('aria-hidden'); b.removeAttribute('tabindex');
            // kartu guide + paket ganti ke pasangan yang sama (k % n = indeks slide)
            kartu.forEach(function (el, k) { el.classList.toggle('is-active', k % n === next); });
            titik.forEach(function (d, k) { d.classList.toggle('is-active', k === next); });
            cur = next;
        }
        function mulaiHv() { if (n > 1 && !tanpaGerak && !timerHv) timerHv = setInterval(function () { pindah((cur + 1) % n); }, jedaHv); }
        function stopHv() { clearInterval(timerHv); timerHv = null; }

        titik.forEach(function (d, k) { d.addEventListener('click', function () { stopHv(); pindah(k); mulaiHv(); }); });
        hv.addEventListener('mouseenter', stopHv);
        hv.addEventListener('mouseleave', mulaiHv);
        hv.addEventListener('focusin', stopHv);
        hv.addEventListener('focusout', mulaiHv);
        document.addEventListener('visibilitychange', function () { document.hidden ? stopHv() : mulaiHv(); });
        mulaiHv();
    }

    // ---- Placeholder pencarian yang mengetik otomatis ----
    var input = document.getElementById('cari-hero');
    if (!input) return;

    var kata;
    try { kata = JSON.parse(input.dataset.contoh || '[]'); } catch (e) { kata = []; }
    var kurangiGerak = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!kata.length || kurangiGerak) return;

    var awal = input.getAttribute('placeholder');
    var k = 0, h = 0, hapus = false, timer;

    function tulis(teks) { input.setAttribute('placeholder', teks); }

    function langkah() {
        var sekarang = kata[k];
        if (!hapus) {
            h++;
            tulis('Cari ' + sekarang.slice(0, h));
            if (h === sekarang.length) { hapus = true; timer = setTimeout(langkah, 1500); return; }
            timer = setTimeout(langkah, 90);
        } else {
            h--;
            tulis('Cari ' + sekarang.slice(0, h));
            if (h === 0) { hapus = false; k = (k + 1) % kata.length; timer = setTimeout(langkah, 400); return; }
            timer = setTimeout(langkah, 45);
        }
    }

    // Berhenti saat user klik kolom, lanjut lagi kalau kolom kosong saat ditinggal
    input.addEventListener('focus', function () { clearTimeout(timer); tulis(awal); });
    input.addEventListener('blur', function () {
        if (!input.value) { h = 0; hapus = false; timer = setTimeout(langkah, 400); }
    });

    langkah();
})();
</script>

@endsection