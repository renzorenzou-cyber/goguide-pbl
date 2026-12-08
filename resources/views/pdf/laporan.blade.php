<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Tour</title>
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #1e293b; }
    h1 { font-size: 16px; margin: 0; color: #133961; }
    h2 { font-size: 11px; margin: 14px 0 5px; color: #133961; }
    .muted { color: #64748b; }
    .kop { border-bottom: 3px solid #f26522; padding-bottom: 8px; margin-bottom: 10px; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #133961; color: #fff; text-align: left; padding: 5px; }
    td { padding: 4px 5px; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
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
    <h1>GoGuide - Laporan Tour</h1>
    <div class="muted">
        Periode {{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }} sampai {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }}
        @if($filterGuide) &middot; Guide: {{ $filterGuide->nama_guide }} @endif
        &middot; hanya tour selesai &middot; dicetak {{ now()->format('d/m/Y H:i') }}
    </div>
</div>

<h2>Ringkasan</h2>
<table>
    <tbody>
        <tr><td>Tour selesai</td><td class="r">{{ $ringkas['tour'] }} tour, {{ $ringkas['peserta'] }} peserta</td></tr>
        <tr><td>Pemasukan (dibayar wisatawan)</td><td class="r">{{ $rp($ringkas['total']) }}</td></tr>
        <tr><td>Fee guide</td><td class="r">{{ $rp($ringkas['fee']) }} (belum dibayar {{ $rp($ringkas['fee_belum']) }})</td></tr>
        <tr><td>Biaya BBM</td><td class="r">{{ $rp($ringkas['bbm']) }}</td></tr>
        <tr><td><strong>Sisa untuk pengelola</strong></td><td class="r"><strong>{{ $rp($ringkas['sisa']) }}</strong></td></tr>
    </tbody>
</table>

<h2>Laporan per guide</h2>
<table>
    <thead>
        <tr>
            <th>Guide</th><th class="c">Tour</th><th class="c">Peserta</th>
            <th class="r">Pemasukan</th><th class="r">Fee guide</th><th class="r">Fee belum dibayar</th>
            <th class="r">BBM</th><th class="r">Sisa</th>
        </tr>
    </thead>
    <tbody>
        @forelse($perGuide as $g)
            <tr>
                <td>{{ $g['nama'] }}</td>
                <td class="c">{{ $g['tour'] }}</td>
                <td class="c">{{ $g['peserta'] }}</td>
                <td class="r">{{ $rp($g['total']) }}</td>
                <td class="r">{{ $rp($g['fee']) }}</td>
                <td class="r">{{ $rp($g['fee_belum']) }}</td>
                <td class="r">{{ $rp($g['bbm']) }}</td>
                <td class="r">{{ $rp($g['sisa']) }}</td>
            </tr>
        @empty
            <tr><td colspan="8" class="c muted">Tidak ada data.</td></tr>
        @endforelse
    </tbody>
</table>

<h2>Laporan perjalanan (per tanggal)</h2>
<table>
    <thead>
        <tr>
            <th>No</th><th>Tanggal</th><th>Kode</th><th>Paket</th><th>Guide</th><th>Wisatawan</th>
            <th class="c">Peserta</th><th class="r">Total bayar</th><th class="r">Fee guide</th>
            <th>Status fee</th><th class="r">BBM</th><th class="r">Sisa</th>
        </tr>
    </thead>
    <tbody>
        @forelse($rows as $i => $r)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $r['tanggal'] }}</td>
                <td>{{ $r['kode'] }}</td>
                <td>{{ $r['paket'] }}</td>
                <td>{{ $r['guide'] }}</td>
                <td>{{ $r['wisatawan'] }}</td>
                <td class="c">{{ $r['peserta'] }}</td>
                <td class="r">{{ $rp($r['total']) }}</td>
                <td class="r">{{ $rp($r['fee']) }}</td>
                <td>{{ $r['fee_status'] }}</td>
                <td class="r">{{ $rp($r['bbm']) }}</td>
                <td class="r">{{ $rp($r['sisa']) }}</td>
            </tr>
        @empty
            <tr><td colspan="12" class="c muted">Tidak ada data.</td></tr>
        @endforelse
    </tbody>
    @if($rows->isNotEmpty())
        <tfoot>
            <tr>
                <td colspan="7" class="r">Total</td>
                <td class="r">{{ $rp($ringkas['total']) }}</td>
                <td class="r">{{ $rp($ringkas['fee']) }}</td>
                <td></td>
                <td class="r">{{ $rp($ringkas['bbm']) }}</td>
                <td class="r">{{ $rp($ringkas['sisa']) }}</td>
            </tr>
        </tfoot>
    @endif
</table>
</body>
</html>