@extends('layouts.site')

@section('title', $guide->nama_guide . ' - Guide di GoGuide')

@section('content')
@php
    $inisial = collect(explode(' ', $guide->nama_guide))->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->implode('');
@endphp

<div class="max-w-5xl mx-auto px-4 py-10">

    <a href="{{ route('guides.index') }}" class="text-sm text-brand-blue hover:underline">&larr; Semua guide</a>

    {{-- HEADER PROFIL --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 md:p-8 mt-4">
        <div class="flex flex-col sm:flex-row gap-6 sm:items-center">
            @if($guide->foto_url)
                <img src="{{ $guide->foto_url }}" alt="{{ $guide->nama_guide }}" class="w-32 h-32 rounded-full object-cover guide-avatar-ring shrink-0">
            @else
                <div class="w-32 h-32 rounded-full guide-avatar-ring shrink-0 bg-brand-blue text-white flex items-center justify-center text-4xl font-extrabold">{{ $inisial }}</div>
            @endif

            <div class="min-w-0">
                <h1 class="text-3xl font-bold">{{ $guide->nama_guide }}</h1>
                <p class="mt-2 text-sm font-bold text-slate-700">
                    <i class="fa-solid fa-star text-amber-400"></i> {{ number_format($guide->rating, 1) }}
                    <span class="ml-2 inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 bg-emerald-100 px-2.5 py-1 rounded-full">
                        <i class="fa-solid fa-circle-check"></i> Terverifikasi
                    </span>
                </p>
                @if($guide->bio_singkat)
                    <p class="text-slate-600 mt-3">{{ $guide->bio_singkat }}</p>
                @endif
            </div>
        </div>
    </div>

    {{-- TENTANG SAYA --}}
    @if($guide->tentang_saya)
        <div class="bg-white rounded-2xl border border-slate-100 p-6 mt-6">
            <h2 class="font-bold text-slate-900 text-lg">Tentang Saya</h2>
            <div class="text-sm text-slate-600 mt-3 leading-relaxed">
                {!! nl2br(e($guide->tentang_saya)) !!}
            </div>
        </div>
    @endif

    {{-- ULASAN WISATAWAN --}}
    @php
        $batasSlider = 4;   // minimal ulasan agar slider otomatis aktif (di desktop 3 kartu muat sekaligus)
        $pakaiSlider = $ulasan->count() >= $batasSlider;

        // Nama disingkat supaya nama lengkap wisatawan tidak terbuka ke publik: "Budi Santoso" jadi "Budi S."
        $namaSingkat = function ($nama) {
            $kata = preg_split('/\s+/', trim((string) $nama), -1, PREG_SPLIT_NO_EMPTY);
            if (! $kata) {
                return 'Wisatawan';
            }

            return count($kata) > 1
                ? $kata[0] . ' ' . mb_strtoupper(mb_substr(end($kata), 0, 1)) . '.'
                : $kata[0];
        };
    @endphp
    <style>
        #ulasan-track { scrollbar-width: none; }
        #ulasan-track::-webkit-scrollbar { display: none; }
        #ulasan-track .ulasan-kartu { flex: 0 0 100%; }
        @media (min-width: 640px)  { #ulasan-track .ulasan-kartu { flex-basis: calc((100% - 1rem) / 2); } }
        @media (min-width: 1024px) { #ulasan-track .ulasan-kartu { flex-basis: calc((100% - 2rem) / 3); } }
        #ulasan-track .ulasan-teks {
            display: -webkit-box; -webkit-line-clamp: 6; -webkit-box-orient: vertical; overflow: hidden;
        }
    </style>

    <div id="ulasan" class="bg-white rounded-2xl border border-slate-100 p-6 mt-6 scroll-mt-24">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-bold text-slate-900 text-lg">Ulasan Wisatawan</h2>
            @if ($ringkasUlasan['jumlah'] > 0)
                <div class="flex items-center gap-2">
                    <span class="text-2xl font-extrabold text-slate-900">{{ number_format($ringkasUlasan['rata'], 1) }}</span>
                    @include('partials.bintang', ['nilai' => $ringkasUlasan['rata']])
                    <span class="text-xs text-slate-500">({{ $ringkasUlasan['jumlah'] }} ulasan)</span>
                </div>
            @endif
        </div>

        @if ($ulasan->isEmpty())
            <p class="mt-4 text-sm text-slate-400">Belum ada ulasan untuk guide ini.</p>
        @else
            <div id="ulasan-slider" class="relative mt-4" role="region" aria-label="Ulasan wisatawan">
                @if ($pakaiSlider)
                    <button type="button" id="ulasan-prev" aria-label="Ulasan sebelumnya"
                            class="hidden sm:flex absolute -left-4 top-1/2 -translate-y-1/2 z-10 w-9 h-9 items-center justify-center rounded-full bg-white border border-slate-200 shadow text-slate-600 hover:text-brand-orange hover:border-brand-orange">
                        <i class="fa-solid fa-chevron-left text-xs"></i>
                    </button>
                    <button type="button" id="ulasan-next" aria-label="Ulasan berikutnya"
                            class="hidden sm:flex absolute -right-4 top-1/2 -translate-y-1/2 z-10 w-9 h-9 items-center justify-center rounded-full bg-white border border-slate-200 shadow text-slate-600 hover:text-brand-orange hover:border-brand-orange">
                        <i class="fa-solid fa-chevron-right text-xs"></i>
                    </button>
                @endif

                <div id="ulasan-track" data-slider="{{ $pakaiSlider ? '1' : '0' }}"
                     class="flex gap-4 overflow-x-auto snap-x snap-mandatory scroll-smooth pb-1">
                    @foreach ($ulasan as $u)
                        @php $namaWisatawan = $u->wisatawan?->nama_wisatawan; @endphp
                        <article class="ulasan-kartu snap-start rounded-xl border border-slate-200 bg-slate-50/50 p-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-brand-blue/10 text-brand-blue flex items-center justify-center text-sm font-bold shrink-0">
                                    {{ mb_strtoupper(mb_substr($namaWisatawan ?: 'W', 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="font-semibold text-slate-800 text-sm truncate">{{ $namaSingkat($namaWisatawan) }}</p>
                                    <p class="text-xs text-slate-400">{{ $u->created_at?->locale('id')->translatedFormat('d M Y') }}</p>
                                </div>
                            </div>
                            <div class="mt-2">@include('partials.bintang', ['nilai' => $u->rating])</div>
                            @if ($u->komentar)
                                <p class="ulasan-teks mt-2 text-sm text-slate-600 leading-relaxed" title="{{ $u->komentar }}">{!! nl2br(e($u->komentar)) !!}</p>
                            @endif
                        </article>
                    @endforeach
                </div>
            </div>

            @if ($ringkasUlasan['jumlah'] > $ulasan->count())
                <p class="mt-3 text-xs text-slate-400">Menampilkan {{ $ulasan->count() }} ulasan terbaru dari {{ $ringkasUlasan['jumlah'] }}.</p>
            @endif
        @endif
    </div>

    @if ($pakaiSlider)
    <script>
        (function () {
            const slider = document.getElementById('ulasan-slider');
            const track = document.getElementById('ulasan-track');
            if (!slider || !track || track.dataset.slider !== '1') return;

            function langkah() {
                const kartu = track.querySelector('.ulasan-kartu');
                const jarak = parseFloat(getComputedStyle(track).columnGap) || 16;
                return kartu ? kartu.getBoundingClientRect().width + jarak : 0;
            }

            function geser(arah) {
                const maks = track.scrollWidth - track.clientWidth;
                let tujuan = track.scrollLeft + arah * langkah();
                if (arah > 0 && track.scrollLeft >= maks - 4) tujuan = 0;     // sudah di ujung kanan: kembali ke awal
                if (arah < 0 && track.scrollLeft <= 4) tujuan = maks;          // di awal lalu mundur: loncat ke akhir
                track.scrollTo({ left: tujuan, behavior: 'smooth' });
            }

            let timer = null;
            const kurangiGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            function mulai() { if (!timer && !kurangiGerak) timer = setInterval(function () { geser(1); }, 5000); }
            function henti() { clearInterval(timer); timer = null; }

            slider.addEventListener('mouseenter', henti);
            slider.addEventListener('mouseleave', mulai);
            slider.addEventListener('focusin', henti);
            slider.addEventListener('focusout', mulai);
            slider.addEventListener('touchstart', henti, { passive: true });
            slider.addEventListener('touchend', mulai, { passive: true });
            document.addEventListener('visibilitychange', function () { document.hidden ? henti() : mulai(); });

            const prev = document.getElementById('ulasan-prev');
            const next = document.getElementById('ulasan-next');
            if (prev) prev.addEventListener('click', function () { geser(-1); });
            if (next) next.addEventListener('click', function () { geser(1); });

            mulai();
        })();
    </script>
    @endif
    
    <div class="grid md:grid-cols-2 gap-6 mt-6">
        {{-- PENGALAMAN --}}
        <div class="bg-white rounded-2xl border border-slate-100 p-6">
            <h2 class="font-bold text-slate-900 text-lg">Pengalaman</h2>
            <div class="text-sm text-slate-600 mt-3 leading-relaxed">
                @if($guide->pengalaman)
                    {!! nl2br(e($guide->pengalaman)) !!}
                @else
                    <span class="text-slate-400">Belum diisi.</span>
                @endif
            </div>
        </div>

        {{-- BAHASA --}}
        <div class="bg-white rounded-2xl border border-slate-100 p-6">
            <h2 class="font-bold text-slate-900 text-lg">Bahasa</h2>
            <div class="mt-3 space-y-2">
                @forelse($guide->bahasa as $b)
                    <div class="flex items-center justify-between text-sm">
                        <span class="font-semibold text-slate-700">{{ $b->nama_bahasa }}</span>
                        <span class="px-2.5 py-1 rounded-full bg-blue-100 text-brand-blue text-xs font-semibold">{{ $b->pivot->tingkat_kemampuan }}</span>
                    </div>
                @empty
                    <p class="text-sm text-slate-400">Belum diisi.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- PAKET YANG DILAYANI --}}
    <div class="bg-white rounded-2xl border border-slate-100 p-6 mt-6">
        <h2 class="font-bold text-slate-900 text-lg">Paket yang Dilayani</h2>
        <div class="grid sm:grid-cols-2 gap-4 mt-4">
            @forelse($guide->paket as $p)
                <a href="{{ route('paket.show', $p) }}" class="block p-4 rounded-xl border border-slate-200 hover:border-brand-orange hover:shadow transition">
                    <p class="font-bold text-slate-900">{{ $p->nama_paket }}</p>
                    <p class="text-xs text-slate-500 mt-1">{{ $p->durasi }}</p>
                    <p class="text-brand-blue font-extrabold mt-2">
                        Rp{{ number_format($p->harga_paket, 0, ',', '.') }}
                        <span class="text-xs font-semibold text-slate-400">/ peserta</span>
                    </p>
                    <p class="text-xs font-bold text-brand-orange mt-2">Lihat paket dan pesan <i class="fa-solid fa-arrow-right"></i></p>
                </a>
            @empty
                <p class="text-sm text-slate-400">Belum ada paket.</p>
            @endforelse
        </div>
    </div>

    {{-- KETERSEDIAAN --}}
    <div class="bg-white rounded-2xl border border-slate-100 p-6 mt-6">
        <h2 class="font-bold text-slate-900 text-lg">Tanggal Tersedia</h2>
        <p class="text-xs text-slate-500 mt-1">Maksimal 30 tanggal terdekat yang belum dipesan.</p>
        <div class="flex flex-wrap gap-2 mt-4">
            @forelse($tanggalTersedia as $t)
                <span class="px-3 py-1.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold">
                    {{ \Carbon\Carbon::parse($t)->locale('id')->translatedFormat('D, d M Y') }}
                </span>
            @empty
                <p class="text-sm text-slate-400">Belum ada tanggal tersedia.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection