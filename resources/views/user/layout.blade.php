<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#F7F2E8">
    <title>@yield('title', 'Dashboard') | PetCare</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* Nama variabel dan kelas lama dipertahankan agar halaman anak (child view) tetap cocok */
        :root {
            --sage: #E4EDE5;
            --sage-deep: #789B7C;
            --forest: #3E5C43;
            --forest-dark: #2F4A35;
            --forest-soft: #4F6353;
            --cream: #F7F2E8;
            --paper: #FFFFFF;
            --ink: #243528;
            --muted: #4F6353;
            --line: #E6DFCF;
            --deep: #17261B;
        }

        * { box-sizing: border-box; }

        body {
            min-height: 100vh;
            margin: 0;
            background: var(--cream);
            color: var(--ink);
            font-family: 'Nunito', sans-serif;
            font-size: 16px;
        }

        h1, h2, h3, h4, h5, .brand, .page-title { font-family: 'Fredoka', sans-serif; }

        a:focus-visible, button:focus-visible {
            outline: 3px solid var(--deep);
            outline-offset: 3px;
        }

        .ic {
            width: 20px; height: 20px; flex: none;
            fill: none; stroke: currentColor; stroke-width: 2;
            stroke-linecap: round; stroke-linejoin: round;
        }
        .ic-fill { fill: currentColor; stroke: none; }

        /* TOPBAR */
        .topbar {
            position: sticky; top: 0; z-index: 20;
            background: rgb(255 255 255 / 92%);
            border-bottom: 1px solid var(--line);
            backdrop-filter: blur(14px);
        }
        .topbar-inner { min-height: 70px; }

        .brand {
            display: inline-flex; align-items: center; gap: 10px;
            color: var(--forest); font-size: 26px; font-weight: 600; text-decoration: none;
        }
        .brand-mark {
            display: grid; width: 40px; height: 40px; place-items: center;
            border-radius: 13px; background: var(--sage-deep); color: #fff;
            transition: transform .4s ease;
        }
        .brand:hover .brand-mark { transform: rotate(-12deg) scale(1.08); }

        .user-chip {
            display: flex; align-items: center; gap: 10px;
            padding: 4px 16px 4px 4px; border-radius: 999px; background: var(--cream);
        }
        .avatar {
            display: grid; width: 34px; height: 34px; place-items: center;
            border-radius: 50%; background: var(--sage-deep); color: var(--deep);
            font: 600 16px 'Fredoka', sans-serif;
        }
        .user-name { color: var(--deep); font-size: 14px; font-weight: 800; }

        .logout-button {
            min-height: 40px; padding: 0 20px;
            border: 2px solid var(--sage-deep); border-radius: 999px;
            background: #fff; color: var(--forest);
            font: 800 14px 'Nunito', sans-serif; cursor: pointer;
            transition: background .2s ease, color .2s ease, border-color .2s ease;
        }
        .logout-button:hover { border-color: var(--forest); background: var(--forest); color: #fff; }

        /* SIDEBAR */
        .dashboard-shell {
            display: grid;
            grid-template-columns: 268px minmax(0, 1fr);
            min-height: calc(100vh - 70px);
        }

        .sidebar {
            position: sticky; top: 70px; align-self: start;
            display: flex; flex-direction: column;
            height: calc(100vh - 70px); overflow-y: auto;
            padding: 28px 16px 20px;
            border-right: 1px solid var(--line);
            background: #fff;
        }

        .sidebar-label { margin: 0 0 12px 14px; color: var(--forest-soft); font-size: 13px; font-weight: 800; }

        .side-nav { display: flex; flex-direction: column; gap: 6px; }

        .sidebar-link {
            display: flex; min-height: 48px; align-items: center; gap: 12px;
            padding: 0 14px; border-radius: 16px;
            color: var(--forest-soft); font-size: 15px; font-weight: 700; text-decoration: none;
            transition: background .2s ease, color .2s ease, transform .2s ease;
        }
        .sidebar-link:hover { background: var(--cream); color: var(--forest); transform: translateX(4px); }
        .sidebar-link.active { background: var(--sage-deep); color: var(--deep); }

        /* penanda cakar di menu yang sedang dibuka */
        .sidebar-link.active::after {
            width: 18px; height: 18px; margin-left: auto; content: '';
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%2317261B'%3E%3Ccircle cx='6' cy='11' r='2.4'/%3E%3Ccircle cx='10' cy='6.5' r='2.4'/%3E%3Ccircle cx='14.5' cy='6.5' r='2.4'/%3E%3Ccircle cx='18.5' cy='11' r='2.4'/%3E%3Cpath d='M12 12c-3 0-6 3-6 5.5S8 20 9 19.7c1-.3 2-.5 3-.5s2 .2 3 .5c1 .3 3-.2 3-2.2S15 12 12 12z'/%3E%3C/svg%3E") center / contain no-repeat;
        }

        .sidebar-icon {
            display: grid; width: 32px; height: 32px; flex: 0 0 auto; place-items: center;
            border-radius: 11px; background: var(--sage); color: var(--forest);
            transition: transform .25s ease;
        }
        .sidebar-link:hover .sidebar-icon { transform: rotate(-10deg) scale(1.1); }
        .sidebar-link.active .sidebar-icon { background: #fff; }
        .t2 .sidebar-icon { background: #EEF0D6; }
        .t3 .sidebar-icon { background: #F7DDD0; }
        .t4 .sidebar-icon { background: #E1ECF0; }
        .t5 .sidebar-icon { background: #EEF0D6; }
        .sidebar-link.active .sidebar-icon { background: #fff; }

        .side-card {
            margin-top: auto; padding: 20px 18px;
            border-radius: 22px; background: var(--sage); text-align: center;
        }
        .side-pets { display: flex; justify-content: center; margin-bottom: 12px; }
        .side-pets .photo {
            position: relative; width: 62px; height: 62px; overflow: hidden;
            border: 3px solid #fff; border-radius: 50%; background: var(--sage-deep); isolation: isolate;
            animation: float 4.5s ease-in-out infinite;
        }
        .side-pets .photo + .photo { margin-left: -14px; animation-delay: -2.2s; }
        .photo img { position: relative; z-index: 1; display: block; width: 100%; height: 100%; object-fit: cover; object-position: center 30%; }
        .photo .ph-paw { position: absolute; inset: 0; margin: auto; width: 50%; height: 50%; fill: #fff; opacity: .6; }
        .side-card h2 { margin: 0 0 4px; color: var(--deep); font-size: 20px; font-weight: 600; }
        .side-card p { margin: 0 0 14px; color: var(--deep); font-size: 14px; font-weight: 700; line-height: 1.5; }
        .side-card .button { width: 100%; min-height: 42px; font-size: 14px; }

        /* KONTEN */
        .workspace { min-width: 0; padding: 36px clamp(18px, 4vw, 54px) 60px; }
        .workspace-inner { max-width: 1120px; margin: 0 auto; animation: rise .5s both; }

        .page-title {
            margin: 0; color: var(--deep);
            font-size: clamp(28px, 3.4vw, 38px); font-weight: 600; line-height: 1.15;
        }
        .page-subtitle { margin: 8px 0 26px; color: var(--muted); font-size: 16px; line-height: 1.7; }

        .panel {
            border: 1px solid var(--line); border-radius: 24px; background: #fff;
            box-shadow: 0 8px 24px rgb(62 92 67 / 8%);
        }

        .button {
            display: inline-flex; min-height: 44px; align-items: center; justify-content: center; gap: 8px;
            padding: 0 22px; border: 2px solid var(--forest); border-radius: 999px;
            background: var(--forest); color: #fff;
            font: 800 15px 'Nunito', sans-serif; text-decoration: none; cursor: pointer;
            transition: transform .25s ease, box-shadow .25s ease, background .25s ease;
        }
        .button:hover {
            transform: translateY(-3px);
            border-color: var(--forest-dark); background: var(--forest-dark); color: #fff;
            box-shadow: 0 10px 22px rgb(47 74 53 / 25%);
        }
        .button-outline { border-color: var(--sage-deep); background: #fff; color: var(--forest); }
        .button-outline:hover { border-color: var(--forest); background: var(--cream); color: var(--forest-dark); box-shadow: none; }

        /* NOTIFIKASI */
        .alert {
            display: flex; align-items: center; gap: 12px;
            padding: 14px 18px; border: 0; border-radius: 18px;
            font-size: 15px; font-weight: 700;
            transition: opacity .4s ease, transform .4s ease;
        }
        .alert.is-hidden { opacity: 0; transform: translateY(-8px); }
        .alert-success { background: #DCEBDD; color: var(--forest-dark); }
        .alert-warning { background: #FFF1D6; color: #6B4A0B; }
        .alert-close {
            margin-left: auto; padding: 0 4px; border: 0; background: none;
            color: inherit; font-size: 24px; line-height: 1; cursor: pointer;
        }

        /* TEMA KOMPONEN BOOTSTRAP UNTUK HALAMAN ANAK */
        .btn { border-radius: 999px; font-weight: 800; }
        .btn-primary, .btn-success {
            --bs-btn-bg: var(--forest); --bs-btn-border-color: var(--forest);
            --bs-btn-hover-bg: var(--forest-dark); --bs-btn-hover-border-color: var(--forest-dark);
            --bs-btn-active-bg: var(--forest-dark); --bs-btn-active-border-color: var(--forest-dark);
            --bs-btn-disabled-bg: var(--forest); --bs-btn-disabled-border-color: var(--forest);
        }
        .card { border: 0; border-radius: 24px; box-shadow: 0 8px 24px rgb(62 92 67 / 8%); }
        .table thead th { border-bottom: 0; background: var(--sage); color: var(--deep); font-weight: 800; }
        .form-control, .form-select { border: 2px solid var(--line); border-radius: 14px; }
        .form-control:focus, .form-select:focus {
            border-color: var(--sage-deep); box-shadow: 0 0 0 .25rem rgb(120 155 124 / 30%);
        }
        .form-check-input:checked { border-color: var(--forest); background-color: var(--forest); }

        @keyframes rise { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-5px); } }

        @media (max-width: 767px) {
            .dashboard-shell { grid-template-columns: 1fr; }

            .sidebar {
                position: static; height: auto; overflow: visible;
                padding: 10px 14px; border-right: 0; border-bottom: 1px solid var(--line);
            }
            .sidebar-label, .side-card { display: none; }

            .side-nav { flex-direction: row; gap: 8px; overflow-x: auto; }
            .sidebar-link { flex: 0 0 auto; min-height: 42px; padding: 0 14px; white-space: nowrap; }
            .sidebar-link:hover { transform: none; }
            .sidebar-link.active::after { display: none; }

            .workspace { padding-top: 25px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
        }
    </style>

    @stack('styles')
</head>
<body>

<svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <symbol id="paw" viewBox="0 0 24 24"><circle cx="6" cy="11" r="2.4"/><circle cx="10" cy="6.5" r="2.4"/><circle cx="14.5" cy="6.5" r="2.4"/><circle cx="18.5" cy="11" r="2.4"/><path d="M12 12c-3 0-6 3-6 5.5S8 20 9 19.7c1-.3 2-.5 3-.5s2 .2 3 .5c1 .3 3-.2 3-2.2S15 12 12 12z"/></symbol>
    <symbol id="i-home" viewBox="0 0 24 24"><path d="M4 11l8-7 8 7v9H4z"/><path d="M10 20v-6h4v6"/></symbol>
    <symbol id="i-grid" viewBox="0 0 24 24"><rect x="4" y="4" width="7" height="7" rx="1.5"/><rect x="13" y="4" width="7" height="7" rx="1.5"/><rect x="4" y="13" width="7" height="7" rx="1.5"/><rect x="13" y="13" width="7" height="7" rx="1.5"/></symbol>
    <symbol id="i-heart" viewBox="0 0 24 24"><path d="M12 21s-8-5.2-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 10c0 5.8-8 11-8 11z"/></symbol>
    <symbol id="i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
    <symbol id="i-list" viewBox="0 0 24 24"><rect x="6" y="4" width="12" height="17" rx="2"/><path d="M9 4h6v3H9zM9 12h6M9 16h4"/></symbol>
    <symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></symbol>
    <symbol id="i-check" viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"/></symbol>
    <symbol id="i-alert" viewBox="0 0 24 24"><path d="M12 4l9 16H3z"/><path d="M12 10v4M12 17.5v.5"/></symbol>
</svg>

<header class="topbar">
    <div class="container-fluid px-3 px-md-4 topbar-inner d-flex align-items-center justify-content-between">
        <a class="brand" href="{{ route('home') }}">
            <span class="brand-mark" aria-hidden="true"><svg class="ic ic-fill"><use href="#paw"/></svg></span>PetCare
        </a>

        <div class="d-flex align-items-center gap-3">
            <div class="user-chip">
                <span class="avatar" aria-hidden="true">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                <span class="user-name d-none d-sm-inline">{{ auth()->user()->name }}</span>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout-button" type="submit">Keluar</button>
            </form>
        </div>
    </div>
</header>

<div class="dashboard-shell">
    <aside class="sidebar" aria-label="Navigasi dashboard">
        <p class="sidebar-label">Akun saya</p>

        <nav class="side-nav">
            <a class="sidebar-link" href="{{ route('home') }}">
                <span class="sidebar-icon" aria-hidden="true"><svg class="ic"><use href="#i-home"/></svg></span>Beranda
            </a>

            <a class="sidebar-link t2 {{ request()->routeIs('user.dashboard') ? 'active' : '' }}"
               href="{{ route('user.dashboard') }}"
               aria-current="{{ request()->routeIs('user.dashboard') ? 'page' : 'false' }}">
                <span class="sidebar-icon" aria-hidden="true"><svg class="ic"><use href="#i-grid"/></svg></span>Dashboard
            </a>

            <a class="sidebar-link t3 {{ request()->routeIs('user.adoptions.*') ? 'active' : '' }}"
               href="{{ route('user.adoptions.index') }}"
               aria-current="{{ request()->routeIs('user.adoptions.*') ? 'page' : 'false' }}">
                <span class="sidebar-icon" aria-hidden="true"><svg class="ic"><use href="#i-heart"/></svg></span>Pengajuan Saya
            </a>

            <a class="sidebar-link t4 {{ request()->routeIs('user.animal-posts.create') ? 'active' : '' }}"
               href="{{ route('user.animal-posts.create') }}"
               aria-current="{{ request()->routeIs('user.animal-posts.create') ? 'page' : 'false' }}">
                <span class="sidebar-icon" aria-hidden="true"><svg class="ic"><use href="#i-plus"/></svg></span>Posting Hewan
            </a>

            <a class="sidebar-link t5 {{ request()->routeIs('user.animal-posts.index') ? 'active' : '' }}"
               href="{{ route('user.animal-posts.index') }}"
               aria-current="{{ request()->routeIs('user.animal-posts.index') ? 'page' : 'false' }}">
                <span class="sidebar-icon" aria-hidden="true"><svg class="ic"><use href="#i-list"/></svg></span>Postingan Saya
            </a>

            <a class="sidebar-link" href="{{ route('catalog') }}">
                <span class="sidebar-icon" aria-hidden="true"><svg class="ic"><use href="#i-search"/></svg></span>Cari Anabul
            </a>
        </nav>

        {{-- Foto memakai file yang sama dengan beranda (public/images). Jika belum ada, tampil ikon cakar. --}}
        <div class="side-card">
            <div class="side-pets">
                <figure class="photo m-0">
                    <svg class="ph-paw" aria-hidden="true"><use href="#paw"/></svg>
                    <img src="{{ asset('images/kucing-1.jpg') }}" alt="Kucing" onerror="this.hidden=true">
                </figure>
                <figure class="photo m-0">
                    <svg class="ph-paw" aria-hidden="true"><use href="#paw"/></svg>
                    <img src="{{ asset('images/anjing-1.jpg') }}" alt="Anjing" onerror="this.hidden=true">
                </figure>
            </div>
            <h2>Halo, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}!</h2>
            <p>Ada sahabat berbulu yang menunggu rumah barunya.</p>
            <a class="button" href="{{ route('catalog') }}">Cari Anabul</a>
        </div>
    </aside>

    <main class="workspace">
        <div class="workspace-inner">
            @if (session('success'))
                <div class="alert alert-success" role="status">
                    <svg class="ic" aria-hidden="true"><use href="#i-check"/></svg>
                    <span>{{ session('success') }}</span>
                    <button class="alert-close" type="button" aria-label="Tutup pesan">&times;</button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-warning" role="alert">
                    <svg class="ic" aria-hidden="true"><use href="#i-alert"/></svg>
                    <span>{{ session('error') }}</span>
                    <button class="alert-close" type="button" aria-label="Tutup pesan">&times;</button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    function hide(alertBox) {
        alertBox.classList.add('is-hidden');
        setTimeout(function () { alertBox.remove(); }, 400);
    }

    document.querySelectorAll('.alert-close').forEach(function (button) {
        button.addEventListener('click', function () { hide(button.closest('.alert')); });
    });

    // Pesan sukses hilang sendiri setelah 6 detik
    document.querySelectorAll('.alert-success').forEach(function (box) {
        setTimeout(function () { if (document.body.contains(box)) hide(box); }, 6000);
    });
});
</script>

@stack('scripts')
</body>
</html>