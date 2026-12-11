{{--
    Kartu guide (dipakai di beranda dan halaman /guides).
    Pakai: @include('partials.guide-card', ['g' => $guide, 'idx' => $loop->index])
    Butuh: $g dengan relasi user, bahasa, paket.objek.kategori + withCount(['paket', 'ulasan'])
--}}
@php
    $idx        = $idx ?? 0;
    $inisial    = collect(explode(' ', $g->nama_guide))->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->implode('');
    $jmlUlasan  = (int) ($g->ulasan_count ?? 0);
    $jmlPaket   = $g->paket_count ?? $g->paket->count();
    $rating     = (float) $g->rating;
    $kategori   = $g->paket->flatMap(fn ($p) => $p->objek)->pluck('kategori.nama_kategori')->filter()->unique()->take(2)->values();
    $namaBahasa = $g->bahasa->pluck('nama_bahasa');
    $berlisensi = filled($g->sertifikat_file);
    // Tombol bergantian navy / orange seperti di desain. Samakan jadi satu warna dengan mengganti baris ini.
    $warnaTombol = $idx % 2 === 0 ? 'bg-brand-darkBlue hover:bg-brand-blue' : 'bg-brand-orange hover:bg-orange-600';
@endphp
<article class="group h-full flex flex-col bg-white rounded-2xl overflow-hidden border border-slate-100 shadow-md hover:shadow-xl hover:-translate-y-0.5 transition">
    {{-- Foto + badge --}}
    <a href="{{ route('guides.show', $g) }}" class="relative block aspect-[16/9] overflow-hidden bg-slate-100">
        @if($g->foto_url)
            <img src="{{ $g->foto_url }}" alt="{{ $g->nama_guide }}" loading="lazy"
                 class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-500">
        @else
            <div class="w-full h-full flex items-center justify-center text-5xl font-extrabold text-white"
                 style="background: linear-gradient(135deg, #133961 0%, #1e5288 100%);">{{ $inisial }}</div>
        @endif

        <span class="absolute top-3 left-3 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50/95 border border-amber-100 text-xs font-bold text-slate-800 shadow-sm">
            <i class="fa-solid fa-star text-amber-400 text-[11px]"></i>
            @if($jmlUlasan > 0 || $rating > 0)
                {{ number_format($rating, 1) }}
                <span class="font-medium text-slate-500">({{ $jmlUlasan }} Ulasan)</span>
            @else
                Baru
            @endif
        </span>

        @if($berlisensi)
            <span class="absolute top-3 right-3 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50/95 border border-emerald-100 text-xs font-semibold text-emerald-700 shadow-sm">
                <i class="fa-solid fa-shield-halved text-[11px]"></i> Berlisensi
            </span>
        @endif
    </a>

    {{-- Isi --}}
    <div class="flex flex-col flex-1 p-5">
        @if($kategori->isNotEmpty())
            <p class="text-[11px] font-bold uppercase tracking-wide text-brand-orange">{{ $kategori->implode(' • ') }}</p>
        @endif

        <h3 class="mt-1 text-xl font-extrabold text-slate-900">
            <a href="{{ route('guides.show', $g) }}" class="hover:text-brand-blue">{{ $g->nama_guide }}</a>
        </h3>

        @if($namaBahasa->isNotEmpty())
            <div class="flex flex-wrap gap-1.5 mt-3">
                @foreach($namaBahasa->take(3) as $nama)
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-[11px] font-medium">
                        <i class="fa-regular fa-comment-dots text-[10px]"></i> {{ $nama }}
                    </span>
                @endforeach
                @if($namaBahasa->count() > 3)
                    <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-500 text-[11px] font-medium">+{{ $namaBahasa->count() - 3 }}</span>
                @endif
            </div>
        @endif

        <p class="mt-3 text-sm text-slate-600 leading-relaxed line-clamp-2 flex-1">{{ $g->bio_singkat }}</p>

        <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
            <span class="inline-flex items-center gap-2 text-sm font-bold text-slate-800">
                <i class="fa-solid fa-briefcase text-slate-500 text-xs"></i> {{ $jmlPaket }} Paket Ditangani
            </span>
            <a href="{{ route('guides.show', $g) }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg {{ $warnaTombol }} text-white text-sm font-bold transition shrink-0">
                Lihat Profil <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>
    </div>
</article>