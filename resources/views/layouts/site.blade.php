<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'GoGuide - Your Personal Tour Experts')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    brand: { blue: '#1e5288', orange: '#f26522', darkBlue: '#133961' }
                },
                fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] }
            }
        }
    }
</script>
<style>
    .hero-gradient { background: linear-gradient(135deg, #f0f7ff 0%, #ffffff 50%, #fff7f2 100%); }
    .guide-avatar-ring { box-shadow: 0 0 0 4px #ffffff, 0 0 0 6px #f26522; }
    [x-cloak] { display: none !important; }
</style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 font-sans text-slate-800 antialiased selection:bg-brand-orange selection:text-white">

  {{-- NAVBAR --}}
<style>
    .gg-sticky { position: sticky; top: 0; z-index: 40; }
        .gg-header { position: relative; z-index: 5; background: rgba(255,255,255,.95); backdrop-filter: blur(8px); border-bottom: 1px solid #f1f5f9; }
    .gg-bar { max-width: 1280px; margin: 0 auto; padding: 8px 16px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 4px 24px; }
    .gg-logo { display: flex; align-items: center; order: 1; }
    .gg-nav { order: 3; width: 100%; display: flex; justify-content: center; gap: 24px; padding-bottom: 4px; }
    .gg-nav a { color: #475569; font-weight: 600; font-size: 14px; text-decoration: none; }
    .gg-nav a:hover { color: #1e5288; }
    .gg-actions { order: 2; display: flex; align-items: center; gap: 12px; margin-left: auto; font-size: 14px; font-weight: 600; }
    .gg-actions a.gg-link { color: #475569; text-decoration: none; }
    .gg-actions a.gg-link:hover { color: #1e5288; }
    .gg-btn-outline { padding: 8px 18px; border-radius: 12px; border: 1px solid #e2e8f0; background: #fff; color: #475569; font-weight: 600; font-size: 14px; cursor: pointer; }
    .gg-btn-outline:hover { border-color: #f26522; color: #f26522; }
    .gg-btn-orange { padding: 8px 18px; border-radius: 12px; background: #f26522; color: #fff !important; font-weight: 700; text-decoration: none; box-shadow: 0 4px 10px rgba(242,101,34,.25); }
    .gg-btn-orange:hover { background: #ea580c; }

    /* Lonceng notifikasi: kuning dan bergetar tiap detik bila ada yang belum dibaca */
    .gg-bell i { display: inline-block; transform-origin: top center; }
    .gg-bell-on i { color: #f59e0b; animation: ggBellShake 1s ease-in-out infinite; }
    @keyframes ggBellShake {
        0%, 50%, 100% { transform: rotate(0); }
        10% { transform: rotate(16deg); }
        20% { transform: rotate(-14deg); }
        30% { transform: rotate(10deg); }
        40% { transform: rotate(-8deg); }
    }
    @media (prefers-reduced-motion: reduce) { .gg-bell-on i { animation: none; } }

        /* ===== Dropdown profil ===== */
    .gg-profil { position: relative; }
    .gg-profil-btn { display: flex; align-items: center; gap: 8px; padding: 3px 12px 3px 3px; border-radius: 999px;
                     border: 1px solid #e2e8f0; background: #fff; cursor: pointer; color: #133961;
                     font-weight: 700; font-size: 14px; transition: border-color .2s, box-shadow .2s; }
    .gg-profil-btn:hover,
    .gg-profil-btn[aria-expanded="true"] { border-color: #f26522; box-shadow: 0 0 0 3px rgba(242,101,34,.15); }
    .gg-caret { font-size: 10px; color: #94a3b8; transition: transform .2s; }
    .gg-profil-btn[aria-expanded="true"] .gg-caret { transform: rotate(180deg); color: #f26522; }
    .gg-avatar { width: 34px; height: 34px; border-radius: 50%; object-fit: cover; background: #1e5288; color: #fff;
                 display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800; }

    .gg-menu { position: absolute; right: 0; top: calc(100% + 12px); width: 270px; max-width: 90vw; padding: 8px;
               background: #fff; border: 1px solid #e2e8f0; border-radius: 16px;
               box-shadow: 0 24px 48px -16px rgba(19,57,97,.35);
               opacity: 0; visibility: hidden; transform: translateY(-6px);
               transition: opacity .18s, transform .18s, visibility .18s; z-index: 60; }
    .gg-menu.is-open { opacity: 1; visibility: visible; transform: translateY(0); }

    .gg-menu-head { padding: 10px 12px 12px; margin-bottom: 6px; border-bottom: 1px solid #f1f5f9; }
    .gg-menu-head strong { display: block; color: #133961; font-size: 14px; font-weight: 800;
                           white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .gg-menu-head span { display: block; color: #64748b; font-size: 12px; font-weight: 500;
                         white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .gg-role { display: inline-block; margin-top: 8px; padding: 2px 10px; border-radius: 999px; background: #fff3ec;
               color: #f26522; font-size: 11px; font-weight: 800; font-style: normal; text-transform: capitalize; }

    .gg-menu a, .gg-menu .gg-menu-item { display: flex; align-items: center; gap: 12px; width: 100%; padding: 10px 12px;
                                         border: 0; border-radius: 10px; background: none; cursor: pointer; text-align: left;
                                         color: #334155; font-size: 14px; font-weight: 600; text-decoration: none; }
    .gg-menu a i, .gg-menu .gg-menu-item i { width: 18px; text-align: center; color: #1e5288; transition: color .15s; }
    .gg-menu a:hover { background: #fff3ec; color: #f26522; }
    .gg-menu a:hover i { color: #f26522; }
    .gg-menu hr { border: 0; border-top: 1px solid #f1f5f9; margin: 6px 0; }
    .gg-menu .gg-keluar, .gg-menu .gg-keluar i { color: #dc2626; }
    .gg-menu .gg-keluar:hover { background: #fef2f2; }

    @media (max-width: 639px) { .gg-profil-nama { display: none; } }
    @media (prefers-reduced-motion: reduce) { .gg-menu, .gg-caret { transition: none; } }

    @media (min-width: 768px) {
        .gg-bar { flex-wrap: nowrap; height: 80px; padding-top: 0; padding-bottom: 0; }
        .gg-nav { order: 2; width: auto; padding-bottom: 0; gap: 32px; }
        .gg-actions { order: 3; margin-left: 0; }
    }
        html { scroll-behavior: smooth; scroll-padding-top: 160px; }

    /* ===== Menu bar tebal ===== */
            .gg-menubar { display: flex; align-items: center; justify-content: center; flex-wrap: wrap; gap: 6px;
                  width: 100%; background: #133961; border-radius: 0; padding: 10px 16px;
                  box-shadow: 0 10px 24px -10px rgba(19,57,97,.6);
                  animation: ggMenuIn .8s cubic-bezier(.2,.8,.2,1) both; }
    .gg-mi { display: inline-flex; align-items: center; gap: 8px; padding: 12px 22px; border-radius: 999px;
             color: #fff; font-weight: 800; font-size: 15px; text-decoration: none; white-space: nowrap;
             transition: background .25s, transform .25s; }
    .gg-mi i { color: #f26522; transition: transform .3s, color .25s; }
    .gg-mi:hover { background: #f26522; transform: translateY(-2px); }
    .gg-mi:hover i { color: #fff; transform: scale(1.25) rotate(-8deg); }
    .gg-mi.is-active { background: #f26522; }
    .gg-mi.is-active i { color: #fff; }
    @keyframes ggMenuIn { from { opacity: 0; transform: translateY(24px); }
                          to   { opacity: 1; transform: translateY(0); } }

    @media (max-width: 639px) {
        .gg-menubar { padding: 8px; gap: 2px; }
        .gg-mi { padding: 9px 11px; font-size: 13px; }
        .gg-mi i { display: none; }
    }
    @media (prefers-reduced-motion: reduce) {
        .gg-menubar { animation: none; }
        .gg-mi, .gg-mi i { transition: none; }
    }
</style>


<div class="gg-sticky">
<header class="gg-header">
    <div class="gg-bar">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="gg-logo">
            @if(file_exists(public_path('images/logonew.png')))
                <img src="{{ asset('images/logonew.png') }}" alt="GoGuide"
                     style="height:100px; width:auto; max-width:200px; object-fit:contain;">
            @else
                <span style="font-weight:800; font-size:24px; color:#1e5288;">Go<span style="color:#f26522;">Guide</span></span>
            @endif
        </a>

        {{-- Lonceng, profil / Login --}}
        <div class="gg-actions">
            @auth
                @php $notifBelumDibaca = \App\Models\Notifikasi::where('id_user', auth()->id())->where('dibaca', false)->count(); @endphp
                <a href="{{ route('notifikasi.index') }}" class="gg-link gg-bell {{ $notifBelumDibaca > 0 ? 'gg-bell-on' : '' }}" style="position:relative;" aria-label="Notifikasi{{ $notifBelumDibaca ? ', ' . $notifBelumDibaca . ' belum dibaca' : '' }}">
                    <i class="fa-solid fa-bell"></i>
                    @if ($notifBelumDibaca > 0)
                        <span style="position:absolute; top:-8px; right:-10px; min-width:18px; height:18px; padding:0 5px; border-radius:999px; background:#f26522; color:#fff; font-size:11px; font-weight:800; display:flex; align-items:center; justify-content:center;">{{ $notifBelumDibaca > 99 ? '99+' : $notifBelumDibaca }}</span>
                    @endif
                </a>

                @include('partials.menu-profil')
            @else
                <a href="{{ route('login') }}" class="gg-link">Login</a>
                <a href="{{ route('register') }}" class="gg-btn-orange">Daftar</a>
            @endauth
        </div>

    </div>
</header>
@if(! $__env->hasSection('own_menubar'))
    @include('partials.menubar')
@endif
</div>

    {{-- ISI HALAMAN --}}
    @yield('content')

    {{-- FOOTER --}}
    <footer class="bg-brand-darkBlue text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 pb-8 border-b border-slate-700">
                <div>
                    <div class="flex items-center gap-2 font-extrabold text-xl text-white mb-3">
                        <span>Go</span>
                        <span class="text-brand-orange">Guide</span>
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Menghubungkan traveler dengan guide lokal bersertifikat untuk perjalanan yang bermakna.
                    </p>
                </div>
                <div>
                    <h5 class="text-sm font-bold text-white mb-3">Quick Links</h5>
                    <ul class="space-y-2 text-xs text-slate-300">
                        <li><a href="{{ route('home') }}#destinations" class="hover:text-brand-orange">Popular Destinations</a></li>
<li><a href="{{ route('guides.index') }}" class="hover:text-brand-orange">Meet Guides</a></li>                        <li><a href="{{ route('home') }}#features" class="hover:text-brand-orange">Why GoGuide</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="text-sm font-bold text-white mb-3">Become a Guide</h5>
                    <ul class="space-y-2 text-xs text-slate-300">
                        <li><a href="#" class="hover:text-brand-orange">Apply as Tour Guide</a></li>
                        <li><a href="#" class="hover:text-brand-orange">Guide Guidelines</a></li>
                        <li><a href="#" class="hover:text-brand-orange">Community Standards</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="text-sm font-bold text-white mb-3">Support</h5>
                    <p class="text-xs text-slate-400 mb-2">Butuh bantuan dengan booking?</p>
                    <a href="mailto:support@goguide.com" class="text-xs text-brand-orange font-bold hover:underline">support@goguide.com</a>
                </div>
            </div>
            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-400">
                <p>&copy; {{ date('Y') }} GoGuide. All rights reserved.</p>
                <div class="flex gap-4 mt-3 sm:mt-0">
                    <a href="#" class="hover:text-white"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="hover:text-white"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#" class="hover:text-white"><i class="fa-brands fa-twitter"></i></a>
                </div>
            </div>
        </div>
    </footer>
    </footer>

    @include('partials.konfirmasi-modal')   {{-- BARU --}}

</body>
</html>
</body>
</html>