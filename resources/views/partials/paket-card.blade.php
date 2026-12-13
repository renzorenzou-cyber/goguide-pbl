{{--
    Kartu paket (dipakai di beranda dan /paket).
    Pakai: @include('partials.paket-card', ['p' => $p, 'idx' => $loop->index])
    Butuh: $p dengan relasi objek.area, objek.kategori, guide + rating_rata, jumlah_ulasan
--}}
@php
    $idx         = $idx ?? 0;
    $areaList    = $p->objek->map(fn ($o) => $o->area?->nama_area)->filter()->unique()->take(2)->values();
    $daftarObjek = $p->objek->pluck('nama_objek');
    $objekTampil = $daftarObjek->take(2);
    $objekSisa   = $daftarObjek->count() - $objekTampil->count();

    // Kategori unik dari semua objek di paket
    $kategoriList = $p->objek->map(fn ($o) => $o->kategori?->nama_kategori)->filter()->unique()->values();

    $ikonKategori = function (string $nama): string {
        foreach ([
            'terjun'    => 'fa-droplet',
            'pantai'    => 'fa-umbrella-beach',
            'budaya'    => 'fa-torii-gate',
            'pura'      => 'fa-torii-gate',
            'gunung'    => 'fa-mountain',
            'trekking'  => 'fa-person-hiking',
            'petualang' => 'fa-person-hiking',
            'sawah'     => 'fa-seedling',
            'alam'      => 'fa-leaf',
            'kuliner'   => 'fa-utensils',
            'belanja'   => 'fa-bag-shopping',
        ] as $kata => $ikon) {
            if (str_contains(mb_strtolower($nama), $kata)) return $ikon;
        }
        return 'fa-compass';
    };

    // Maks 2 pill kategori, sisanya jadi "+N"
    $badgeItem = $kategoriList->take(2)->map(fn ($k) => ['ikon' => $ikonKategori($k), 'nama' => $k])->values();
    $badgeSisa = $kategoriList->count() - $badgeItem->count();

    $jmlUlasan = (int) ($p->jumlah_ulasan ?? 0);
    $rating    = (float) ($p->rating_rata ?? 0);

    // Fasilitas: ambil 2 item pertama dari daftar fasilitas paket, ikon menyesuaikan kata kunci
    $ikonFasilitas = function (string $nama): string {
        foreach ([
            'speedboat' => 'fa-ship',   'boat'    => 'fa-ship',   'kapal'  => 'fa-ship',
            'tiket'     => 'fa-ticket', 'transport' => 'fa-van-shuttle', 'mobil' => 'fa-van-shuttle',
            'jemput'    => 'fa-van-shuttle', 'kendaraan' => 'fa-van-shuttle',
            'makan'     => 'fa-utensils', 'lunch'   => 'fa-utensils',
            'air'       => 'fa-bottle-water', 'minum' => 'fa-bottle-water', 'kelapa' => 'fa-glass-water',
        ] as $kata => $ikon) {
            if (str_contains(mb_strtolower($nama), $kata)) return $ikon;
        }
        return 'fa-circle-check';
    };
    $fasilitasList = collect(preg_split('/\r\n|\r|\n|,/', (string) $p->fasilitas))
        ->map(fn ($f) => trim($f))
        ->filter()
        ->take(2)
        ->values();

    // Guide untuk paket ini (urut rating tertinggi, dari relasi yang sudah dimuat)
    $guideAll   = $p->relationLoaded('guide') ? $p->guide : collect();
    $totalGuide = $guideAll->count() ?: (int) ($p->jumlah_guide ?? 0);
    $guideTampil = $guideAll->take(3);
    $guideSisa   = max(0, $totalGuide - $guideTampil->count());
@endphp
<article class="group h-full flex flex-col bg-white rounded-2xl overflow-hidden shadow-lg shadow-slate-200/70 ring-1 ring-transparent hover:ring-[#f26522]/60 hover:shadow-xl hover:shadow-orange-200/70 hover:bg-orange-50/40 hover:-translate-y-0.5 transition duration-300">

    {{-- Foto + badge --}}
    <a href="{{ route('paket.show', $p->id_paket) }}" class="relative block h-60 overflow-hidden bg-slate-100">
        @if($p->foto_url)
            <img src="{{ $p->foto_url }}" alt="{{ $p->nama_paket }}" loading="lazy"
                 class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
        @else
            <div class="w-full h-full bg-gradient-to-br from-sky-300 via-sky-200 to-emerald-200 flex items-center justify-center">
                <i class="fa-solid fa-mountain-sun text-5xl text-white/80"></i>
            </div>
        @endif

        {{-- Rating (kiri atas) --}}
        <span class="absolute top-3 left-3 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/95 text-xs font-bold text-slate-800 shadow-sm">
            <i class="fa-solid fa-star text-amber-400 text-[11px]"></i>
            @if($jmlUlasan > 0)
                {{ number_format($rating, 1) }}
                <span class="font-medium text-slate-500">({{ $jmlUlasan }} ulasan)</span>
            @else
                Baru
            @endif
        </span>

        {{-- Kategori (kanan atas), satu pill per kategori --}}
        @if($badgeItem->isNotEmpty())
            <div class="absolute top-3 right-3 flex flex-wrap justify-end gap-1.5 max-w-[58%]" title="{{ $kategoriList->implode(', ') }}">
                @foreach($badgeItem as $item)
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/95 text-xs font-bold text-slate-700 shadow-sm">
                        <i class="fa-solid {{ $item['ikon'] }} text-[11px] text-brand-orange"></i>
                        <span class="truncate">{{ $item['nama'] }}</span>
                    </span>
                @endforeach
                @if($badgeSisa > 0)
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-white/95 text-xs font-bold text-slate-500 shadow-sm">+{{ $badgeSisa }}</span>
                @endif
            </div>
        @endif
    </a>

    {{-- Isi --}}
    <div class="flex flex-col flex-1 p-5">

        {{-- Area --}}
        <p class="flex flex-wrap items-center gap-x-2 text-[11px] font-bold uppercase tracking-wide text-brand-orange">
            @foreach($areaList as $nama)
                @if(! $loop->first)<span class="w-1 h-1 rounded-full bg-brand-orange"></span>@endif
                <span>{{ $nama }}</span>
            @endforeach
            @if(isset($areaDipilih) && $areaDipilih->count() > 1 && isset($p->area_cocok))
                <span class="ml-1 px-2 py-0.5 rounded-full text-[10px] font-bold normal-case {{ (int) $p->area_cocok === $areaDipilih->count() ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                    Cocok {{ $p->area_cocok }} dari {{ $areaDipilih->count() }} tujuan
                </span>
            @endif
        </p>

        <h3 class="mt-1.5 text-xl font-extrabold text-slate-900 leading-snug">
            <a href="{{ route('paket.show', $p->id_paket) }}" class="group-hover:text-brand-orange transition-colors">{{ $p->nama_paket }}</a>
        </h3>

        {{-- Objek wisata --}}
        @if($daftarObjek->isNotEmpty())
            <div class="flex flex-wrap gap-2 mt-3">
                @foreach($objekTampil as $namaObjek)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-xs font-semibold">
                    <i class="fa-solid fa-location-dot text-[10px]"></i> {{ $namaObjek }}
                     </span>
                @endforeach
                @if($objekSisa > 0)
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-slate-100 text-slate-500 text-xs font-semibold">+{{ $objekSisa }}</span>
                @endif
            </div>
        @endif

        {{-- Durasi + fasilitas --}}
        <p class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500">
            <span class="inline-flex items-center gap-1.5"><i class="fa-regular fa-clock"></i> {{ $p->durasi }}</span>
            @foreach($fasilitasList as $f)
                <span class="inline-flex items-center gap-1.5">
                    <i class="fa-solid {{ $ikonFasilitas($f) }} text-[11px]"></i> {{ \Illuminate\Support\Str::limit($f, 18) }}
                </span>
            @endforeach
        </p>

        {{-- Pilihan pemandu --}}
        <div class="mt-4 pt-3 border-t border-slate-100">
            @if($totalGuide > 0)
                <p class="text-xs font-bold text-slate-800">Pilihan Pemandu Tersedia ({{ $totalGuide }} Guide):</p>
                <div class="mt-2 flex items-center gap-3">
                    @foreach($guideTampil as $gp)
                        <div class="flex items-center gap-1.5 min-w-0">
                            @if($gp->foto_url)
                                <img src="{{ $gp->foto_url }}" alt="{{ $gp->nama_guide }}" class="w-6 h-6 rounded-full object-cover object-top shrink-0">
                            @else
                                <span class="w-6 h-6 rounded-full bg-brand-blue text-white text-[10px] font-extrabold flex items-center justify-center shrink-0">
                                    {{ mb_strtoupper(mb_substr($gp->nama_guide, 0, 1)) }}
                                </span>
                            @endif
                            <div class="leading-tight min-w-0">
                                <p class="text-[10px] font-bold text-slate-800 truncate max-w-[70px]">{{ \Illuminate\Support\Str::words($gp->nama_guide, 2, '') }}</p>
                                <p class="text-[9px] text-slate-500">
                                    <i class="fa-solid fa-star text-amber-400"></i>
                                    {{ (float) $gp->rating > 0 ? number_format((float) $gp->rating, 1) : 'Baru' }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                    @if($guideSisa > 0)
                        <span class="ml-auto shrink-0 px-2.5 py-1 rounded-full bg-slate-50 border border-slate-200 text-[10px] font-semibold text-slate-500">
                            +{{ $guideSisa }} Guide Lainnya
                        </span>
                    @endif
                </div>
            @else
                <p class="text-xs text-slate-400">Belum ada guide untuk paket ini.</p>
            @endif
        </div>

        <div class="flex-1"></div>

                {{-- Harga + tombol --}}
<div class="mt-4 pt-4 border-t border-slate-100 flex items-end justify-between gap-3">
    <div class="min-w-0">
        <span class="block text-xs text-slate-500">Mulai dari</span>
        <p class="text-lg font-extrabold text-slate-900 leading-tight whitespace-nowrap">
            Rp {{ number_format($p->harga_paket, 0, ',', '.') }}
        </p>
        <span class="block text-[11px] font-medium text-slate-500 leading-tight">/ orang</span>
    </div>
    <a href="{{ route('paket.show', $p->id_paket) }}"
   class="group/btn shrink-0 inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-brand-blue/10 text-brand-blue hover:bg-brand-orange hover:text-white hover:shadow-md hover:shadow-orange-500/30 text-[13px] font-bold transition-colors duration-200 whitespace-nowrap">
    Lihat Paket &amp; Guide
    <i class="fa-solid fa-arrow-right text-[11px] transition-transform group-hover/btn:translate-x-0.5"></i>
</a>
</div>
    </div>
</article>