{{--
    Form rating: bintang untuk guide + bintang untuk wisata + komentar.
    Dipakai di halaman detail booking dan halaman "Ulasan Saya".
    Variabel: $booking (wajib), $dari (opsional, 'ulasan' = setelah kirim kembali ke daftar Ulasan Saya)
--}}
@php
    $penilaian = [
        ['name' => 'rating',       'judul' => 'Rating guide', 'tanya' => 'Bagaimana pelayanan guide-nya?'],
        ['name' => 'rating_paket', 'judul' => 'Rating wisata', 'tanya' => 'Bagaimana paket wisatanya (tempat dan rutenya)?'],
    ];
@endphp
<form method="POST" action="{{ route('bookings.ulasan', $booking->id_booking) }}">
    @csrf
    @if (($dari ?? null) === 'ulasan')
        <input type="hidden" name="dari" value="ulasan">
    @endif

    {{-- Bintang: urutan DOM 5 ke 1 dengan flex-row-reverse supaya tampil 1 ke 5 dan bintang di kiri ikut menyala --}}
    @foreach ($penilaian as $p)
        <fieldset class="{{ $loop->first ? '' : 'mt-5' }}">
            <legend class="text-sm font-semibold text-slate-700">{{ $p['judul'] }}</legend>
            <p class="text-xs text-slate-400">{{ $p['tanya'] }}</p>
            <div class="mt-1 flex flex-row-reverse justify-end">
                @foreach ([5, 4, 3, 2, 1] as $n)
                    <input id="bintang_{{ $p['name'] }}_{{ $booking->id_booking }}_{{ $n }}" type="radio" name="{{ $p['name'] }}" value="{{ $n }}" class="peer sr-only" @checked((int) old($p['name']) === $n) required>
                    <label for="bintang_{{ $p['name'] }}_{{ $booking->id_booking }}_{{ $n }}" title="{{ $n }} bintang"
                           class="cursor-pointer px-0.5 text-4xl leading-none text-slate-300 hover:text-amber-300 peer-checked:text-amber-400">
                        <span class="sr-only">{{ $n }} bintang</span><span aria-hidden="true">&#9733;</span>
                    </label>
                @endforeach
            </div>
            @error($p['name'])<p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>@enderror
        </fieldset>
    @endforeach

    <div class="mt-5">
        <label for="komentar{{ $booking->id_booking }}" class="text-sm font-semibold text-slate-700">Komentar (opsional)</label>
        <textarea id="komentar{{ $booking->id_booking }}" name="komentar" rows="3" maxlength="500"
                  class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-brand-orange focus:ring-2 focus:ring-brand-orange/20"
                  placeholder="Ceritakan pengalamanmu bersama guide dan wisatanya.">{{ old('komentar') }}</textarea>
        @error('komentar')<p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>@enderror
    </div>

    <button class="mt-4 px-5 py-2.5 rounded-xl bg-brand-orange hover:bg-orange-600 text-white text-sm font-bold shadow">Kirim ulasan</button>
</form>