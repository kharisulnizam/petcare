<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#F7F2E8">
    <title>@yield('title', 'Admin') | PetCare</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* Nama variabel lama dipertahankan agar halaman anak (child view) tetap cocok */
        :root {
            --sage: #E4EDE5;
            --sage-deep: #789B7C;
            --forest: #3E5C43;
            --forest-dark: #2F4A35;
            --forest-soft: #4F6353;
            --cream: #F7F2E8;
            --paper: #FFFFFF;
            --muted: #4F6353;
            --line: #E6DFCF;
            --deep: #17261B;
        }

        * { box-sizing: border-box; }

        body {
            min-height: 100vh;
            margin: 0;
            background: var(--cream);
            color: #243528;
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
        .admin-shell {
            display: grid;
            grid-template-columns: 268px minmax(0, 1fr);
            min-height: calc(100vh - 70px);
        }

        .admin-sidebar {
            position: sticky; top: 70px; align-self: start;
            display: flex; flex-direction: column;
            height: calc(100vh - 70px);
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

        .sidebar-icon {
            display: grid; width: 32px; height: 32px; flex: 0 0 auto; place-items: center;
            border-radius: 11px; background: var(--sage); color: var(--forest);
        }
        .sidebar-link.active .sidebar-icon { background: #fff; }

        .side-card {
            margin-top: auto; padding: 18px;
            border-radius: 22px; background: var(--sage); text-align: center;
        }
        .side-pets { display: flex; justify-content: center; margin-bottom: 12px; }
        .side-pets .photo {
            position: relative; width: 58px; height: 58px; overflow: hidden;
            border: 3px solid #fff; border-radius: 50%; background: var(--sage-deep); isolation: isolate;
        }
        .side-pets .photo + .photo { margin-left: -14px; }
        .photo img { position: relative; z-index: 1; display: block; width: 100%; height: 100%; object-fit: cover; object-position: center 30%; }
        .photo .ph-paw { position: absolute; inset: 0; margin: auto; width: 50%; height: 50%; fill: #fff; opacity: .6; }
        .side-card p { margin: 0; color: var(--deep); font-size: 14px; font-weight: 700; line-height: 1.5; }

        /* KONTEN */
        .admin-workspace { min-width: 0; padding: 36px clamp(18px, 4vw, 54px) 60px; }
        .admin-workspace-inner { max-width: 1180px; margin: 0 auto; animation: rise .5s both; }

        .page-title {
            margin: 0; color: var(--deep);
            font-size: clamp(28px, 3.4vw, 38px); font-weight: 600; line-height: 1.15;
        }
        .page-copy { margin: 8px 0 26px; color: var(--muted); font-size: 16px; }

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

        @media (max-width: 767px) {
            .admin-shell { grid-template-columns: 1fr; }

            .admin-sidebar {
                position: static; height: auto;
                padding: 10px 14px; border-right: 0; border-bottom: 1px solid var(--line);
            }
            .sidebar-label, .side-card { display: none; }

            .side-nav { flex-direction: row; gap: 8px; overflow-x: auto; }
            .sidebar-link { flex: 0 0 auto; min-height: 42px; padding: 0 14px; white-space: nowrap; }
            .sidebar-link:hover { transform: none; }

            .admin-workspace { padding-top: 25px; }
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
    <symbol id="i-heart" viewBox="0 0 24 24"><path d="M12 21s-8-5.2-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 10c0 5.8-8 11-8 11z"/></symbol>
    <symbol id="i-clipboard" viewBox="0 0 24 24"><rect x="6" y="4" width="12" height="17" rx="2"/><path d="M9 4h6v3H9zM9 12h6M9 16h4"/></symbol>
    <symbol id="i-globe" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3.5 3 14.5 0 18M12 3c-3 3.5-3 14.5 0 18"/></symbol>
    <symbol id="i-check" viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"/></symbol>
    <symbol id="i-alert" viewBox="0 0 24 24"><path d="M12 4l9 16H3z"/><path d="M12 10v4M12 17.5v.5"/></symbol>
</svg>

<header class="topbar">
    <div class="container-fluid px-3 px-md-4 topbar-inner d-flex align-items-center justify-content-between">
        <a class="brand" href="{{ route('admin.dashboard') }}">
            <span class="brand-mark" aria-hidden="true"><svg class="ic ic-fill"><use href="#paw"/></svg></span>
            PetCare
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

<div class="admin-shell">
    <aside class="admin-sidebar" aria-label="Navigasi admin">
        <p class="sidebar-label">Menu Admin</p>

        <nav class="side-nav">
            <a class="sidebar-link {{ request()->routeIs('admin.animals.*') ? 'active' : '' }}"
               href="{{ route('admin.animals.index') }}"
               aria-current="{{ request()->routeIs('admin.animals.*') ? 'page' : 'false' }}">
                <span class="sidebar-icon"><svg class="ic ic-fill" aria-hidden="true"><use href="#paw"/></svg></span>Kelola Anabul
            </a>

            <a class="sidebar-link {{ request()->routeIs('admin.adoptions.*') ? 'active' : '' }}"
               href="{{ route('admin.adoptions.index') }}"
               aria-current="{{ request()->routeIs('admin.adoptions.*') ? 'page' : 'false' }}">
                <span class="sidebar-icon"><svg class="ic" aria-hidden="true"><use href="#i-heart"/></svg></span>Kelola Pengajuan
            </a>

            <a class="sidebar-link {{ request()->routeIs('admin.animal-posts.*') ? 'active' : '' }}"
               href="{{ route('admin.animal-posts.index') }}"
               aria-current="{{ request()->routeIs('admin.animal-posts.*') ? 'page' : 'false' }}">
                <span class="sidebar-icon"><svg class="ic" aria-hidden="true"><use href="#i-clipboard"/></svg></span>Persetujuan Postingan
            </a>

            <a class="sidebar-link" href="{{ route('home') }}">
                <span class="sidebar-icon"><svg class="ic" aria-hidden="true"><use href="#i-globe"/></svg></span>Lihat Situs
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
            <p>Setiap pengajuan yang kamu proses membantu hewan menemukan rumah.</p>
        </div>
    </aside>

    <main class="admin-workspace">
        <div class="admin-workspace-inner">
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