<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Rekap Fee Guide</title>
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1e293b; }
    h1 { font-size: 17px; margin: 0; color: #133961; }
    h2 { font-size: 12px; margin: 16px 0 6px; color: #133961; }
    .muted { color: #64748b; }
    .kop { border-bottom: 3px solid #f26522; padding-bottom: 8px; margin-bottom: 12px; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #133961; color: #fff; text-align: left; padding: 6px; }
    td { padding: 5px 6px; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
    .r { text-align: right; }
    .c { text-align: center; }
    tfoot td { font-weight: bold; border-top: 2px solid #133961; border-bottom: 0; }
</style>
</head>
<body>
@php
    $rp = fn ($n) => 'Rp' . number_format($n, 0, ',', '.');
@endphp

<div class="kop">
    <h1>GoGuide - Rekap Fee Guide</h1>
    <div class="muted">
        Status: {{ $tab === 'sudah' ? 'Sudah dibayar' : 'Belum dibayar' }}
        @if($filterGuide) &middot; Guide: {{ $filterGuide->nama_guide }} @endif
        &middot; dicetak {{ now()->format('d/m/Y H:i') }}
    </div>
</div>

<h2>Ringkasan per guide</h2>
<table>
    <thead>
        <tr><th>Guide</th><th class="c">Tour selesai</th><th class="r">Total fee</th></tr>
    </thead>
    <tbody>
        @forelse($perGuide as $g)
            <tr>
                <td>{{ $g['nama'] }}</td>
                <td class="c">{{ $g['jumlah'] }}</td>
                <td class="r">{{ $rp($g['total']) }}</td>
            </tr>
        @empty
            <tr><td colspan="3" class="c muted">Tidak ada data.</td></tr>
        @endforelse
    </tbody>
    @if($perGuide->isNotEmpty())
        <tfoot>
            <tr><td colspan="2" class="r">Total</td><td class="r">{{ $rp($totalFee) }}</td></tr>
        </tfoot>
    @endif
</table>

<h2>Rincian per booking</h2>
<table>
    <thead>
        <tr>
            <th>No</th><th>Kode</th><th>Paket</th><th>Guide</th><th>Tanggal tour</th>
            <th class="r">Total bayar</th><th class="r">Fee guide</th>
            @if($tab === 'sudah') <th>Dibayar pada</th> @endif
        </tr>
    </thead>
    <tbody>
        @forelse($bookings as $i => $b)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $b->kode_booking }}</td>
                <td>{{ $b->paket?->nama_paket ?? '-' }}</td>
                <td>{{ $b->guide?->nama_guide ?? '-' }}</td>
                <td>{{ $b->tanggal_booking->format('d/m/Y') }}</td>
                <td class="r">{{ $rp($b->total_bayar) }}</td>
                <td class="r">{{ $rp($b->fee_guide) }}</td>
                @if($tab === 'sudah') <td>{{ $b->tanggal_bayar_guide?->format('d/m/Y H:i') ?? '-' }}</td> @endif
            </tr>
        @empty
            <tr><td colspan="{{ $tab === 'sudah' ? 8 : 7 }}" class="c muted">Tidak ada data.</td></tr>
        @endforelse
    </tbody>
</table>
</body>
</html>