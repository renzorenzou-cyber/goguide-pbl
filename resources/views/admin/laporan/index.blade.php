@extends('layouts.site')

@section('title', 'Laporan Tour - Go Go Guide')

@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $gid = $filterGuide?->id_guide;
    $query = array_filter(['dari' => $dari, 'sampai' => $sampai, 'guide' => $gid]);
    $bulanLalu = now()->subMonthNoOverflow();
@endphp
<section class="py-10 sm:py-14">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-slate-500 hover:text-brand-blue">
            <i class="fa-solid fa-arrow-left mr-1"></i> Dashboard admin
        </a>
        <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Laporan Tour</h1>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.laporan.pdf', $query) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-brand-blue hover:bg-brand-darkBlue text-white text-sm font-bold">
                    <i class="fa-solid fa-file-pdf"></i> Unduh PDF
                </a>
                <a href="{{ route('admin.laporan.csv', $query) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-300 bg-white text-sm font-semibold hover:border-brand-orange hover:text-brand-orange">
                    <i class="fa-solid fa-file-csv"></i> Unduh CSV
                </a>
            </div>
        </div>
        <p class="text-sm text-slate-500 mt-1">
            Hanya tour yang sudah <strong>selesai</strong>, dihitung berdasarkan tanggal tour. Sisa untuk pengelola = pemasukan &minus; fee guide &minus; BBM.
        </p>

        {{-- Filter --}}
        <form method="GET" class="mt-5 bg-white rounded-2xl border border-slate-200 p-4 flex flex-wrap items-end gap-3">
            <div>
                <label for="dari" class="text-xs font-semibold text-slate-600">Dari tanggal</label>
                <input id="dari" name="dari" type="date" value="{{ $dari }}"
                       class="mt-1 block rounded-xl border border-slate-300 px-3 py-2 text-sm outline-none focus:border-brand-orange">
            </div>
            <div>
                <label for="sampai" class="text-xs font-semibold text-slate-600">Sampai tanggal</label>
                <input id="sampai" name="sampai" type="date" value="{{ $sampai }}"
                       class="mt-1 block rounded-xl border border-slate-300 px-3 py-2 text-sm outline-none focus:border-brand-orange">
            </div>
            <div class="min-w-[12rem]">
                <label for="guide" class="text-xs font-semibold text-slate-600">Guide</label>
                <select id="guide" name="guide"
                        class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm outline-none focus:border-brand-orange">
                    <option value="">Semua guide</option>
                    @foreach ($guides as $g)
                        <option value="{{ $g->id_guide }}" @selected((string) $gid === (string) $g->id_guide)>{{ $g->nama_guide }}</option>
                    @endforeach
                </select>
            </div>
            <button class="px-5 py-2 rounded-xl bg-brand-orange hover:bg-orange-600 text-white text-sm font-bold">Terapkan</button>
        </form>
        <div class="mt-2 flex flex-wrap gap-2 text-xs">
            <span class="text-slate-500 py-1">Pintasan:</span>
            <a class="px-3 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 font-semibold text-slate-700"
               href="{{ route('admin.laporan.index', array_filter(['dari' => now()->startOfMonth()->toDateString(), 'sampai' => now()->endOfMonth()->toDateString(), 'guide' => $gid])) }}">Bulan ini</a>
            <a class="px-3 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 font-semibold text-slate-700"
               href="{{ route('admin.laporan.index', array_filter(['dari' => $bulanLalu->copy()->startOfMonth()->toDateString(), 'sampai' => $bulanLalu->copy()->endOfMonth()->toDateString(), 'guide' => $gid])) }}">Bulan lalu</a>
            <a class="px-3 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 font-semibold text-slate-700"
               href="{{ route('admin.laporan.index', array_filter(['dari' => now()->startOfYear()->toDateString(), 'sampai' => now()->endOfYear()->toDateString(), 'guide' => $gid])) }}">Tahun ini</a>
        </div>

        <p class="mt-4 text-sm text-slate-600">
            Periode <strong>{{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }}</strong> sampai <strong>{{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }}</strong>
            @if ($filterGuide) &middot; guide <strong>{{ $filterGuide->nama_guide }}</strong> @endif
        </p>

        {{-- Ringkasan --}}
        <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mt-3">
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
                <p class="text-xs text-slate-500">Tour selesai</p>
                <p class="text-2xl font-extrabold text-brand-blue mt-1">{{ $ringkas['tour'] }}</p>
                <p class="text-[11px] text-slate-400 mt-1">{{ $ringkas['peserta'] }} peserta</p>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
                <p class="text-xs text-slate-500">Pemasukan (dibayar wisatawan)</p>
                <p class="text-2xl font-extrabold text-green-600 mt-1">{{ $rp($ringkas['total']) }}</p>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
                <p class="text-xs text-slate-500">Fee guide</p>
                <p class="text-2xl font-extrabold text-emerald-700 mt-1">{{ $rp($ringkas['fee']) }}</p>
                <p class="text-[11px] text-slate-400 mt-1">Belum dibayar: {{ $rp($ringkas['fee_belum']) }}</p>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
                <p class="text-xs text-slate-500">Biaya BBM</p>
                <p class="text-2xl font-extrabold text-brand-orange mt-1">{{ $rp($ringkas['bbm']) }}</p>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 col-span-2">
                <p class="text-xs text-slate-500">Sisa untuk pengelola</p>
                <p class="text-2xl font-extrabold {{ $ringkas['sisa'] < 0 ? 'text-red-600' : 'text-slate-900' }} mt-1">{{ $rp($ringkas['sisa']) }}</p>
                <p class="text-[11px] text-slate-400 mt-1">Pemasukan &minus; fee guide &minus; BBM</p>
            </div>
        </div>

        {{-- Per guide --}}
        <div class="mt-6 bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100"><h2 class="font-bold text-slate-900">Laporan per guide</h2></div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                        <tr>
                            <th class="text-left px-5 py-3">Guide</th>
                            <th class="text-center px-5 py-3">Tour</th>
                            <th class="text-center px-5 py-3">Peserta</th>
                            <th class="text-right px-5 py-3">Pemasukan</th>
                            <th class="text-right px-5 py-3">Fee guide</th>
                            <th class="text-right px-5 py-3">Fee belum dibayar</th>
                            <th class="text-right px-5 py-3">BBM</th>
                            <th class="text-right px-5 py-3">Sisa</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($perGuide as $g)
                            <tr>
                                <td class="px-5 py-3 font-semibold">
                                    <a class="hover:text-brand-orange underline-offset-2 hover:underline"
                                       href="{{ route('admin.laporan.index', ['dari' => $dari, 'sampai' => $sampai, 'guide' => $g['id']]) }}">{{ $g['nama'] }}</a>
                                </td>
                                <td class="px-5 py-3 text-center">{{ $g['tour'] }}</td>
                                <td class="px-5 py-3 text-center">{{ $g['peserta'] }}</td>
                                <td class="px-5 py-3 text-right whitespace-nowrap">{{ $rp($g['total']) }}</td>
                                <td class="px-5 py-3 text-right whitespace-nowrap font-semibold text-emerald-700">{{ $rp($g['fee']) }}</td>
                                <td class="px-5 py-3 text-right whitespace-nowrap text-yellow-600">{{ $rp($g['fee_belum']) }}</td>
                                <td class="px-5 py-3 text-right whitespace-nowrap">{{ $rp($g['bbm']) }}</td>
                                <td class="px-5 py-3 text-right whitespace-nowrap font-semibold">{{ $rp($g['sisa']) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="px-5 py-8 text-center text-slate-500">Tidak ada tour selesai pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Rincian perjalanan --}}
        <div class="mt-6 bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100"><h2 class="font-bold text-slate-900">Laporan perjalanan (per tanggal)</h2></div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                        <tr>
                            <th class="text-left px-5 py-3">Tanggal</th>
                            <th class="text-left px-5 py-3">Booking</th>
                            <th class="text-left px-5 py-3">Guide</th>
                            <th class="text-left px-5 py-3">Wisatawan</th>
                            <th class="text-center px-5 py-3">Peserta</th>
                            <th class="text-right px-5 py-3">Total bayar</th>
                            <th class="text-right px-5 py-3">Fee guide</th>
                            <th class="text-right px-5 py-3">BBM</th>
                            <th class="text-right px-5 py-3">Sisa</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($rows as $r)
                            <tr class="align-top">
                                <td class="px-5 py-3 whitespace-nowrap">{{ $r['tanggal'] }}</td>
                                <td class="px-5 py-3">
                                    <p class="font-mono text-xs">{{ $r['kode'] }}</p>
                                    <p class="font-semibold">{{ $r['paket'] }}</p>
                                </td>
                                <td class="px-5 py-3">{{ $r['guide'] }}</td>
                                <td class="px-5 py-3">{{ $r['wisatawan'] }}</td>
                                <td class="px-5 py-3 text-center">{{ $r['peserta'] }}</td>
                                <td class="px-5 py-3 text-right whitespace-nowrap">{{ $rp($r['total']) }}</td>
                                <td class="px-5 py-3 text-right whitespace-nowrap">
                                    <span class="font-semibold text-emerald-700">{{ $rp($r['fee']) }}</span>
                                    <p class="text-[11px] font-bold {{ $r['fee_status'] === 'Sudah dibayar' ? 'text-green-600' : 'text-yellow-600' }}">{{ $r['fee_status'] }}</p>
                                </td>
                                <td class="px-5 py-3 text-right whitespace-nowrap">{{ $rp($r['bbm']) }}</td>
                                <td class="px-5 py-3 text-right whitespace-nowrap font-semibold">{{ $rp($r['sisa']) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="px-5 py-10 text-center text-slate-500">Tidak ada tour selesai pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection