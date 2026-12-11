@extends('layouts.site')

@section('title', 'Daftar Guide - GoGuide')

@section('content')
<section class="py-12 sm:py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <a href="{{ route('home') }}" class="text-sm font-semibold text-slate-500 hover:text-brand-blue">
            <i class="fa-solid fa-arrow-left mr-1"></i> Beranda
        </a>

        <div class="mt-3">
            <span class="text-brand-orange font-bold text-sm uppercase tracking-wider">Guide Kami</span>
            <h1 class="text-3xl font-extrabold text-slate-900 mt-1">Pilih Guide Lokal Terverifikasi</h1>
            <p class="text-sm text-slate-500 mt-1">{{ $guides->total() }} guide ditemukan</p>
        </div>

        {{-- Filter --}}
        <form method="GET" action="{{ route('guides.index') }}" class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama guide"
                   class="rounded-xl border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-brand-orange focus:ring-2 focus:ring-brand-orange/20">

            <select name="bahasa" class="rounded-xl border border-slate-300 px-3 py-2.5 text-sm bg-white">
                <option value="">Semua bahasa</option>
                @foreach($daftarBahasa as $b)
                    <option value="{{ $b->id_bahasa }}" @selected(request('bahasa') == $b->id_bahasa)>{{ $b->nama_bahasa }}</option>
                @endforeach
            </select>

            <select name="paket" class="rounded-xl border border-slate-300 px-3 py-2.5 text-sm bg-white">
                <option value="">Semua paket</option>
                @foreach($daftarPaket as $p)
                    <option value="{{ $p->id_paket }}" @selected(request('paket') == $p->id_paket)>{{ $p->nama_paket }}</option>
                @endforeach
            </select>

            <div class="flex gap-2">
                <button class="flex-1 px-4 py-2.5 rounded-xl bg-brand-blue hover:bg-brand-darkBlue text-white text-sm font-bold">
                    <i class="fa-solid fa-magnifying-glass mr-1"></i> Cari
                </button>
                @if(request()->hasAny(['q', 'bahasa', 'paket']))
                    <a href="{{ route('guides.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-600 text-sm font-bold">Reset</a>
                @endif
            </div>
        </form>

  {{-- Kartu guide --}}
        <div class="mt-8 grid sm:grid-cols-2 lg:grid-cols-3 gap-7">
            @forelse($guides as $g)
                @include('partials.guide-card', ['g' => $g, 'idx' => $loop->index])
            @empty
                <p class="sm:col-span-2 lg:col-span-3 text-center text-slate-500 py-10">Belum ada guide untuk pilihan ini.</p>
            @endforelse
        </div>
        <div class="mt-10">{{ $guides->links('admin.partials.pagination') }}</div>
    </div>
</section>
@endsection