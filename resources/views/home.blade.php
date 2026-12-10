@extends('layouts.site')

@section('title', 'Go Guide - Paket Wisata Bali bersama Guide Lokal')

@section('content')

{{-- HERO --}}
<section class="relative overflow-hidden py-16 lg:py-24" style="background: linear-gradient(135deg, #133961 0%, #1e5288 100%);">
    @php
    $fotoHero = ['images/cta.jpg', 'images/hero.jpg', 'images/tours/uluwatu.jpg', 'images/tours/canggu.jpg', 'images/tours/kuta.jpg'];
@endphp
<div id="hero-slides" class="absolute inset-0" data-interval="5000" aria-hidden="true">
    @foreach($fotoHero as $i => $foto)
        <div class="hero-slide absolute inset-0 bg-cover bg-center"
             style="background-image: url('{{ asset($foto) }}'); opacity: {{ $i === 0 ? '.4' : '0' }}; transition: opacity 1.2s ease-in-out;"></div>
    @endforeach
</div>
    <div class="relative z-10 max-w-3xl mx-auto px-4 text-center">
        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-orange-100 text-brand-orange text-xs font-bold">
            <i class="fa-solid fa-star"></i> Guide Lokal Terpercaya di Bali
        </span>
        <h1 class="mt-5 text-4xl sm:text-5xl font-extrabold text-white leading-tight">
            Jelajahi Bali bersama <span class="text-orange-400">Guide Lokal</span>
        </h1>
        <p class="mt-4 text-slate-100 text-base sm:text-lg">
            Pilih paket wisata, pilih guide dan tanggalnya, lalu booking dan bayar lewat QRIS.
        </p>

        <form method="GET" action="{{ route('home') }}#paket" class="mt-8 max-w-xl mx-auto">
            <div class="bg-white p-2 rounded-2xl shadow-xl flex flex-col sm:flex-row gap-2">
                <div class="flex-1 flex items-center px-3 py-2 bg-slate-50 rounded-xl border border-slate-200/60">
                    <i class="fa-solid fa-location-dot text-brand-orange text-lg mr-3"></i>
                    <input type="text" name="q" id="cari-hero" value="{{ request('q') }}"
                         placeholder="Cari paket atau objek wisata"
                         data-contoh='["Gunung Batur", "Ubud", "Nusa Penida", "Sunrise Trekking", "Air Terjun", "Lovina"]'
                         aria-label="Cari paket atau objek wisata"
                         class="w-full bg-transparent border-none focus:ring-0 text-slate-800 text-sm focus:outline-none placeholder-slate-400 font-medium p-0">
                </div>
                <button type="submit" class="px-6 py-3 bg-brand-blue hover:bg-brand-darkBlue text-white font-bold rounded-xl text-sm">
                    <i class="fa-solid fa-magnifying-glass mr-1"></i> Search
                </button>
            </div>
        </form>
    </div>
</section>

{{-- PAKET WISATA --}}
<section id="paket" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
            <div>
                <span class="text-brand-orange font-bold text-sm uppercase tracking-wider">Paket Wisata</span>
                <h2 class="text-3xl font-extrabold text-slate-900 mt-1">Pilih Paket Perjalananmu</h2>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('home') }}#paket"
                   class="px-4 py-2 rounded-xl text-xs font-bold {{ !request('area') ? 'bg-brand-blue text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Semua</a>
                @foreach($areas as $area)
                    <a href="{{ route('home', ['area' => $area->id_area]) }}#paket"
                       class="px-4 py-2 rounded-xl text-xs font-bold {{ request('area') == $area->id_area ? 'bg-brand-blue text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        {{ $area->nama_area }}
                    </a>
                @endforeach
            </div>
        </div>

        @if(request('q'))
            <p class="mb-6 text-sm text-slate-500">
                Hasil untuk <span class="font-bold text-slate-800">"{{ request('q') }}"</span> ({{ $totalPaket }} paket) &middot;
                <a href="{{ route('home') }}#paket" class="text-brand-blue font-semibold hover:underline">Reset</a>
            </p>
        @endif

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($pakets as $p)
                @include('partials.paket-card', ['p' => $p])
            @empty
                <p class="sm:col-span-2 lg:col-span-3 text-center text-slate-500 py-10">Belum ada paket untuk pilihan ini.</p>
            @endforelse
        </div>

        @if($totalPaket > $pakets->count())
            <div class="mt-10 text-center">
                <a href="{{ route('paket.index', request()->only('q', 'area')) }}"
                   class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-brand-blue hover:bg-brand-darkBlue text-white font-bold text-sm shadow">
                    Lihat semua paket ({{ $totalPaket }}) <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        @endif
    </div>
</section>

{{-- GUIDE --}}
<section id="guide" class="py-16 bg-slate-100/70 border-y border-slate-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <span class="text-brand-orange font-bold text-sm uppercase tracking-wider">Guide Kami</span>
            <h2 class="text-3xl font-extrabold text-slate-900 mt-1">Guide Lokal Berpengalaman</h2>
        </div>

        {{-- flex + justify-center: kartu rata tengah, makin banyak guide makin menyebar ke kiri dan kanan --}}
        <div class="flex flex-wrap justify-center gap-6">
            @forelse($guides as $g)
                @php
                    $inisial = collect(explode(' ', $g->nama_guide))->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->implode('');
                @endphp
                <a href="{{ route('guides.show', $g) }}"
                   class="block w-full sm:w-[calc(50%-12px)] lg:w-[calc(25%-18px)] bg-white p-6 rounded-2xl shadow-sm border border-slate-100 text-center hover:shadow-xl transition-all">
                    @if($g->foto_url)
                        <img src="{{ $g->foto_url }}" alt="{{ $g->nama_guide }}" class="w-20 h-20 rounded-full mx-auto object-cover guide-avatar-ring">
                    @else
                        <div class="w-20 h-20 rounded-full mx-auto bg-brand-blue text-white flex items-center justify-center text-2xl font-extrabold guide-avatar-ring">{{ $inisial }}</div>
                    @endif
                    <h4 class="font-bold text-slate-800 text-lg mt-4">{{ $g->nama_guide }}</h4>
                    <div class="text-xs font-bold text-slate-700 my-2">
                        <i class="fa-solid fa-star text-amber-400"></i> {{ number_format($g->rating, 1) }}
                    </div>
                    <p class="text-xs text-slate-500 line-clamp-3">{{ $g->bio_singkat }}</p>
                    <p class="text-xs text-brand-blue font-semibold mt-3">{{ $g->paket_count }} paket ditangani</p>
                </a>
            @empty
                <p class="text-center text-slate-500">Belum ada guide.</p>
            @endforelse
        </div>

        {{-- Tombol selalu tampil, berapa pun jumlah guide --}}
        <div class="mt-10 text-center">
            <a href="{{ route('guides.index') }}"
               class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-brand-blue hover:bg-brand-darkBlue text-white font-bold text-sm shadow">
                Lihat semua guide <i class="fa-solid fa-arrow-right"></i>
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
            slide[idx].style.opacity = '.4';
        }, jeda);
    }
}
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