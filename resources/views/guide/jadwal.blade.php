@extends('layouts.site')

@section('title', 'Jadwal Layanan - GoGuide')

@section('content')
@php
    $in  = 'mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-brand-orange focus:ring-2 focus:ring-brand-orange/20';
    $lbl = 'text-sm font-semibold text-slate-700';
    $opsiBulan = collect(range(0, 11))->map(fn ($i) => now()->startOfMonth()->addMonths($i));
@endphp
<section class="py-10 sm:py-14">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">
        <a href="{{ route('guide.dashboard') }}" class="text-sm font-semibold text-slate-500 hover:text-brand-blue">
            <i class="fa-solid fa-arrow-left mr-1"></i> Dashboard
        </a>
        <h1 class="mt-3 text-2xl sm:text-3xl font-extrabold text-slate-900">Jadwal Layanan</h1>
        <p class="text-sm text-slate-500 mt-1">Isi tanggal ketika kamu siap menerima tour. Wisatawan hanya bisa memesanmu pada tanggal aktif yang belum dipesan orang lain.</p>

        @include('admin.partials.flash')

        {{-- Form 1: jam layanan (terpisah, tidak perlu pilih tanggal) --}}
        <form method="POST" action="{{ route('guide.jadwal.jam') }}" class="mt-6 bg-white rounded-2xl border border-slate-200 p-5 sm:p-6">
            @csrf
            @method('PUT')
            <h2 class="font-bold text-slate-900">Jam layanan</h2>
            <p class="text-xs text-slate-500">Ubah jam di sini tanpa memilih tanggal. Berlaku untuk semua tanggal aktif mendatang yang belum dipesan, dan jadi jam bawaan untuk tanggal baru.</p>

            <div class="mt-4 grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="jam_mulai" class="{{ $lbl }}">Jam mulai layanan</label>
                    @include('partials.pilih-jam', ['id' => 'jam_mulai', 'name' => 'jam_mulai', 'nilai' => old('jam_mulai', $jamMulai), 'class' => $in])
                    @error('jam_mulai') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="jam_selesai" class="{{ $lbl }}">Jam selesai layanan</label>
                    @include('partials.pilih-jam', ['id' => 'jam_selesai', 'name' => 'jam_selesai', 'nilai' => old('jam_selesai', $jamSelesai), 'class' => $in])
                    @error('jam_selesai') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex justify-end mt-5">
                <button class="px-6 py-3 rounded-xl bg-brand-blue hover:opacity-90 text-white font-bold text-sm shadow">
                    <i class="fa-regular fa-clock mr-1"></i> Simpan jam layanan
                </button>
            </div>
        </form>

        {{-- Aktifkan semua hari pada bulan pilihan (sekali klik) --}}
        <form method="POST" action="{{ route('guide.jadwal.bulan-ini') }}" class="mt-6 bg-white rounded-2xl border border-slate-200 p-5 sm:p-6"
              data-konfirmasi="Aktifkan semua hari {field} dengan jam layanan {{ $jamMulai }} - {{ $jamSelesai }}?" data-field="bulan" data-judul="Aktifkan Satu Bulan" data-ya="Ya, Aktifkan">
            @csrf
            <h2 class="font-bold text-slate-900">Aktifkan semua hari dalam satu bulan</h2>
            <p class="text-xs text-slate-500 mt-1">Pilih bulan, lalu sekali klik semua harinya jadi tanggal aktif (untuk bulan ini mulai besok). Tanggal yang sudah ada tidak diubah.</p>
            <div class="mt-4 flex flex-wrap items-end gap-3">
                <div class="min-w-[12rem]">
                    <label for="bulan" class="{{ $lbl }}">Bulan</label>
                    <select id="bulan" name="bulan" class="{{ $in }}">
                        @foreach ($opsiBulan as $b)
                            <option value="{{ $b->format('Y-m') }}">{{ $b->locale('id')->translatedFormat('F Y') }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow">
                    <i class="fa-solid fa-calendar-check mr-1"></i> Aktifkan bulan pilihan
                </button>
            </div>
        </form>

        {{-- Jadwal otomatis --}}
        <form method="POST" action="{{ route('guide.jadwal.otomatis') }}" class="mt-6 bg-white rounded-2xl border border-slate-200 p-5 sm:p-6">
            @csrf
            @method('PUT')
            <h2 class="font-bold text-slate-900">Jadwal otomatis</h2>
            <p class="text-xs text-slate-500 mt-1">
                Bila dihidupkan, semua hari di bulan berjalan otomatis jadi tanggal aktif memakai jam layanan di atas,
                dan bulan berikutnya disiapkan di 7 hari terakhir bulan. Untuk hari libur, klik <strong>Liburkan</strong> pada tanggal di tabel,
                maka tanggal itu tidak diaktifkan ulang. Tanggal yang sudah dipesan tidak pernah diubah.
            </p>
            <div class="mt-4 flex flex-wrap items-center justify-between gap-4">
                <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 cursor-pointer">
                    <input type="checkbox" name="jadwal_otomatis" value="1" @checked($guide->jadwal_otomatis)
                           class="rounded border-slate-300 text-brand-orange focus:ring-brand-orange">
                    Aktifkan jadwal otomatis tiap bulan
                </label>
                <button class="px-6 py-3 rounded-xl bg-brand-blue hover:opacity-90 text-white font-bold text-sm shadow">Simpan</button>
            </div>
        </form>

        <div class="mt-8 bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100">
                <h2 class="font-bold text-slate-900">Tanggal aktif yang akan datang</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                        <tr>
                            <th class="text-left px-5 py-3">Tanggal</th>
                            <th class="text-left px-5 py-3">Jam layanan</th>
                            <th class="text-left px-5 py-3">Catatan</th>
                            <th class="text-center px-5 py-3">Status</th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($jadwal as $j)
                            @php
                                $dipesan = in_array($j->tanggal_aktif->toDateString(), $terpesan, true);
                                $libur   = $j->status === 'Tidak Tersedia';
                            @endphp
                            <tr>
                                <td class="px-5 py-3 whitespace-nowrap font-semibold">{{ $j->tanggal_aktif->translatedFormat('D, d M Y') }}</td>
                                <td class="px-5 py-3 whitespace-nowrap">{{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }}</td>
                                <td class="px-5 py-3 text-slate-500">{{ $j->keterangan ?: '-' }}</td>
                                <td class="px-5 py-3 text-center">
                                    <span class="inline-block px-2.5 py-1 rounded-lg text-xs font-bold {{ $dipesan ? 'bg-orange-100 text-orange-700' : ($libur ? 'bg-slate-100 text-slate-600' : 'bg-emerald-50 text-emerald-700') }}">
                                        {{ $dipesan ? 'Dipesan' : ($libur ? 'Libur' : 'Tersedia') }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-right">
                                    @unless($dipesan)
                                        @if ($libur)
                                            @if ($j->tanggal_aktif->gt(today()))
                                                <form method="POST" action="{{ route('guide.jadwal.store') }}">
                                                    @csrf
                                                    <input type="hidden" name="dari" value="{{ $j->tanggal_aktif->toDateString() }}">
                                                    <button class="text-xs font-bold text-emerald-700 hover:underline">Aktifkan lagi</button>
                                                </form>
                                            @endif
                                        @else
                                            <form method="POST" action="{{ route('guide.jadwal.destroy', $j->id_jadwal) }}"
                                                  data-konfirmasi="{{ $guide->jadwal_otomatis ? 'Liburkan tanggal ini? Jadwal otomatis tidak akan mengaktifkannya lagi.' : 'Hapus tanggal ini dari jadwal?' }}" data-judul="{{ $guide->jadwal_otomatis ? 'Liburkan Tanggal' : 'Hapus Tanggal' }}" data-ya="{{ $guide->jadwal_otomatis ? 'Ya, Liburkan' : 'Ya, Hapus' }}" data-warna="merah">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-xs font-bold text-red-600 hover:underline">{{ $guide->jadwal_otomatis ? 'Liburkan' : 'Hapus' }}</button>
                                            </form>
                                        @endif
                                    @endunless
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">Belum ada tanggal aktif. Aktifkan satu bulan di atas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection