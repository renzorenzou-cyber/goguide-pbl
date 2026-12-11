@php $u = auth()->user(); @endphp

<div class="gg-profil" id="gg-profil">
    <button type="button" class="gg-profil-btn" id="gg-profil-btn"
            aria-haspopup="true" aria-expanded="false" aria-controls="gg-menu">
        @if($u->photo_url)
            <img src="{{ $u->photo_url }}" alt="" class="gg-avatar">
        @else
            <span class="gg-avatar">{{ $u->initials }}</span>
        @endif
        <span class="gg-profil-nama">{{ \Illuminate\Support\Str::words($u->name, 1, '') }}</span>
        <i class="fa-solid fa-chevron-down gg-caret"></i>
    </button>

    <div class="gg-menu" id="gg-menu" role="menu">
        {{-- Kepala: siapa yang login --}}
        <div class="gg-menu-head">
            <strong>{{ $u->name }}</strong>
            <span>{{ $u->email }}</span>
            <em class="gg-role">{{ $u->role }}</em>
        </div>

        <a href="{{ $u->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}" role="menuitem">
            <i class="fa-solid fa-gauge-high"></i> Dashboard
        </a>

        @if($u->role === 'guide' && Route::has('guide.jadwal'))
            <a href="{{ route('guide.jadwal') }}" role="menuitem">
                <i class="fa-solid fa-calendar-days"></i> Kelola Jadwal
            </a>
        @endif

        @if($u->role === 'wisatawan' && Route::has('bookings.index'))
            <a href="{{ route('bookings.index') }}" role="menuitem">
                <i class="fa-solid fa-suitcase-rolling"></i> Booking Saya
            </a>
            <a href="{{ route('ulasan.index') }}" role="menuitem">
                <i class="fa-solid fa-star"></i> Ulasan Saya
            </a>
        @endif

        <a href="{{ route('profile.edit') }}" role="menuitem">
            <i class="fa-solid fa-user-gear"></i> Profil Saya
        </a>

        <hr>

        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
            @csrf
            <button type="submit" class="gg-menu-item gg-keluar" role="menuitem">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </button>
        </form>
    </div>
</div>

<script>
(function () {
    var wadah = document.getElementById('gg-profil');
    var tombol = document.getElementById('gg-profil-btn');
    var menu = document.getElementById('gg-menu');
    if (!wadah || !tombol || !menu) return;

    function atur(buka) {
        menu.classList.toggle('is-open', buka);
        tombol.setAttribute('aria-expanded', buka ? 'true' : 'false');
    }

    tombol.addEventListener('click', function (e) {
        e.stopPropagation();
        atur(!menu.classList.contains('is-open'));
    });
    document.addEventListener('click', function (e) {
        if (!wadah.contains(e.target)) atur(false);
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { atur(false); tombol.focus(); }
    });
})();
</script>