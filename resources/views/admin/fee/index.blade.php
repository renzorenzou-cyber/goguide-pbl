@extends('layouts.site')

@section('title', 'Rekap Fee Guide - Go Guide')

@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $tabs = ['belum' => 'Belum dibayar', 'sudah' => 'Sudah dibayar'];
@endphp
<section class="py-10 sm:py-14">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-slate-500 hover:text-brand-blue">
            <i class="fa-solid fa-arrow-left mr-1"></i> Dashboard admin
        </a>
          <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Rekap Fee Guide</h1>
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.fee.pdf', array_filter(['status' => $tab, 'guide' => $filterGuide?->id_guide, 'q' => request('q')])) }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-brand-blue hover:bg-brand-darkBlue text-white text-sm font-bold">
            <i class="fa-solid fa-file-pdf"></i> Unduh PDF
        </a>
        <a href="{{ route('admin.bbm.index') }}" class="px-4 py-2 rounded-xl border border-slate-300 bg-white text-sm font-semibold hover:border-brand-orange hover:text-brand-orange">
            Catatan BBM
        </a>
    </div>
</div>
        <p class="text-sm text-slate-500 mt-1">Fee dihitung dari booking yang sudah selesai. Tandai sudah dibayar setelah fee ditransfer ke guide.</p>

        @include('admin.partials.flash')

        {{-- Ringkasan --}}
        <div class="grid sm:grid-cols-2 gap-4 mt-6">
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
                <p class="text-xs text-slate-500">Fee belum dibayar ({{ $ringkas['belum_n'] }} booking)</p>
                <p class="text-2xl font-extrabold text-yellow-500 mt-1">{{ $rp($ringkas['belum_total']) }}</p>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
                <p class="text-xs text-slate-500">Fee sudah dibayar ({{ $ringkas['sudah_n'] }} booking)</p>
                <p class="text-2xl font-extrabold text-green-600 mt-1">{{ $rp($ringkas['sudah_total']) }}</p>
            </div>
        </div>

        {{-- Rekap per guide --}}
        <div class="mt-6 bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100">
                <h2 class="font-bold text-slate-900">Fee belum dibayar per guide</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                        <tr>
                            <th class="text-left px-5 py-3">Guide</th>
                            <th class="text-center px-5 py-3">Tour selesai</th>
                            <th class="text-right px-5 py-3">Total fee</th>
                            <th class="text-center px-5 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($perGuide as $g)
                            <tr>
                                <td class="px-5 py-3 font-semibold">{{ $g->guide?->nama_guide ?? 'Guide #' . $g->id_guide }}</td>
                                <td class="px-5 py-3 text-center">{{ $g->jumlah }}</td>
                                <td class="px-5 py-3 text-right font-semibold whitespace-nowrap">{{ $rp($g->total_fee) }}</td>
                                <td class="px-5 py-3 text-center">
                                    <a href="{{ route('admin.fee.index', ['status' => 'belum', 'guide' => $g->id_guide]) }}"
                                       class="px-3 py-1.5 rounded-lg text-xs font-bold border border-slate-300 hover:border-brand-orange hover:text-brand-orange">Lihat rincian</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-8 text-center text-slate-500">Tidak ada fee yang menunggu dibayar.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Rincian per booking --}}
        <nav class="mt-8 flex flex-wrap gap-2" aria-label="Status fee">
            @foreach ($tabs as $kode => $label)
                <a href="{{ route('admin.fee.index', array_filter(['status' => $kode, 'guide' => $filterGuide?->id_guide])) }}" @if($tab === $kode) aria-current="page" @endif
                   class="px-4 py-2 rounded-xl text-sm font-bold border transition
                          {{ $tab === $kode ? 'bg-brand-blue text-white border-brand-blue' : 'bg-white text-slate-600 border-slate-200 hover:border-brand-orange hover:text-brand-orange' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        <form method="GET" class="mt-4 flex flex-wrap items-center gap-2">
            <input type="hidden" name="status" value="{{ $tab }}">
            @if ($filterGuide) <input type="hidden" name="guide" value="{{ $filterGuide->id_guide }}"> @endif
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari kode booking"
                   class="w-full max-w-sm rounded-xl border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-brand-orange focus:ring-2 focus:ring-brand-orange/20">
            <button class="px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold hover:border-brand-orange hover:text-brand-orange">Cari</button>
            @if ($filterGuide)
                <span class="inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-orange-50 text-brand-orange text-xs font-bold">
                    Guide: {{ $filterGuide->nama_guide }}
                    <a href="{{ route('admin.fee.index', ['status' => $tab]) }}" class="underline">hapus filter</a>
                </span>
            @endif
        </form>

        <div class="mt-4 bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                        <tr>
                            <th class="text-left px-5 py-3">Booking</th>
                            <th class="text-left px-5 py-3">Guide</th>
                            <th class="text-left px-5 py-3">Tanggal tour</th>
                            <th class="text-right px-5 py-3">Total bayar</th>
                            <th class="text-right px-5 py-3">Fee guide</th>
                            <th class="text-left px-5 py-3">{{ $tab === 'sudah' ? 'Dibayar pada' : 'Aksi' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($bookings as $b)
                            <tr class="align-top">
                                <td class="px-5 py-3">
                                    <p class="font-mono text-xs">{{ $b->kode_booking }}</p>
                                    <p class="font-semibold">{{ $b->paket?->nama_paket }}</p>
                                </td>
                                <td class="px-5 py-3">{{ $b->guide?->nama_guide }}</td>
                                <td class="px-5 py-3 whitespace-nowrap">{{ $b->tanggal_booking->format('d M Y') }}</td>
                                <td class="px-5 py-3 text-right whitespace-nowrap">{{ $rp($b->total_bayar) }}</td>
                                <td class="px-5 py-3 text-right whitespace-nowrap font-semibold text-emerald-700">{{ $rp($b->fee_guide) }}</td>
                                <td class="px-5 py-3 whitespace-nowrap">
                                    @if ($tab === 'sudah')
                                        {{ $b->tanggal_bayar_guide?->translatedFormat('d M Y H:i') ?? '-' }}
                                        @if ($b->bukti_bayar_guide)
                                            <a href="{{ route('bukti-fee.show', $b->id_booking) }}" target="_blank" class="block text-[11px] font-bold text-brand-blue underline">Lihat bukti</a>
                                        @endif
                                    @else
    <form method="POST" action="{{ route('admin.fee.pay', $b->id_booking) }}"
      enctype="multipart/form-data"
      class="form-bayar-fee"

      data-nominal="{{ $rp($b->fee_guide) }}"
      data-guide="{{ $b->guide?->nama_guide }}"
      data-kode="{{ $b->kode_booking }}">
    @csrf
    <input type="file" name="bukti" accept=".jpg,.jpeg,.png,.webp,.pdf" required class="block w-44 text-[11px] mb-1.5">
    <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-emerald-600 text-white hover:bg-emerald-700">Tandai dibayar</button>
</form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-10 text-center text-slate-500">Tidak ada data pada tab ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">{{ $bookings->links('admin.partials.pagination') }}</div>
    </div>
</section>
{{-- POP-UP KONFIRMASI PEMBAYARAN FEE --}}
<div id="modal-fee" class="fixed inset-0 z-[100] hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="modal-fee-judul">
    <div id="modal-fee-latar" class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>
    <div class="relative w-full max-w-md bg-white rounded-2xl shadow-2xl px-6 pt-8 pb-6 text-center">
        <div class="mx-auto w-16 h-16 rounded-full bg-orange-50 flex items-center justify-center">
            <div class="w-9 h-9 rounded-full border-2 border-brand-orange text-brand-orange flex items-center justify-center text-lg font-extrabold">?</div>
        </div>
        <h3 id="modal-fee-judul" class="mt-4 text-xl font-extrabold text-slate-900">Konfirmasi Pembayaran Fee</h3>
        <p class="mt-2 text-sm text-slate-600 leading-relaxed">
            Apakah Anda yakin ingin menandai fee sebesar <span id="modal-fee-nominal" class="font-bold text-slate-900"></span>
            sudah dibayar ke <span id="modal-fee-guide" class="font-bold text-slate-900"></span>?
        </p>
        <p class="mt-2 text-xs text-slate-500">
            Aksi ini akan memperbarui status fee untuk Booking <span id="modal-fee-kode" class="font-semibold"></span>.
        </p>
        <div class="mt-6 flex items-center justify-center gap-3">
            <button type="button" id="modal-fee-batal"
                    class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold transition">Batal</button>
            <button type="button" id="modal-fee-ya"
                    class="px-5 py-2.5 rounded-xl bg-brand-darkBlue hover:bg-brand-blue text-white text-sm font-bold transition">Ya, Tandai Dibayar</button>
        </div>
    </div>
</div>

<script>
(function () {
    var modal = document.getElementById('modal-fee');
    if (!modal) return;
    var formAktif = null, tombolAsal = null;

    function teks(id, isi) { document.getElementById(id).textContent = isi || ''; }

    function buka(form) {
        formAktif = form;
        tombolAsal = document.activeElement;
        var baris = form.closest('tr');
        var sel = baris ? baris.querySelectorAll('td') : [];
        // data-* dipakai kalau ada; kalau tidak, ambil dari isi baris tabel
        teks('modal-fee-nominal', form.dataset.nominal || (sel[4] ? sel[4].textContent.trim() : ''));
        teks('modal-fee-guide',   form.dataset.guide   || (sel[1] ? sel[1].textContent.trim() : ''));
        teks('modal-fee-kode',    form.dataset.kode    || (baris && baris.querySelector('.font-mono') ? baris.querySelector('.font-mono').textContent.trim() : ''));
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.getElementById('modal-fee-ya').focus();
    }

    function tutup() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        formAktif = null;
        if (tombolAsal && tombolAsal.focus) tombolAsal.focus();
    }

    // Satu listener di level dokumen (fase capture): jalan lebih dulu dari
    // onsubmit="confirm(...)" lama, jadi popup bawaan browser tidak sempat muncul.
    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!form || !form.action || form.action.indexOf('/bayar') === -1) return;
        e.preventDefault();
        e.stopPropagation();
        buka(form);
    }, true);

    document.getElementById('modal-fee-batal').addEventListener('click', tutup);
    document.getElementById('modal-fee-latar').addEventListener('click', tutup);
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) tutup();
    });

    document.getElementById('modal-fee-ya').addEventListener('click', function () {
        if (!formAktif) return;
        this.disabled = true;
        this.textContent = 'Memproses...';
        formAktif.submit();
    });
})();
</script>
@endsection