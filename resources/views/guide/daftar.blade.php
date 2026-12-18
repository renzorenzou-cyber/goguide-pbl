@extends('layouts.site')

@section('title', 'Daftar sebagai Guide - Go Guide')

@section('content')
@php
    $in  = 'mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-brand-orange focus:ring-2 focus:ring-brand-orange/20';
    $lbl = 'text-sm font-semibold text-slate-700';

    // Satu pesan per kolom (kunci seperti bahasa.0 digabung ke bahasa)
    $ringkas = [];
    foreach ($errors->toArray() as $k => $pesan) {
        $dasar = explode('.', $k)[0];
        $ringkas[$dasar] = $ringkas[$dasar] ?? $pesan[0];
    }

    // [id elemen, nama yang tampil di ringkasan]
    $peta = [
        'nama_guide'        => ['nama_guide', 'Nama lengkap'],
        'email'             => ['email', 'Email'],
        'no_wa'             => ['no_wa', 'Nomor WhatsApp'],
        'alamat'            => ['alamat', 'Alamat'],
        'foto'              => ['foto', 'Foto profil'],
        'bio_singkat'       => ['bio_singkat', 'Bio singkat'],
        'bio_lengkap'       => ['bio_lengkap', 'Biografi lengkap'],
        'pengalaman_tahun'  => ['pengalaman_tahun', 'Lama pengalaman'],
        'sertifikat_file'   => ['sertifikat_file', 'Sertifikat'],
        'pengalaman_uraian' => ['pengalaman_uraian', 'Pengalaman'],
        'bahasa'            => ['blok-bahasa', 'Bahasa'],
        'setuju'            => ['setuju', 'Persetujuan'],
    ];

    // Pesan di bawah kolom + tanda merah
    $fe  = fn ($f) => '<p data-err="' . $f . '" class="mt-1 text-xs font-semibold text-red-600' . (isset($ringkas[$f]) ? '' : ' hidden') . '">' . e($ringkas[$f] ?? '') . '</p>';
    $inv = fn ($f) => isset($ringkas[$f]) ? 'aria-invalid="true"' : '';
@endphp

<style>
    [aria-invalid="true"] { border-color: #ef4444 !important; background-color: #fef2f2; }
    #blok-bahasa[aria-invalid="true"] { border-color: #ef4444 !important; }
</style>

<section class="py-10 sm:py-14">
    <div class="max-w-3xl mx-auto px-4 sm:px-6">
        <a href="{{ route('home') }}#daftar-guide" class="text-sm font-semibold text-slate-500 hover:text-brand-blue">
            <i class="fa-solid fa-arrow-left mr-1"></i> Beranda
        </a>
        <h1 class="mt-3 text-2xl sm:text-3xl font-extrabold text-slate-900">Daftar sebagai Guide</h1>
        <p class="text-sm text-slate-500 mt-1">Isi datamu dengan lengkap. Admin akan memeriksa, dan akun login dikirim ke email setelah disetujui.</p>

        @if (session('berhasil'))
            <div role="status" class="mt-6 rounded-2xl bg-emerald-50 border border-emerald-200 p-5 text-emerald-900">
                <p class="font-bold"><i class="fa-solid fa-circle-check mr-1"></i> Pendaftaran terkirim</p>
                <p class="text-sm mt-1">{{ session('berhasil') }}</p>
                <a href="{{ route('home') }}" class="inline-block mt-3 text-sm font-bold text-emerald-800 underline">Kembali ke beranda</a>
            </div>
        @else
            {{-- Ringkasan error: diisi server saat halaman dimuat, diperbarui JS saat mengisi --}}
            <div id="ringkasan-error" role="alert" tabindex="-1"
                 class="{{ $errors->any() ? '' : 'hidden' }} scroll-mt-28 mt-6 rounded-xl bg-red-50 border border-red-300 text-red-800 text-sm px-4 py-4 outline-none">
                <p id="ringkasan-judul" class="font-bold">
                    <i class="fa-solid fa-triangle-exclamation mr-1"></i>
                    Ada {{ count($ringkas) }} isian yang perlu diperbaiki
                </p>
                <p class="text-xs mt-0.5">Klik nama isian di bawah untuk langsung ke kolom yang salah.</p>
                <ul id="ringkasan-daftar" class="mt-2 space-y-1 list-disc pl-5">
                    @foreach ($ringkas as $k => $pesan)
                        @if (isset($peta[$k]))
                            <li data-k="{{ $k }}"><a href="#{{ $peta[$k][0] }}" data-fokus="{{ $k }}" class="font-bold underline">{{ $peta[$k][1] }}</a>: {{ $pesan }}</li>
                        @endif
                    @endforeach
                </ul>
                <p id="catatan-file" class="{{ $errors->any() ? '' : 'hidden' }} mt-3 text-xs bg-white/70 border border-red-200 rounded-lg px-3 py-2">
                    <i class="fa-solid fa-circle-info mr-1"></i>
                    Catatan: file yang diunggah tidak tersimpan setelah halaman dimuat ulang. Pilih ulang file biografi, sertifikat, dan foto sebelum mengirim lagi.
                </p>
            </div>

            <form id="form-daftar-guide" method="POST" action="{{ route('guide.daftar.store') }}" enctype="multipart/form-data" novalidate
                  class="mt-6 bg-white rounded-2xl border border-slate-200 p-5 sm:p-7 space-y-6">
                @csrf

                <div>
                    <h2 class="font-bold text-slate-900">Data diri</h2>
                    <div class="mt-3 grid sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2 scroll-mt-28">
                            <label for="nama_guide" class="{{ $lbl }}">Nama lengkap</label>
                            <input id="nama_guide" name="nama_guide" required class="{{ $in }}" value="{{ old('nama_guide') }}" {!! $inv('nama_guide') !!}>
                            {!! $fe('nama_guide') !!}
                        </div>
                        <div>
                            <label for="email" class="{{ $lbl }}">Email</label>
                            <input id="email" name="email" type="email" required class="{{ $in }}" value="{{ old('email') }}" placeholder="nama@email.com" {!! $inv('email') !!}>
                            <p class="mt-1 text-xs text-slate-500">Akun login dikirim ke email ini.</p>
                            {!! $fe('email') !!}
                        </div>
                        <div>
                            <label for="no_wa" class="{{ $lbl }}">Nomor WhatsApp</label>
                            <input id="no_wa" name="no_wa" required inputmode="tel" class="{{ $in }}" value="{{ old('no_wa') }}" placeholder="08xxxxxxxxxx" {!! $inv('no_wa') !!}>
                            <p class="mt-1 text-xs text-slate-500">Admin akan menghubungi nomor ini untuk konfirmasi.</p>
                            {!! $fe('no_wa') !!}
                        </div>
                        <div class="sm:col-span-2">
                            <label for="alamat" class="{{ $lbl }}">Alamat</label>
                            <input id="alamat" name="alamat" required class="{{ $in }}" value="{{ old('alamat') }}" {!! $inv('alamat') !!}>
                            {!! $fe('alamat') !!}
                        </div>
                        <div class="sm:col-span-2">
                            <label for="foto" class="{{ $lbl }}">Foto profil (opsional)</label>
                            <input id="foto" name="foto" type="file" accept="image/*" class="mt-1 block w-full text-sm" {!! $inv('foto') !!}>
                            <p class="mt-1 text-xs text-slate-500">JPG, PNG, atau WebP, maksimal 2 MB.</p>
                            {!! $fe('foto') !!}
                        </div>
                    </div>
                </div>

                <div>
                    <h2 class="font-bold text-slate-900">Profil dan pengalaman</h2>
                    <div class="mt-3 space-y-4">
                        <div>
                            <label for="bio_singkat" class="{{ $lbl }}">Bio singkat</label>
                            <textarea id="bio_singkat" name="bio_singkat" rows="3" maxlength="500" required class="{{ $in }}" {!! $inv('bio_singkat') !!}
                                      placeholder="Ringkasan dirimu, tampil di kartu profil guide.">{{ old('bio_singkat') }}</textarea>
                            {!! $fe('bio_singkat') !!}
                        </div>
                        <div>
                            <label for="bio_lengkap" class="{{ $lbl }}">Biografi lengkap (PDF atau Word)</label>
                            <input id="bio_lengkap" name="bio_lengkap" type="file" required accept=".pdf,.doc,.docx" class="mt-1 block w-full text-sm" {!! $inv('bio_lengkap') !!}>
                            <p class="mt-1 text-xs text-slate-500">Format PDF, DOC, atau DOCX. Maksimal 2 MB. Hanya dilihat admin saat verifikasi.</p>
                            {!! $fe('bio_lengkap') !!}
                        </div>
                        <div class="grid sm:grid-cols-3 gap-4">
                            <div>
                                <label for="pengalaman_tahun" class="{{ $lbl }}">Lama pengalaman (tahun)</label>
                                <input id="pengalaman_tahun" name="pengalaman_tahun" type="number" min="0" max="60" required class="{{ $in }}" value="{{ old('pengalaman_tahun') }}" {!! $inv('pengalaman_tahun') !!}>
                                {!! $fe('pengalaman_tahun') !!}
                            </div>
                            <div class="sm:col-span-2">
                                <label for="sertifikat_file" class="{{ $lbl }}">Sertifikat pemandu wisata (opsional)</label>
                                <input id="sertifikat_file" name="sertifikat_file" type="file" accept=".jpg,.jpeg,.png,.webp,.pdf" class="mt-1 block w-full text-sm" {!! $inv('sertifikat_file') !!}>
                                <p class="mt-1 text-xs text-slate-500">Foto atau scan sertifikat (JPG, PNG, WebP, atau PDF), maksimal 2 MB. Hanya dilihat admin saat verifikasi.</p>
                                {!! $fe('sertifikat_file') !!}
                            </div>
                        </div>
                        <div>
                            <label for="pengalaman_uraian" class="{{ $lbl }}">Ceritakan pengalamanmu</label>
                            <textarea id="pengalaman_uraian" name="pengalaman_uraian" rows="4" maxlength="2000" required class="{{ $in }}" {!! $inv('pengalaman_uraian') !!}
                                      placeholder="Daerah yang kamu kuasai, jenis wisata yang pernah dipandu, dll.">{{ old('pengalaman_uraian') }}</textarea>
                            {!! $fe('pengalaman_uraian') !!}
                        </div>
                    </div>
                </div>

                <div>
                    <h2 class="font-bold text-slate-900">Bahasa yang dikuasai</h2>
                    <p class="text-xs text-slate-500">Centang bahasa lalu pilih tingkat kemampuannya. Minimal satu bahasa.</p>
                    <div id="blok-bahasa" tabindex="-1" class="scroll-mt-28 mt-3 rounded-xl border border-slate-200 divide-y divide-slate-100" {!! $inv('bahasa') !!}>
                        @foreach ($bahasas as $b)
                            @php $dipilih = in_array($b->id_bahasa, (array) old('bahasa', [])); @endphp
                            <div class="flex flex-wrap items-center gap-3 px-3 py-2.5">
                                <label class="flex items-center gap-2 flex-1 min-w-0 cursor-pointer">
                                    <input type="checkbox" name="bahasa[]" value="{{ $b->id_bahasa }}" @checked($dipilih) class="rounded border-slate-300 text-brand-orange focus:ring-brand-orange">
                                    <span class="text-sm font-semibold">{{ $b->nama_bahasa }}</span>
                                </label>
                                <select name="tingkat[{{ $b->id_bahasa }}]" aria-label="Tingkat {{ $b->nama_bahasa }}" class="rounded-lg border border-slate-300 px-2 py-1 text-sm">
                                    @foreach ($tingkat as $t)
                                        <option value="{{ $t }}" @selected(old("tingkat.{$b->id_bahasa}", 'Menengah') === $t)>{{ $t }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endforeach
                    </div>
                    {!! $fe('bahasa') !!}
                </div>

                {{-- Syarat dan info singkat --}}
                <div id="syarat-guide" class="scroll-mt-28 rounded-xl border border-slate-200 bg-slate-50 p-4 sm:p-5">
                    <h2 class="flex items-center gap-2 text-sm font-bold text-slate-900">
                        <i class="fa-solid fa-circle-info text-slate-500"></i> Syarat &amp; Info Singkat
                    </h2>
                    <div class="mt-3 grid sm:grid-cols-2 gap-x-6 gap-y-4 text-xs text-slate-600">
                        <div>
                            <p class="flex items-center gap-1.5 text-[13px] font-bold text-slate-800">
                                <i class="fa-regular fa-circle-check text-brand-orange"></i> Syarat
                            </p>
                            <ul class="mt-2 list-disc pl-5 space-y-1.5">
                                <li>Data diri lengkap: nama, alamat, email, dan WhatsApp aktif.</li>
                                <li>Email belum pernah dipakai untuk akun lain.</li>
                                <li>Bio singkat dan biografi lengkap (PDF atau Word, maksimal 2 MB).</li>
                                <li>Pengalaman minimal {{ config('goguide.min_pengalaman_tahun') }} tahun, atau melampirkan sertifikat pemandu.</li>
                                <li>Menguasai minimal satu bahasa tingkat Menengah ke atas.</li>
                            </ul>
                        </div>
                        <div>
                            <p class="flex items-center gap-1.5 text-[13px] font-bold text-slate-800">
                                <i class="fa-solid fa-circle-info text-brand-orange"></i> Info Singkat
                            </p>
                            <ul class="mt-2 list-disc pl-5 space-y-1.5">
                                <li>Admin memeriksa pendaftaran, lalu akun login dikirim ke email.</li>
                                <li>Setelah disetujui, pilih paket yang kamu tangani dan isi jadwal layanan.</li>
                                <li>Fee dihitung dari persentase harga paket (bawaan 70%) dan dibayar admin setelah tour selesai.</li>
                                <li>Fee sudah mencakup: {{ implode(', ', config('goguide.komponen_fee', [])) }}.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Persetujuan --}}
                <div>
                    <label class="flex items-start gap-2.5 text-sm text-slate-700 cursor-pointer">
                        <input type="checkbox" id="setuju" name="setuju" value="1" required @checked(old('setuju')) {!! $inv('setuju') !!}
                               class="mt-0.5 rounded border-slate-300 text-brand-orange focus:ring-brand-orange">
                        <span>
                            Saya menyatakan data yang diisi benar serta menyetujui
                            <a href="#syarat-guide" class="font-semibold text-brand-orange underline">syarat, ketentuan, dan alur kerja</a>
                            pemandu di GoGuide.
                        </span>
                    </label>
                    {!! $fe('setuju') !!}
                </div>

                <div class="flex justify-end pt-4 border-t border-slate-100">
                    <button id="btn-kirim-daftar" type="submit" class="px-6 py-3 rounded-full bg-brand-orange hover:bg-orange-600 text-white font-bold text-sm shadow">Kirim Pendaftaran</button>
                </div>
            </form>

            <script>
            (function () {
                var form = document.getElementById('form-daftar-guide');
                if (!form) return;
                var box = document.getElementById('ringkasan-error');
                var judul = document.getElementById('ringkasan-judul');
                var daftar = document.getElementById('ringkasan-daftar');
                var catatan = document.getElementById('catatan-file');
                var MAKS = 2 * 1024 * 1024;

                var label = {
                    nama_guide: 'Nama lengkap', email: 'Email', no_wa: 'Nomor WhatsApp', alamat: 'Alamat', foto: 'Foto profil',
                    bio_singkat: 'Bio singkat', bio_lengkap: 'Biografi lengkap', pengalaman_tahun: 'Lama pengalaman',
                    sertifikat_file: 'Sertifikat', pengalaman_uraian: 'Pengalaman', bahasa: 'Bahasa', setuju: 'Persetujuan'
                };
                var urutan = ['nama_guide', 'email', 'no_wa', 'alamat', 'foto', 'bio_singkat', 'bio_lengkap', 'pengalaman_tahun', 'sertifikat_file', 'pengalaman_uraian', 'bahasa', 'setuju'];
                var idDari = { bahasa: 'blok-bahasa' };
                var aktif = {};           // kolom yang sedang salah: { kunci: pesan }
                var disentuh = false;     // true setelah pengguna berinteraksi (file lama sudah tidak relevan)

                function el(k) { return document.getElementById(idDari[k] || k); }
                function nilai(k) { return (form.elements[k].value || '').trim(); }
                function ekstensi(nama) { var i = nama.lastIndexOf('.'); return i < 0 ? '' : nama.slice(i + 1).toLowerCase(); }
                function mb(b) { return (b / 1024 / 1024).toFixed(1).replace('.', ','); }

                function cekFile(k, wajib, ekst, namaFormat) {
                    var f = form.elements[k].files[0];
                    if (!f) return wajib ? 'Unggah ' + label[k].toLowerCase() + ' (' + namaFormat + ').' : '';
                    if (ekst.indexOf(ekstensi(f.name)) < 0) return 'Format file "' + f.name + '" tidak sesuai. Gunakan ' + namaFormat + '.';
                    if (f.size > MAKS) return 'Ukuran file ' + mb(f.size) + ' MB terlalu besar. Maksimal 2 MB.';
                    return '';
                }

                var aturan = {
                    nama_guide: function () { return nilai('nama_guide') ? '' : 'Nama lengkap wajib diisi.'; },
                    email: function () {
                        var v = nilai('email');
                        if (!v) return 'Email wajib diisi.';
                        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) ? '' : 'Format email belum benar. Contoh: nama@email.com';
                    },
                    no_wa: function () {
                        var v = nilai('no_wa');
                        if (!v) return 'Nomor WhatsApp wajib diisi.';
                        return /^[0-9+\-\s]{8,20}$/.test(v) ? '' : 'Nomor WhatsApp hanya boleh berisi angka, spasi, tanda + atau -, sepanjang 8 sampai 20 karakter.';
                    },
                    alamat: function () { return nilai('alamat') ? '' : 'Alamat wajib diisi.'; },
                    foto: function () { return cekFile('foto', false, ['jpg', 'jpeg', 'png', 'webp'], 'JPG, PNG, atau WebP'); },
                    bio_singkat: function () {
                        var v = nilai('bio_singkat');
                        if (!v) return 'Bio singkat wajib diisi.';
                        return v.length > 500 ? 'Bio singkat maksimal 500 karakter (sekarang ' + v.length + ').' : '';
                    },
                    bio_lengkap: function () { return cekFile('bio_lengkap', true, ['pdf', 'doc', 'docx'], 'PDF, DOC, atau DOCX'); },
                    pengalaman_tahun: function () {
                        var v = nilai('pengalaman_tahun');
                        if (v === '') return 'Isi lama pengalaman (boleh 0).';
                        if (!/^\d+$/.test(v)) return 'Lama pengalaman berupa angka bulat, misalnya 2.';
                        return (+v > 60) ? 'Lama pengalaman maksimal 60 tahun.' : '';
                    },
                    sertifikat_file: function () { return cekFile('sertifikat_file', false, ['jpg', 'jpeg', 'png', 'webp', 'pdf'], 'JPG, PNG, WebP, atau PDF'); },
                    pengalaman_uraian: function () {
                        var v = nilai('pengalaman_uraian');
                        if (!v) return 'Ceritakan pengalamanmu sebagai pemandu.';
                        return v.length > 2000 ? 'Cerita pengalaman maksimal 2000 karakter (sekarang ' + v.length + ').' : '';
                    },
                    bahasa: function () { return form.querySelectorAll('input[name="bahasa[]"]:checked').length ? '' : 'Pilih minimal satu bahasa yang kamu kuasai.'; },
                    setuju: function () { return form.elements['setuju'].checked ? '' : 'Centang pernyataan persetujuan untuk melanjutkan pendaftaran.'; }
                };

                function tandai(k, pesan) {
                    var p = form.querySelector('[data-err="' + k + '"]');
                    var e = el(k);
                    if (p) { p.textContent = pesan || ''; p.classList.toggle('hidden', !pesan); }
                    if (e) { if (pesan) e.setAttribute('aria-invalid', 'true'); else e.removeAttribute('aria-invalid'); }
                    if (pesan) aktif[k] = pesan; else delete aktif[k];
                }

                function gambarRingkasan() {
                    var kunci = urutan.filter(function (k) { return aktif[k]; });
                    if (!kunci.length) { box.classList.add('hidden'); return; }
                    box.classList.remove('hidden');
                    judul.innerHTML = '<i class="fa-solid fa-triangle-exclamation mr-1"></i> Ada ' + kunci.length + ' isian yang perlu diperbaiki';
                    daftar.innerHTML = '';
                    kunci.forEach(function (k) {
                        var li = document.createElement('li');
                        var a = document.createElement('a');
                        a.href = '#' + (idDari[k] || k); a.setAttribute('data-fokus', k);
                        a.className = 'font-bold underline'; a.textContent = label[k];
                        li.appendChild(a); li.appendChild(document.createTextNode(': ' + aktif[k]));
                        daftar.appendChild(li);
                    });
                    if (disentuh) catatan.classList.add('hidden');
                }

                function ke(k) {
                    var e = el(k); if (!e) return;
                    e.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    var fokus = (k === 'bahasa') ? e.querySelector('input') : e;
                    if (fokus) fokus.focus({ preventScroll: true });
                }

                // Klik nama isian di ringkasan -> lompat ke kolomnya
                daftar.addEventListener('click', function (ev) {
                    var a = ev.target.closest('a[data-fokus]');
                    if (a) { ev.preventDefault(); ke(a.getAttribute('data-fokus')); }
                });

                // Awal: ambil error dari server supaya bisa diperbarui saat diperbaiki
                form.querySelectorAll('[data-err]').forEach(function (p) {
                    if (p.textContent.trim()) aktif[p.getAttribute('data-err')] = p.textContent.trim();
                });

                // Cek langsung saat mengisi / memilih file
                urutan.forEach(function (k) {
                    var ev = (k === 'bahasa' || k === 'setuju' || k === 'foto' || k === 'bio_lengkap' || k === 'sertifikat_file') ? 'change' : 'blur';
                    var target = (k === 'bahasa') ? form.querySelectorAll('input[name="bahasa[]"]') : [form.elements[k]];
                    [].forEach.call(target, function (t) {
                        t.addEventListener(ev, function () { disentuh = true; tandai(k, aturan[k]()); gambarRingkasan(); });
                        if (ev === 'blur') t.addEventListener('input', function () { if (aktif[k]) { tandai(k, aturan[k]()); gambarRingkasan(); } });
                    });
                });

                // Saat kirim: periksa semua, tampilkan semua yang salah sekaligus
                form.addEventListener('submit', function (e) {
                    disentuh = true;
                    var pertama = null;
                    urutan.forEach(function (k) {
                        var pesan = aturan[k]();
                        tandai(k, pesan);
                        if (pesan && !pertama) pertama = k;
                    });
                    gambarRingkasan();
                    if (pertama) {
                        e.preventDefault();
                        box.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        box.focus({ preventScroll: true });
                    }
                });

                // Halaman dimuat ulang dengan error dari server: langsung arahkan ke ringkasan
                if (!box.classList.contains('hidden')) {
                    setTimeout(function () {
                        box.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        box.focus({ preventScroll: true });
                    }, 150);
                }
            })();
            </script>
        @endif
    </div>
</section>
@endsection