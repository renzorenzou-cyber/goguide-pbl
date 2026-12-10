@php
    // Urutan: foto cover paket, lalu foto galeri unggahan admin, lalu foto objek wisata (cadangan)
    $galeri = collect([$paket->foto_url])
        ->merge($paket->galeri->map(fn ($f) => $f->foto_url))
        ->merge($paket->objek->map(fn ($o) => $o->foto_url))
        ->filter()
        ->unique()
        ->values();

    $jumlah = $galeri->count();
    $sisa   = $jumlah - 3;
@endphp

@if ($jumlah === 0)
    <div class="h-64 rounded-2xl bg-gradient-to-br from-sky-300 via-sky-200 to-emerald-200 flex items-center justify-center">
        <i class="fa-solid fa-mountain-sun text-5xl text-white/80"></i>
    </div>
@else
    <div class="grid gap-2 h-64 sm:h-80 {{ $jumlah === 1 ? 'grid-cols-1' : 'grid-cols-3 grid-rows-2' }}">
        @foreach ($galeri->take(3) as $i => $url)
            @php
                if ($jumlah === 1)       { $kelas = ''; }
                elseif ($i === 0)        { $kelas = 'col-span-2 row-span-2'; }   // foto besar di kiri
                elseif ($jumlah === 2)   { $kelas = 'row-span-2'; }              // hanya 2 foto: kanan setinggi penuh
                else                     { $kelas = ''; }                        // dua foto kecil di kanan
            @endphp
            <button type="button" data-galeri="{{ $i }}" class="relative overflow-hidden rounded-xl {{ $kelas }}">
                <img src="{{ $url }}" alt="Foto {{ $paket->nama_paket }} {{ $i + 1 }}"
                     class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                @if ($i === 2 && $sisa > 0)
                    <span class="absolute bottom-2 right-2 px-2.5 py-1 rounded-lg bg-black/60 text-white text-xs font-bold">+{{ $sisa }} foto</span>
                @endif
            </button>
        @endforeach
    </div>

    {{-- Penampil foto layar penuh --}}
    <div id="galeri-lightbox" class="fixed inset-0 z-[60] hidden items-center justify-center bg-black/85 p-4" role="dialog" aria-modal="true">
        <button type="button" id="galeri-tutup" class="absolute top-4 right-5 text-white text-4xl leading-none" aria-label="Tutup">&times;</button>
        <button type="button" id="galeri-prev" class="absolute left-3 text-white text-4xl px-3" aria-label="Sebelumnya">&#8249;</button>
        <img id="galeri-gambar" src="" alt="" class="max-h-[85vh] max-w-full rounded-xl object-contain">
        <button type="button" id="galeri-next" class="absolute right-3 text-white text-4xl px-3" aria-label="Berikutnya">&#8250;</button>
        <span id="galeri-hitung" class="absolute bottom-4 text-white text-sm"></span>
    </div>

    <script>
        (function () {
            var foto   = @json($galeri->all());
            var kotak  = document.getElementById('galeri-lightbox');
            var gambar = document.getElementById('galeri-gambar');
            var hitung = document.getElementById('galeri-hitung');
            var sekarang = 0;

            function tampil(i) {
                sekarang = (i + foto.length) % foto.length;
                gambar.src = foto[sekarang];
                hitung.textContent = (sekarang + 1) + ' / ' + foto.length;
            }
            function buka(i)  { tampil(i); kotak.classList.remove('hidden'); kotak.classList.add('flex'); }
            function tutup()  { kotak.classList.add('hidden'); kotak.classList.remove('flex'); }

            document.querySelectorAll('[data-galeri]').forEach(function (el) {
                el.addEventListener('click', function () { buka(parseInt(el.getAttribute('data-galeri'), 10)); });
            });
            document.getElementById('galeri-tutup').addEventListener('click', tutup);
            document.getElementById('galeri-prev').addEventListener('click', function () { tampil(sekarang - 1); });
            document.getElementById('galeri-next').addEventListener('click', function () { tampil(sekarang + 1); });
            kotak.addEventListener('click', function (e) { if (e.target === kotak) tutup(); });
            document.addEventListener('keydown', function (e) {
                if (kotak.classList.contains('hidden')) return;
                if (e.key === 'Escape')     tutup();
                if (e.key === 'ArrowLeft')  tampil(sekarang - 1);
                if (e.key === 'ArrowRight') tampil(sekarang + 1);
            });
        })();
    </script>
@endif