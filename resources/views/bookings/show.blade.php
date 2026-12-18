@extends('layouts.site')

@section('title', 'Booking ' . $booking->kode_booking . ' - GoGuide')

@section('content')
@php
    $rp = fn ($n) => 'Rp' . number_format($n, 0, ',', '.');
    $wa = $booking->guide?->no_wa ? preg_replace('/\D/', '', $booking->guide->no_wa) : null;
    if ($wa && str_starts_with($wa, '0')) { $wa = '62' . substr($wa, 1); }
    $langkah = ['belum_bayar' => 'Menunggu bayar', 'sudah_bayar' => 'Verifikasi admin', 'dikonfirmasi' => 'Dikonfirmasi', 'selesai' => 'Selesai'];
    $urutan  = array_keys($langkah);
    $posisi  = array_search($booking->status, $urutan, true);
@endphp

<section class="py-10 sm:py-14">
    <div class="max-w-5xl mx-auto px-4 sm:px-6">

        <a href="{{ route('bookings.index') }}" class="text-sm font-semibold text-slate-500 hover:text-brand-blue">
            <i class="fa-solid fa-arrow-left mr-1"></i> Semua booking saya
        </a>

        <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-xs font-mono text-slate-500">{{ $booking->kode_booking }}</p>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $booking->paket?->nama_paket }}</h1>
            </div>
            @include('partials.badge-status', ['status' => $booking->status])
        </div>

        @if (session('success'))
            <div role="status" class="mt-5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm px-4 py-3">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div role="alert" class="mt-5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm px-4 py-3">{{ session('error') }}</div>
        @endif

        {{-- Tahapan --}}
        @if ($booking->status !== 'dibatalkan')
            <ol class="mt-6 grid grid-cols-4 gap-2" aria-label="Tahapan booking">
                @foreach ($langkah as $kode => $label)
                    @php $i = array_search($kode, $urutan, true); $capai = $posisi !== false && $i <= $posisi; @endphp
                    <li class="text-center">
                        <div class="h-1.5 rounded-full {{ $capai ? 'bg-brand-orange' : 'bg-slate-200' }}"></div>
                        <p class="mt-1.5 text-[11px] font-semibold {{ $capai ? 'text-slate-800' : 'text-slate-400' }}">{{ $label }}</p>
                    </li>
                @endforeach
            </ol>
        @endif

        <div class="mt-6 grid lg:grid-cols-3 gap-6">

            {{-- Kiri: detail --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6">
                    <h2 class="font-bold text-slate-900">Detail tour</h2>
                    <dl class="mt-4 grid sm:grid-cols-2 gap-x-6 gap-y-4 text-sm">
                        <div><dt class="text-xs text-slate-500">Tanggal tour</dt><dd class="font-semibold">{{ $booking->tanggal_booking->translatedFormat('l, d F Y') }}</dd></div>
                        <div><dt class="text-xs text-slate-500">Waktu</dt><dd class="font-semibold">{{ substr($booking->jam_mulai, 0, 5) }} - {{ $estimasiSelesai }} <span class="font-normal text-slate-500">({{ $booking->paket?->durasi }})</span></dd></div>
                        <div><dt class="text-xs text-slate-500">Guide</dt><dd class="font-semibold">{{ $booking->guide?->nama_guide }}</dd></div>
                        <div><dt class="text-xs text-slate-500">Jumlah peserta</dt><dd class="font-semibold">{{ $booking->jumlah_peserta }} orang</dd></div>
                        @if ($booking->catatan)
                            <div class="sm:col-span-2"><dt class="text-xs text-slate-500">Catatan</dt><dd>{{ $booking->catatan }}</dd></div>
                        @endif
                    </dl>

                    @if (in_array($booking->status, ['dikonfirmasi', 'selesai'], true) && $booking->guide)
                        <div class="mt-5 rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-sm">
                            <p class="font-bold text-emerald-800">Kontak guide kamu</p>
                            <p class="mt-1 text-emerald-900">{{ $booking->guide->nama_guide }} @if($booking->guide->no_wa)&middot; {{ $booking->guide->no_wa }}@endif</p>
                            @if ($wa)
                                <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener"
                                   class="inline-block mt-2 px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold">
                                    <i class="fa-brands fa-whatsapp mr-1"></i> Hubungi lewat WhatsApp
                                </a>
                            @endif
                        </div>
                    @endif
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6">
                    <h2 class="font-bold text-slate-900">Rincian biaya</h2>
                    <div class="mt-3 text-sm space-y-1.5">
                        <div class="flex justify-between text-slate-600"><span>{{ $rp($booking->harga_satuan) }} &times; {{ $booking->jumlah_peserta }} peserta</span><span>{{ $rp($booking->total_bayar) }}</span></div>
                        <div class="flex justify-between pt-2 border-t border-slate-100 text-base font-extrabold text-brand-blue"><span>Total bayar</span><span>{{ $rp($booking->total_bayar) }}</span></div>
                    </div>
                    @if ($booking->tanggal_bayar)
                        <p class="mt-3 text-xs text-slate-500">Dibayar {{ $booking->tanggal_bayar->translatedFormat('d M Y H:i') }} &middot; {{ $booking->metode_pembayaran }}</p>
                    @endif
                </div>
            </div>

            {{-- Kanan: panel sesuai status --}}
            <aside class="space-y-4 self-start">

                                @if ($booking->status === 'belum_bayar')
                    @php $qrisGambar = file_exists(public_path('images/qris.png')) ? asset('images/qris.png') : null; @endphp
                    <div class="bg-white rounded-2xl border-2 border-brand-orange p-5">
                        <h2 class="font-bold text-slate-900">Pembayaran QRIS</h2>
                        <p class="mt-1 text-xs text-slate-500">Scan kode QR dengan aplikasi e-wallet atau mobile banking, masukkan nominal sesuai tagihan, lalu isi nominal yang kamu bayarkan di bawah.</p>

                        <div class="mt-3 flex justify-center">
                            @if ($qrisGambar)
                                <img src="{{ $qrisGambar }}" alt="Kode QRIS GoGuide" class="w-52 h-52 object-contain rounded-xl border border-slate-200 bg-white p-2">
                            @else
                                <div class="w-52 h-52 rounded-xl border-2 border-dashed border-slate-300 flex items-center justify-center text-center text-xs text-slate-400 p-4">
                                    Gambar QRIS belum dipasang.<br>Simpan di public/images/qris.png
                                </div>
                            @endif
                        </div>

                        <p class="mt-3 text-xs text-slate-500">Tagihan</p>
                        <p class="text-xl font-extrabold text-brand-blue">{{ $rp($booking->total_bayar) }}</p>
                        <p class="mt-3 text-xs text-slate-500">Batas bayar</p>
                        <p class="text-sm font-semibold">{{ $booking->batas_bayar->translatedFormat('d M Y H:i') }}</p>
                        <p class="text-xs font-bold text-amber-700" id="hitung-mundur" data-batas="{{ $booking->batas_bayar->toIso8601String() }}"></p>

                                                <form method="POST" action="{{ route('bookings.simulate', $booking->id_booking) }}" enctype="multipart/form-data"
                              id="form-bayar" data-tagihan="{{ (int) $booking->total_bayar }}" class="mt-4 space-y-3" novalidate>
                            @csrf
                            <label for="nominal_dibayar" class="text-xs font-semibold text-slate-600">Nominal yang kamu bayarkan (Rp)</label>
                            <input id="nominal_dibayar" name="nominal_dibayar" type="number" inputmode="numeric" min="1" step="1" required
                                   value="{{ old('nominal_dibayar') }}" placeholder="Contoh: {{ $booking->total_bayar }}"
                                   class="block w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-brand-orange focus:ring-2 focus:ring-brand-orange/20">

                            <div id="alert-nominal" class="{{ $errors->has('nominal_dibayar') ? '' : 'hidden' }} rounded-xl border border-red-200 bg-red-50 p-3 text-xs text-red-700">
                                <p class="font-bold"><i class="fa-solid fa-triangle-exclamation mr-1"></i> Nominal tidak sesuai!</p>
                                <p id="alert-nominal-isi" class="mt-0.5">{{ $errors->first('nominal_dibayar') }}</p>
                            </div>

                            <div class="rounded-xl border border-dashed border-blue-300 bg-blue-50/60 p-3">
                                <p class="text-xs font-semibold text-slate-700"><i class="fa-regular fa-image mr-1"></i> Upload bukti pembayaran <span class="text-red-600">*</span></p>
                                <input id="bukti_bayar" name="bukti_bayar" type="file" accept="image/jpeg,image/png,image/webp" class="hidden">

                                <label for="bukti_bayar" id="bukti-kosong"
                                       class="mt-2 flex cursor-pointer items-center justify-center gap-2 rounded-lg border border-blue-200 bg-white px-3 py-3 text-xs font-semibold text-brand-blue hover:bg-blue-50">
                                    <i class="fa-solid fa-cloud-arrow-up"></i> Pilih foto bukti transfer
                                </label>

                                <div id="bukti-terpilih" class="mt-2 hidden items-center gap-3">
                                    <img id="bukti-thumb" alt="Pratinjau bukti transfer" class="h-14 w-14 rounded-lg border border-slate-200 object-cover">
                                    <div class="min-w-0 flex-1">
                                        <p id="bukti-nama" class="truncate text-xs font-semibold text-slate-800"></p>
                                        <p id="bukti-ukuran" class="text-[11px] text-slate-500"></p>
                                        <div class="mt-1 flex items-center gap-2">
                                            <span class="rounded-md bg-emerald-100 px-2 py-0.5 text-[11px] font-semibold text-emerald-700"><i class="fa-solid fa-circle-check mr-1"></i>Terpilih</span>
                                            <label for="bukti_bayar" class="cursor-pointer rounded-md border border-slate-300 bg-white px-2 py-0.5 text-[11px] font-semibold text-slate-600 hover:bg-slate-50">Ganti foto</label>
                                        </div>
                                    </div>
                                </div>

                                <p id="bukti-error" class="mt-2 hidden text-xs text-red-600"></p>
                                @error('bukti_bayar')
                                    <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-2 text-[11px] text-slate-500">Wajib diunggah. JPG, PNG, atau WebP, maksimal 2 MB.</p>
                            </div>

                            <button id="tombol-bayar" type="submit" disabled
                                    class="w-full rounded-xl bg-brand-blue py-3 text-sm font-bold text-white hover:bg-brand-darkBlue disabled:cursor-not-allowed disabled:opacity-50">
                                Saya sudah bayar
                            </button>
                        </form>
                        <p class="mt-2 text-[11px] text-slate-500">Admin akan memeriksa nominal dan pembayaranmu sebelum booking dikonfirmasi.</p>
                    </div>
                @elseif ($booking->status === 'sudah_bayar')
                    <div class="rounded-2xl bg-blue-50 border border-blue-200 p-5 text-sm text-blue-900">
                        <p class="font-bold">Pembayaran tercatat</p>
                        <p class="mt-1">Admin sedang memverifikasi pembayaran kamu. Kamu akan dapat notifikasi setelah booking dikonfirmasi.</p>
                    </div>
                @elseif ($booking->status === 'dikonfirmasi')
                    <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-5 text-sm text-emerald-900">
                        <p class="font-bold">Booking dikonfirmasi</p>
                        <p class="mt-1">Sampai jumpa pada {{ $booking->tanggal_booking->translatedFormat('d F Y') }}, pukul {{ substr($booking->jam_mulai, 0, 5) }}.</p>
                    </div>
                @elseif ($booking->status === 'selesai')
                    <div class="rounded-2xl bg-slate-100 border border-slate-200 p-5 text-sm text-slate-700">
                        <p class="font-bold">Tour selesai</p>
                        <p class="mt-1">Terima kasih sudah memakai Go Guide.</p>
                        @include('partials.ulasan-booking')
                    </div>
                @elseif ($booking->status === 'dibatalkan')
                    <div class="rounded-2xl bg-red-50 border border-red-200 p-5 text-sm text-red-900">
                        <p class="font-bold">Booking dibatalkan</p>
                        <p class="mt-1">{{ $booking->alasan_batal ?: 'Tidak ada alasan tercatat.' }}</p>
                    </div>
                @endif

                {{-- Pembatalan --}}
                @if ($bisaBatal)
                    <details class="bg-white rounded-2xl border border-slate-200 p-5">
                        <summary class="cursor-pointer text-sm font-bold text-red-700">Batalkan booking</summary>
                        <p class="mt-3 text-sm text-slate-600">
                            @if ($persenRefund === null)
                                Booking belum dibayar, jadi pembatalan <strong>tanpa biaya</strong>.
                            @elseif ($persenRefund === 0)
                                Sesuai S&amp;K, pembatalan pada waktu ini <strong>tidak mendapat pengembalian dana</strong>.
                            @else
                                Sesuai S&amp;K, kamu mendapat pengembalian dana <strong>{{ $persenRefund }}%</strong>
                                ({{ $rp($booking->total_bayar * $persenRefund / 100) }}), diproses manual oleh admin.
                            @endif
                        </p>
                        <form method="POST" action="{{ route('bookings.cancel', $booking->id_booking) }}" class="mt-3"
                              data-konfirmasi="Booking yang dibatalkan tidak bisa dikembalikan. Yakin ingin membatalkan?" data-judul="Batalkan Booking" data-ya="Ya, Batalkan" data-warna="merah">
                            @csrf
                            <label for="alasan" class="text-xs font-semibold text-slate-700">Alasan (opsional)</label>
                            <input id="alasan" name="alasan" maxlength="120"
                                   class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm outline-none focus:border-brand-orange focus:ring-2 focus:ring-brand-orange/20">
                            <button class="mt-3 w-full py-2.5 rounded-xl border border-red-300 text-red-700 hover:bg-red-50 text-sm font-bold">Ya, batalkan booking</button>
                        </form>
                    </details>
                @endif
            </aside>
        </div>
    </div>
</section>

<script>
    (function () {
        const salin = document.getElementById('salin-va');
        if (salin) {
            salin.addEventListener('click', function () {
                const teks = document.getElementById('kode-va').textContent.trim();
                navigator.clipboard?.writeText(teks).then(() => {
                    salin.textContent = 'Tersalin';
                    setTimeout(() => salin.textContent = 'Salin', 1500);
                });
            });
        }

                // Validasi nominal + bukti transfer sebelum tombol bayar aktif
        const formBayar = document.getElementById('form-bayar');
        if (formBayar) {
            const tagihan = Number(formBayar.dataset.tagihan);
            const inputNominal = document.getElementById('nominal_dibayar');
            const inputBukti = document.getElementById('bukti_bayar');
            const tombol = document.getElementById('tombol-bayar');
            const alertBox = document.getElementById('alert-nominal');
            const alertIsi = document.getElementById('alert-nominal-isi');
            const buktiKosong = document.getElementById('bukti-kosong');
            const buktiTerpilih = document.getElementById('bukti-terpilih');
            const buktiError = document.getElementById('bukti-error');
            const rp = (n) => 'Rp' + Number(n).toLocaleString('id-ID');
            const MAKS = 2 * 1024 * 1024;

            const cek = () => {
                const raw = inputNominal.value.trim();
                const nominal = raw === '' ? null : Number(raw);
                const sama = nominal === tagihan;

                if (nominal !== null && !sama) {
                    const selisih = tagihan - nominal;
                    alertIsi.textContent = 'Tagihan Anda adalah ' + rp(tagihan) + '. ' + (selisih > 0 ? 'Kurang ' : 'Lebih ') + rp(Math.abs(selisih)) + '.';
                    alertBox.classList.remove('hidden');
                } else {
                    alertBox.classList.add('hidden');
                }

                tombol.disabled = !(sama && inputBukti.files.length === 1);
            };

            inputNominal.addEventListener('input', cek);

            inputBukti.addEventListener('change', () => {
                buktiError.classList.add('hidden');
                const f = inputBukti.files[0];

                if (!f) {
                    buktiTerpilih.classList.add('hidden'); buktiTerpilih.classList.remove('flex');
                    buktiKosong.classList.remove('hidden');
                    return cek();
                }
                if (!['image/jpeg', 'image/png', 'image/webp'].includes(f.type) || f.size > MAKS) {
                    buktiError.textContent = f.size > MAKS ? 'Ukuran foto maksimal 2 MB.' : 'Format harus JPG, PNG, atau WebP.';
                    buktiError.classList.remove('hidden');
                    inputBukti.value = '';
                    buktiTerpilih.classList.add('hidden'); buktiTerpilih.classList.remove('flex');
                    buktiKosong.classList.remove('hidden');
                    return cek();
                }

                document.getElementById('bukti-thumb').src = URL.createObjectURL(f);
                document.getElementById('bukti-nama').textContent = f.name;
                document.getElementById('bukti-ukuran').textContent = '(' + (f.size / 1048576).toFixed(1) + ' MB)';
                buktiKosong.classList.add('hidden');
                buktiTerpilih.classList.remove('hidden'); buktiTerpilih.classList.add('flex');
                cek();
            });

            formBayar.addEventListener('submit', (e) => { if (tombol.disabled) e.preventDefault(); });
            cek();
        }

        const el = document.getElementById('hitung-mundur');
        if (el) {
            const batas = new Date(el.dataset.batas).getTime();
            const tick = () => {
                const sisa = batas - Date.now();
                if (sisa <= 0) { el.textContent = 'Waktu pembayaran habis'; setTimeout(() => location.reload(), 1200); return; }
                const j = Math.floor(sisa / 3600000), m = Math.floor(sisa % 3600000 / 60000), d = Math.floor(sisa % 60000 / 1000);
                el.textContent = 'Sisa waktu ' + j + ' jam ' + m + ' menit ' + d + ' detik';
                setTimeout(tick, 1000);
            };
            tick();
        }
    })();
</script>
@endsection