@extends('layouts.site')

@section('title', 'Masuk / Daftar - GoGuide')
@section('navbar_overlay', '1')

@section('content')
@php
    $mode     = old('form', $mode ?? 'login');
    $loginErr = old('form') === 'login';
    $regErr   = old('form') === 'register';

    $pickBg = function (string $name, string $fallback) {
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            if (file_exists(public_path("images/auth/$name.$ext"))) return asset("images/auth/$name.$ext");
        }
        return asset($fallback);
    };
    $bg = $pickBg('login-bg', 'images/hero.jpg');

    try {
        $jmlGuide    = \App\Models\Guide::disetujui()->count();
        $ratingGuide = (float) \App\Models\Guide::disetujui()->where('rating', '>', 0)->avg('rating');
    } catch (\Throwable $e) { $jmlGuide = 0; $ratingGuide = 0; }

    // Tombol sosial aktif kalau route Socialite-nya ada; kalau belum, tampil nonaktif
    $urlGoogle   = Route::has('auth.google')   ? route('auth.google')   : null;
    $urlFacebook = Route::has('auth.facebook') ? route('auth.facebook') : null;
    $attrOff     = 'aria-disabled="true" title="Segera hadir" onclick="return false"';
    $attrG       = $urlGoogle ? '' : $attrOff;
    $attrF       = $urlFacebook ? '' : $attrOff;

    $gSvg = '<svg width="20" height="20" viewBox="0 0 48 48" aria-hidden="true"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg>';
@endphp

<style>
    /* =====================================================================
       KARTU LOGIN / DAFTAR
       Semua ukuran font & jarak ada di sini, dipakai SAMA oleh form Masuk
       dan form Daftar, jadi dua-duanya selalu sejajar & simetris.
       ===================================================================== */

    /* ---------- Kartu ---------- */
    .au-card { position: relative; background: #fff; border-radius: 28px; overflow: hidden;
               box-shadow: 0 25px 60px -12px rgba(15,23,42,.35);
               font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
    .au-card input, .au-card button, .au-card a { font-family: inherit; }

    .au-form  { padding: 28px; display: flex; flex-direction: column; }
    .au-photo { display: none; }

    /* HP: tampilkan satu form saja */
    .au-card:not(.is-reg) .au-f-reg   { display: none; }
    .au-card.is-reg       .au-f-login { display: none; }

    /* ---------- Tipografi (satu skala untuk kedua form) ---------- */
    .au-back  { align-self: flex-start; display: inline-flex; align-items: center; gap: 8px; margin-bottom: 22px;
                font-size: 14px; line-height: 20px; font-weight: 500; color: #64748b; text-decoration: none; transition: color .2s; }
    .au-back:hover { color: #f26522; }
    .au-title { margin: 0; font-size: 30px; line-height: 36px; font-weight: 800; color: #0f172a; }
    .au-sub   { margin: 8px 0 0; font-size: 14px; line-height: 1.6; font-weight: 400; color: #64748b;
                min-height: calc(1.6em * 2); }              /* selalu muat 2 baris -> posisi elemen di bawahnya sama */
    .au-status { margin: 12px 0 0; font-size: 14px; line-height: 20px; color: #16a34a; }

    /* ---------- Tombol sosial ---------- */
    .au-soswrap { display: flex; gap: 12px; margin-top: 22px; }
    .au-sos { flex: 1 1 0; min-width: 0; height: 46px; display: flex; align-items: center; justify-content: center; gap: 8px;
              border-radius: 12px; border: 1px solid #e2e8f0; background: #fff; box-shadow: 0 1px 2px rgba(15,23,42,.05);
              font-size: 14px; font-weight: 600; color: #1e293b; white-space: nowrap; text-decoration: none; transition: border-color .2s; }
    .au-sos:hover { border-color: #f26522; }
    .au-sos.off { opacity: .6; cursor: not-allowed; }
    .au-sos.off:hover { border-color: #e2e8f0; }
    .au-sos svg, .au-sos i { flex-shrink: 0; }
    .au-sos i { font-size: 20px; line-height: 1; }

    /* ---------- Pemisah "atau ... dengan email" ---------- */
    .au-div { display: flex; align-items: center; gap: 12px; margin: 18px 0; font-size: 12px; line-height: 16px; color: #94a3b8; }
    .au-div::before, .au-div::after { content: ""; flex: 1; height: 1px; background: #e2e8f0; }

    /* ---------- Field ---------- */
    .au-fields { display: flex; flex-direction: column; gap: 14px; }
    .au-label  { display: block; font-size: 14px; line-height: 20px; font-weight: 700; color: #1e293b; }
    .au-wrap   { position: relative; margin-top: 6px; }
    .au-ico    { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); font-size: 14px; color: #94a3b8; pointer-events: none; }
    .au-card .au-input { display: block; width: 100%; height: 46px; padding: 0 16px 0 44px; margin: 0;
                         border: 1px solid #e2e8f0; border-radius: 12px; background: #fff; box-shadow: none;
                         font-size: 14px; line-height: 20px; font-weight: 400; color: #1e293b; }
    .au-card .au-input.has-eye { padding-right: 48px; }
    .au-card .au-input::placeholder { color: #94a3b8; opacity: 1; }
    .au-card .au-input:focus { outline: none; border-color: #f26522; box-shadow: 0 0 0 3px rgba(242,101,34,.18); }
    .au-eye { position: absolute; top: 0; right: 0; bottom: 0; width: 46px; display: flex; align-items: center; justify-content: center;
              border: 0; background: transparent; color: #94a3b8; font-size: 14px; cursor: pointer; transition: color .2s; }
    .au-eye:hover { color: #475569; }
    .au-err { margin: 4px 0 0; font-size: 12px; line-height: 16px; color: #ef4444; }

    /* ---------- Ingat saya / Lupa password ---------- */
    .au-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; font-size: 14px; line-height: 20px; }
    .au-check { display: flex; align-items: center; gap: 8px; font-weight: 500; color: #334155; white-space: nowrap; cursor: pointer; }
    .au-check input { margin: 0; accent-color: #f26522; }
    .au-link { padding: 0; border: 0; background: none; font-size: inherit; line-height: inherit; font-weight: 700; color: #f26522;
               text-decoration: none; white-space: nowrap; cursor: pointer; }
    .au-link:hover { text-decoration: underline; }

    /* ---------- Tombol utama ---------- */
    .au-btn { width: 100%; height: 48px; margin-top: 4px; border: 0; border-radius: 12px; background: #f26522; color: #fff;
              font-size: 14px; line-height: 20px; font-weight: 700; cursor: pointer;
              box-shadow: 0 10px 15px -3px rgba(249,115,22,.30), 0 4px 6px -4px rgba(249,115,22,.30);
              transition: background .2s, transform .1s; }
    .au-btn:hover  { background: #ea580c; }
    .au-btn:active { transform: scale(.98); }

    /* ---------- Teks bawah ("Belum punya akun?") ---------- */
    .au-foot { margin: 20px 0 0; text-align: center; font-size: 14px; line-height: 20px; color: #64748b; }

    /* ---------- Panel foto ---------- */
    .au-img   { position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; transition: opacity .7s ease; opacity: 1; }
    .au-img.off { opacity: 0; }
    .au-shade { position: absolute; inset: 0; background: linear-gradient(180deg, rgba(15,23,42,.10) 0%, rgba(15,23,42,.05) 45%, rgba(15,23,42,.55) 100%); }
    .au-over  { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center;
                text-align: center; color: #fff; padding: 0 40px; }
    .au-icon  { width: 56px; height: 56px; border-radius: 16px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px;
                font-size: 20px; background: rgba(255,255,255,.25); border: 1px solid rgba(255,255,255,.45); backdrop-filter: blur(6px); }
    .au-over h2 { margin: 0; font-size: 30px; line-height: 36px; font-weight: 800; text-shadow: 0 2px 10px rgba(0,0,0,.35); }
    .au-over p  { font-size: 14px; margin: 8px auto 0; max-width: 300px; line-height: 1.6; color: rgba(255,255,255,.92); text-shadow: 0 1px 8px rgba(0,0,0,.4); }
    .au-ghost { margin-top: 24px; padding: 12px 32px; border-radius: 999px; font-weight: 700; font-size: 14px; line-height: 20px; color: #fff; cursor: pointer;
                background: rgba(255,255,255,.15); border: 1px solid rgba(255,255,255,.75); backdrop-filter: blur(6px); transition: all .25s; }
    .au-ghost:hover { background: #fff; color: #f26522; }
    .au-pill  { position: absolute; bottom: 20px; left: 50%; transform: translateX(-50%); white-space: nowrap; display: inline-flex; align-items: center; gap: 8px;
                padding: 8px 16px; border-radius: 999px; font-size: 12px; line-height: 16px; font-weight: 600; color: #fff;
                background: rgba(255,255,255,.22); border: 1px solid rgba(255,255,255,.35); backdrop-filter: blur(8px); }

    /* =====================================================================
       Laptop / tablet (>= 768px): 2 panel yang saling bergeser
       ===================================================================== */
    @media (min-width: 768px) {
        /* Tinggi kartu TETAP, sama untuk Masuk & Daftar (tidak lagi loncat 660 -> 800) */
        .au-card { height: 810px; }

        .au-card:not(.is-reg) .au-f-reg,
        .au-card.is-reg       .au-f-login { display: flex; }   /* batalkan aturan HP */

        /* Header, tombol sosial & garis pemisah diawali dari atas -> posisinya identik di kedua form */
        .au-form { position: absolute; top: 0; left: 0; width: 50%; height: 100%; padding: 32px 40px; overflow-y: auto;
                   justify-content: flex-start; will-change: transform; backface-visibility: hidden; }

        /* Teks "Belum punya akun?" / "Sudah punya akun?" menempel di dasar kartu -> sejajar di kedua form */
        .au-foot { margin-top: auto; padding-top: 16px; }

        /* Login: aktif secara default */
        .au-f-login { z-index: 2; opacity: 1; visibility: visible; transform: none;
                      transition: transform .65s ease-in-out, opacity .65s ease-in-out, visibility 0s linear 0s; }
        /* Daftar: tersembunyi dulu */
        .au-f-reg   { z-index: 1; opacity: 0; visibility: hidden; transform: none;
                      transition: transform .65s ease-in-out, opacity .65s ease-in-out, visibility 0s linear .65s; }

        /* Mode daftar: login geser keluar ke kanan, daftar geser masuk ke sisi kanan */
        .au-card.is-reg .au-f-login { transform: translateX(100%); opacity: 0; visibility: hidden;
                                      transition: transform .65s ease-in-out, opacity .65s ease-in-out, visibility 0s linear .65s; }
        .au-card.is-reg .au-f-reg   { transform: translateX(100%); opacity: 1; visibility: visible; z-index: 5;
                                      transition: transform .65s ease-in-out, opacity .65s ease-in-out, visibility 0s linear 0s; }

        /* Foto: di kanan saat login, geser ke kiri saat daftar */
        .au-photo { display: block; position: absolute; top: 0; left: 50%; width: 50%; height: 100%; overflow: hidden;
                    z-index: 10; transition: transform .65s ease-in-out; will-change: transform; }
        .au-card.is-reg .au-photo { transform: translateX(-100%); }
    }

    /* Tablet sempit: kolom form lebih sempit, subjudul bisa jadi 3 baris -> sediakan ruang */
    @media (min-width: 768px) and (max-width: 1023px) {
        .au-card { height: 850px; }
        .au-sub  { min-height: calc(1.6em * 3); }
    }

    @media (prefers-reduced-motion: reduce) {
        .au-card, .au-form, .au-photo { transition-duration: .01s !important; }
    }
</style>

<section class="relative min-h-screen overflow-hidden pt-28 pb-14"
         x-data="{
            mode: '{{ $mode }}',
            showLogin: false,
            showReg: false,
            setMode(m) {
                this.mode = m;
                history.replaceState(null, '', m === 'register' ? '{{ route('register') }}' : '{{ route('login') }}');
            }
         }">

    <div class="absolute inset-0 z-0" aria-hidden="true">
        <div class="absolute inset-0 bg-cover bg-center" style="background-image:url('{{ $bg }}'); filter: blur(16px); transform: scale(1.12);"></div>
        <div class="absolute inset-0 bg-white/25"></div>
    </div>

    <div class="relative z-10 max-w-5xl mx-auto px-4">
        <div class="au-card {{ $mode === 'register' ? 'is-reg' : '' }}" :class="{ 'is-reg': mode === 'register' }">

            {{-- ================= FORM LOGIN ================= --}}
            <div class="au-form au-f-login" :inert="mode !== 'login'">
                <a href="{{ route('home') }}" class="au-back">
                    <i class="fa-solid fa-arrow-left text-xs"></i> Kembali ke Beranda
                </a>

                <h1 class="au-title">Masuk</h1>
                <p class="au-sub">Selamat datang kembali! Masuk untuk mulai merencanakan petualanganmu di Bali.</p>

                @if (session('status'))
                    <p class="au-status">{{ session('status') }}</p>
                @endif

                <div class="au-soswrap">
                    <a href="{{ $urlGoogle ?? '#' }}" {!! $attrG !!} class="au-sos {{ $urlGoogle ? '' : 'off' }}">
                        {!! $gSvg !!}<span>Google</span>
                    </a>
                    <a href="{{ $urlFacebook ?? '#' }}" {!! $attrF !!} class="au-sos {{ $urlFacebook ? '' : 'off' }}">
                        <i class="fa-brands fa-facebook" style="color:#1877F2"></i><span>Facebook</span>
                    </a>
                </div>

                <div class="au-div">atau masuk dengan email</div>

                <form method="POST" action="{{ route('login') }}" class="au-fields">
                    @csrf
                    <input type="hidden" name="form" value="login">

                    <div>
                        <label for="login-email" class="au-label">Alamat Email</label>
                        <div class="au-wrap">
                            <i class="fa-regular fa-envelope au-ico"></i>
                            <input id="login-email" type="text" name="email" required autocomplete="username" placeholder="nama@email.com"
                                   value="{{ $loginErr ? old('email') : '' }}" class="au-input">
                        </div>
                        @if($loginErr) @error('email') <p class="au-err">{{ $message }}</p> @enderror @endif
                    </div>

                    <div>
                        <label for="login-password" class="au-label">Password</label>
                        <div class="au-wrap">
                            <i class="fa-solid fa-lock au-ico"></i>
                            <input id="login-password" :type="showLogin ? 'text' : 'password'" name="password" required autocomplete="current-password" class="au-input has-eye">
                            <button type="button" @click="showLogin = !showLogin" class="au-eye" aria-label="Tampilkan password">
                                <i :class="showLogin ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye'"></i>
                            </button>
                        </div>
                        @if($loginErr) @error('password') <p class="au-err">{{ $message }}</p> @enderror @endif
                    </div>

                    <div class="au-row">
                        <label class="au-check">
                            <input type="checkbox" name="remember">
                            Ingat saya
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="au-link">Lupa password?</a>
                        @endif
                    </div>

                    <button type="submit" class="au-btn">Masuk ke Akun</button>
                </form>

                <p class="au-foot">
                    Belum punya akun?
                    <button type="button" @click="setMode('register')" class="au-link">Daftar gratis</button>
                </p>
            </div>

            {{-- ================= FORM DAFTAR ================= --}}
            <div class="au-form au-f-reg" :inert="mode !== 'register'">
                <a href="{{ route('home') }}" class="au-back">
                    <i class="fa-solid fa-arrow-left text-xs"></i> Kembali ke Beranda
                </a>

                <h1 class="au-title">Buat Akun</h1>
                <p class="au-sub">Gratis, langsung bisa booking tour bareng guide lokal.</p>

                <div class="au-soswrap">
                    <a href="{{ $urlGoogle ?? '#' }}" {!! $attrG !!} class="au-sos {{ $urlGoogle ? '' : 'off' }}">
                        {!! $gSvg !!}<span>Google</span>
                    </a>
                    <a href="{{ $urlFacebook ?? '#' }}" {!! $attrF !!} class="au-sos {{ $urlFacebook ? '' : 'off' }}">
                        <i class="fa-brands fa-facebook" style="color:#1877F2"></i><span>Facebook</span>
                    </a>
                </div>

                <div class="au-div">atau daftar dengan email</div>

                <form method="POST" action="{{ route('register') }}" class="au-fields">
                    @csrf
                    <input type="hidden" name="form" value="register">

                    <div>
                        <label for="reg-name" class="au-label">Nama</label>
                        <div class="au-wrap">
                            <i class="fa-regular fa-user au-ico"></i>
                            <input id="reg-name" type="text" name="name" required autocomplete="name" placeholder="Nama lengkap"
                                   value="{{ $regErr ? old('name') : '' }}" class="au-input">
                        </div>
                        @if($regErr) @error('name') <p class="au-err">{{ $message }}</p> @enderror @endif
                    </div>

                    <div>
                        <label for="reg-email" class="au-label">Alamat Email</label>
                        <div class="au-wrap">
                            <i class="fa-regular fa-envelope au-ico"></i>
                            <input id="reg-email" type="email" name="email" required autocomplete="username" placeholder="nama@email.com"
                                   value="{{ $regErr ? old('email') : '' }}" class="au-input">
                        </div>
                        @if($regErr) @error('email') <p class="au-err">{{ $message }}</p> @enderror @endif
                    </div>

                    <div>
                        <label for="reg-password" class="au-label">Password</label>
                        <div class="au-wrap">
                            <i class="fa-solid fa-lock au-ico"></i>
                            <input id="reg-password" :type="showReg ? 'text' : 'password'" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" class="au-input has-eye">
                            <button type="button" @click="showReg = !showReg" class="au-eye" aria-label="Tampilkan password">
                                <i :class="showReg ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye'"></i>
                            </button>
                        </div>
                        @if($regErr) @error('password') <p class="au-err">{{ $message }}</p> @enderror @endif
                    </div>

                    <div>
                        <label for="reg-password2" class="au-label">Ulangi Password</label>
                        <div class="au-wrap">
                            <i class="fa-solid fa-lock au-ico"></i>
                            <input id="reg-password2" :type="showReg ? 'text' : 'password'" name="password_confirmation" required autocomplete="new-password" class="au-input has-eye">
                            <button type="button" @click="showReg = !showReg" class="au-eye" aria-label="Tampilkan password">
                                <i :class="showReg ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye'"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="au-btn">Daftar Sekarang</button>
                </form>

                <p class="au-foot">
                    Sudah punya akun?
                    <button type="button" @click="setMode('login')" class="au-link">Masuk</button>
                </p>
            </div>

            {{-- ================= PANEL FOTO (bergeser) ================= --}}
            <div class="au-photo">
                <img src="{{ asset('images/hero.jpg') }}" alt="" class="au-img" :class="{ 'off': mode !== 'login' }">
                <img src="{{ asset('images/tours/uluwatu.jpg') }}" alt="" class="au-img off" :class="{ 'off': mode !== 'register' }">
                <div class="au-shade"></div>

                <div class="au-over">
                    <div class="au-icon"><i class="fa-solid" :class="mode === 'login' ? 'fa-compass' : 'fa-right-to-bracket'"></i></div>

                    <div x-show="mode === 'login'">
                        <h2>Halo, Traveler!</h2>
                        <p>Daftar gratis dan mulai jelajahi Bali bersama pemandu lokal berlisensi dan terpercaya.</p>
                        <button type="button" class="au-ghost" @click="setMode('register')">Daftar Akun Baru</button>
                    </div>

                    <div x-show="mode === 'register'" x-cloak>
                        <h2>Sudah punya akun?</h2>
                        <p>Masuk dan lanjutkan booking tour favoritmu bersama guide lokal.</p>
                        <button type="button" class="au-ghost" @click="setMode('login')">Masuk ke Akun</button>
                    </div>
                </div>

                @if($jmlGuide > 0)
                    <div class="au-pill">
                        @if($ratingGuide > 0)
                            <i class="fa-solid fa-star" style="color:#fcd34d"></i> {{ number_format($ratingGuide, 1) }}/5 <span style="opacity:.6">&bull;</span>
                        @endif
                        {{ $jmlGuide }} Guide Lokal Berlisensi
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection