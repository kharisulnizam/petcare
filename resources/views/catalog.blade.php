<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#F7F2E8">
    <title>Cari Anabul | PetCare</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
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
        html { scroll-behavior: smooth; }

        body {
            min-height: 100vh; margin: 0;
            background: var(--cream); color: var(--ink);
            font-family: 'Nunito', sans-serif; font-size: 16px;
        }

        h1, h2, h3, .brand { font-family: 'Fredoka', sans-serif; }

        a:focus-visible, button:focus-visible, select:focus-visible, input:focus-visible {
            outline: 3px solid var(--deep); outline-offset: 3px;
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
            color: var(--forest); font-size: 26px; font-weight: 600;
            text-decoration: none; white-space: nowrap;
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

        /* SIDEBAR (sama dengan layout dashboard user) */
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
            border-right: 1px solid var(--line); background: #fff;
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
        .t2 .sidebar-icon { background: #EEF0D6; }
        .t3 .sidebar-icon { background: #F7DDD0; }
        .t4 .sidebar-icon { background: #E1ECF0; }
        .t5 .sidebar-icon { background: #EEF0D6; }
        .sidebar-link.active .sidebar-icon { background: #fff; }

        .side-card { margin-top: auto; padding: 20px 18px; border-radius: 22px; background: var(--sage); text-align: center; }
        .side-pets { display: flex; justify-content: center; margin-bottom: 12px; }
        .side-pets .photo {
            position: relative; width: 62px; height: 62px; margin: 0; overflow: hidden;
            border: 3px solid #fff; border-radius: 50%; background: var(--sage-deep); isolation: isolate;
            animation: float 4.5s ease-in-out infinite;
        }
        .side-pets .photo + .photo { margin-left: -14px; animation-delay: -2.2s; }
        .photo img { position: relative; z-index: 1; display: block; width: 100%; height: 100%; object-fit: cover; object-position: center 30%; }
        .ph-paw { position: absolute; inset: 0; margin: auto; width: 50%; height: 50%; fill: #fff; opacity: .6; }
        .side-card h2 { margin: 0 0 4px; color: var(--deep); font-size: 20px; font-weight: 600; }
        .side-card p { margin: 0 0 14px; color: var(--deep); font-size: 14px; font-weight: 700; line-height: 1.5; }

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
        .side-card .button { width: 100%; min-height: 42px; font-size: 14px; }

        /* KATALOG */
        .catalog-main { min-width: 0; padding: 36px clamp(18px, 4vw, 54px) 60px; }
        .workspace-inner { max-width: 1120px; margin: 0 auto; }

        .catalog-header { position: relative; margin-bottom: 28px; }
        .catalog-header::after {
            position: absolute; top: -60px; right: -40px; z-index: -1;
            width: 220px; height: 220px; border-radius: 50%;
            background: rgb(120 155 124 / 18%); content: '';
        }
        .eyebrow {
            display: inline-flex; align-items: center; gap: 8px;
            margin: 0 0 12px; padding: 5px 14px; border-radius: 999px;
            background: #fff; color: var(--forest); font-size: 14px; font-weight: 800;
        }
        .eyebrow .ic { width: 15px; height: 15px; color: var(--sage-deep); }
        h1 {
            margin: 0; color: var(--deep);
            font-size: clamp(32px, 4.2vw, 46px); font-weight: 600; line-height: 1.12;
        }
        .intro { margin: 10px 0 0; max-width: 560px; color: var(--muted); font-size: 17px; line-height: 1.7; }

        .filter-panel {
            display: grid;
            grid-template-columns: minmax(200px, 1.2fr) minmax(150px, .6fr) minmax(165px, .7fr) auto;
            gap: 10px; margin-bottom: 18px; padding: 12px;
            border: 1px solid var(--line); border-radius: 28px; background: #fff;
            box-shadow: 0 8px 24px rgb(62 92 67 / 8%);
        }
        .search-box { position: relative; }
        .search-box .ic { position: absolute; top: 50%; left: 16px; color: var(--forest-soft); transform: translateY(-50%); pointer-events: none; }
        .filter-control {
            width: 100%; min-height: 48px;
            border: 2px solid var(--line); border-radius: 999px; background: var(--cream);
            color: var(--ink); font: 700 15px 'Nunito', sans-serif;
        }
        input.filter-control { padding: 0 18px 0 44px; }
        select.filter-control { padding: 0 34px 0 18px; }
        .filter-control:focus { border-color: var(--sage-deep); background: #fff; box-shadow: 0 0 0 .25rem rgb(120 155 124 / 30%); outline: none; }
        .filter-submit {
            min-height: 48px; padding: 0 26px; border: 2px solid var(--forest); border-radius: 999px;
            background: var(--forest); color: #fff; font: 800 15px 'Nunito', sans-serif; cursor: pointer;
            transition: transform .25s ease, background .25s ease, box-shadow .25s ease;
        }
        .filter-submit:hover { transform: translateY(-2px); background: var(--forest-dark); border-color: var(--forest-dark); box-shadow: 0 8px 18px rgb(47 74 53 / 25%); }

        .result-count {
            display: inline-block; margin: 0 0 18px; padding: 4px 14px; border-radius: 999px;
            background: var(--sage); color: var(--forest-dark); font-size: 14px; font-weight: 800;
        }

        .pet-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 20px; }

        .pet-card {
            overflow: hidden; border: 1px solid var(--line); border-radius: 24px; background: #fff;
            box-shadow: 0 8px 24px rgb(62 92 67 / 8%);
            transition: transform .3s ease, box-shadow .3s ease;
            animation: rise .5s both;
        }
        .pet-card:nth-child(2) { animation-delay: .06s; }
        .pet-card:nth-child(3) { animation-delay: .12s; }
        .pet-card:nth-child(4) { animation-delay: .18s; }
        .pet-card:nth-child(5) { animation-delay: .24s; }
        .pet-card:nth-child(6) { animation-delay: .3s; }
        .pet-card:nth-child(n+7) { animation-delay: .36s; }
        .pet-card:hover { transform: translateY(-6px); box-shadow: 0 18px 38px rgb(62 92 67 / 16%); }

        .pet-photo { position: relative; overflow: hidden; aspect-ratio: 1.1 / 1; background: var(--sage-deep); isolation: isolate; }
        .pet-photo img { position: relative; z-index: 1; width: 100%; height: 100%; object-fit: cover; object-position: center 30%; transition: transform .7s ease; }
        .pet-card:hover .pet-photo img { transform: scale(1.06); }
        .pet-type {
            position: absolute; top: 12px; left: 12px; z-index: 2;
            display: inline-flex; align-items: center; gap: 6px;
            padding: 5px 12px; border-radius: 999px; background: #fff;
            color: var(--forest-dark); font-size: 13px; font-weight: 800;
        }
        .pet-type .ic { width: 14px; height: 14px; color: var(--sage-deep); }

        .pet-info { padding: 18px 18px 20px; }
        .pet-name {
            overflow: hidden; margin: 0 0 2px; color: var(--deep);
            font-size: 22px; font-weight: 600; text-overflow: ellipsis; white-space: nowrap;
        }
        .pet-breed { margin: 0; color: var(--muted); font-size: 15px; }
        .pet-meta { display: flex; flex-wrap: wrap; gap: 8px; margin: 14px 0 16px; }
        .chip { padding: 4px 12px; border-radius: 999px; color: var(--deep); font-size: 13px; font-weight: 800; }
        .chip-jantan { background: #E1ECF0; }
        .chip-betina { background: #F7DDD0; }
        .chip-age { background: #EEF0D6; }
        .chip-age { background: #EEF0D6; }

/* STATUS KETERSEDIAAN HEWAN */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    width: fit-content;
    margin-top: 12px;
    padding: 6px 13px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 800;
}

.status-badge::before {
    content: '';
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: currentColor;
}

.status-available {
    background: #E2F3E5;
    color: #287A3D;
}

.status-unavailable {
    background: #FBE5E2;
    color: #B64236;
}

.pet-action.disabled {
    border-color: #D8D8D8;
    background: #EEEEEE;
    color: #888888;
    cursor: not-allowed;
}

        .pet-actions { display: flex; flex-wrap: wrap; gap: 8px; }
        .pet-action {
            display: flex; flex: 1 1 auto; min-height: 44px; align-items: center; justify-content: center;
            padding: 0 14px; border: 2px solid var(--sage-deep); border-radius: 999px;
            background: #fff; color: var(--forest);
            font: 800 14px 'Nunito', sans-serif; text-align: center; text-decoration: none; white-space: nowrap;
            transition: background .2s ease, color .2s ease, border-color .2s ease;
        }
        .pet-action:hover { border-color: var(--forest); background: var(--cream); color: var(--forest-dark); }
        .pet-action.primary { border-color: var(--forest); background: var(--forest); color: #fff; }
        .pet-action.primary:hover { border-color: var(--forest-dark); background: var(--forest-dark); }

        .empty-state {
            grid-column: 1 / -1; display: grid; justify-items: center; gap: 12px;
            padding: 56px 20px; border: 2px dashed var(--sage-deep); border-radius: 28px;
            background: #fff; color: var(--muted); font-size: 16px; font-weight: 700; text-align: center;
        }
        .empty-state .ic { width: 44px; height: 44px; color: var(--sage-deep); }

        @keyframes rise { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-5px); } }

        @media (max-width: 991px) {
            .filter-panel { grid-template-columns: 1fr 1fr; border-radius: 24px; }
            .search-box, .filter-submit { grid-column: 1 / -1; }
        }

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
            .catalog-main { padding: 25px 18px 48px; }
            .pet-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
            .pet-info { padding: 14px; }
            .pet-name { font-size: 19px; }
        }

        @media (max-width: 480px) {
            .pet-grid { grid-template-columns: 1fr; }
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after { animation: none !important; transition: none !important; }
        }
    </style>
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
    <aside class="sidebar" aria-label="Navigasi dashboard user">
        <p class="sidebar-label">Akun Saya</p>

        <nav class="side-nav">
            <a class="sidebar-link" href="{{ route('home') }}">
                <span class="sidebar-icon" aria-hidden="true"><svg class="ic"><use href="#i-home"/></svg></span>Beranda
            </a>
            <a class="sidebar-link t2" href="{{ route('user.dashboard') }}">
                <span class="sidebar-icon" aria-hidden="true"><svg class="ic"><use href="#i-grid"/></svg></span>Dashboard
            </a>
            <a class="sidebar-link t3" href="{{ route('user.adoptions.index') }}">
                <span class="sidebar-icon" aria-hidden="true"><svg class="ic"><use href="#i-heart"/></svg></span>Pengajuan Saya
            </a>
            <a class="sidebar-link t4" href="{{ route('user.animal-posts.create') }}">
                <span class="sidebar-icon" aria-hidden="true"><svg class="ic"><use href="#i-plus"/></svg></span>Posting Hewan
            </a>
            <a class="sidebar-link t5" href="{{ route('user.animal-posts.index') }}">
                <span class="sidebar-icon" aria-hidden="true"><svg class="ic"><use href="#i-list"/></svg></span>Postingan Saya
            </a>
            <a class="sidebar-link active" href="{{ route('catalog') }}" aria-current="page">
                <span class="sidebar-icon" aria-hidden="true"><svg class="ic"><use href="#i-search"/></svg></span>Cari Anabul
            </a>
        </nav>

        {{-- Foto memakai file yang sama dengan beranda (public/images). Jika belum ada, tampil ikon cakar. --}}
        <div class="side-card">
            <div class="side-pets">
                <figure class="photo">
                    <svg class="ph-paw" aria-hidden="true"><use href="#paw"/></svg>
                    <img src="{{ asset('images/kucing-1.jpg') }}" alt="Kucing" onerror="this.hidden=true">
                </figure>
                <figure class="photo">
                    <svg class="ph-paw" aria-hidden="true"><use href="#paw"/></svg>
                    <img src="{{ asset('images/anjing-1.jpg') }}" alt="Anjing" onerror="this.hidden=true">
                </figure>
            </div>
            <h2>Halo, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}!</h2>
            <p>Ada sahabat berbulu yang menunggu rumah barunya.</p>
            <a class="button" href="{{ route('catalog') }}">Cari Anabul</a>
        </div>
    </aside>

    <main class="catalog-main">
        <div class="workspace-inner">
            <header class="catalog-header">
                <p class="eyebrow"><svg class="ic ic-fill" aria-hidden="true"><use href="#paw"/></svg>Temukan teman seumur hidup</p>
                <h1>Cari Anabul</h1>
                <p class="intro">Kenali kucing dan anjing yang telah disetujui dan siap menemukan rumah penuh kasih.</p>
            </header>

            <form class="filter-panel" method="GET" action="{{ route('catalog') }}" aria-label="Cari dan filter hewan">
                <div class="search-box">
                    <svg class="ic" aria-hidden="true"><use href="#i-search"/></svg>
                    <input class="filter-control" name="search" value="{{ $search }}" placeholder="Cari nama atau ras hewan..." aria-label="Cari nama atau ras hewan">
                </div>

                <select class="filter-control" name="type" aria-label="Filter jenis hewan">
                    <option value="">Semua jenis</option>
                    @foreach (\App\Models\Animal::TYPES as $animalType)
                        <option value="{{ $animalType }}" @selected($type === $animalType)>{{ $animalType }}</option>
                    @endforeach
                </select>

                <select class="filter-control" name="gender" aria-label="Filter jenis kelamin">
                    <option value="">Semua kelamin</option>
                    @foreach (\App\Models\Animal::GENDERS as $animalGender)
                        <option value="{{ $animalGender }}" @selected($gender === $animalGender)>{{ $animalGender }}</option>
                    @endforeach
                </select>

                <button class="filter-submit" type="submit">Cari Anabul</button>
            </form>

            @if ($animals->isNotEmpty())
                <p class="result-count">Menampilkan {{ $animals->count() }} sahabat terbaru.</p>
            @endif

            <div class="pet-grid" id="petList">
                @forelse ($animals as $animal)
                    <article class="pet-card">
                        <div class="pet-photo">
                            <svg class="ph-paw" aria-hidden="true"><use href="#paw"/></svg>
                            <img src="{{ $animal->photo_url }}" alt="Foto {{ $animal->name }}" loading="lazy" onerror="this.hidden=true">
                            <span class="pet-type"><svg class="ic ic-fill" aria-hidden="true"><use href="#paw"/></svg>{{ $animal->type }}</span>
                        </div>

                     <div class="pet-info">
    <h2 class="pet-name">{{ $animal->name }}</h2>
    <p class="pet-breed">{{ $animal->breed ?: 'Ras campuran' }}</p>

    <div class="pet-meta">
        <span class="chip {{ $animal->gender === 'Jantan' ? 'chip-jantan' : 'chip-betina' }}">
            {{ $animal->gender === 'Jantan' ? '♂ Jantan' : '♀ Betina' }}
        </span>
        <span class="chip chip-age">{{ $animal->age }}</span>
    </div>

    @if ($animal->status === 'tersedia')
        <span class="status-badge status-available">Tersedia</span>
    @elseif ($animal->status === 'dalam proses adopsi')
        <span class="status-badge status-unavailable">Dalam Proses Adopsi</span>
    @else
        <span class="status-badge status-unavailable">Sudah Diadopsi</span>
    @endif

    <div class="pet-actions">
        <a class="pet-action" href="{{ route('animals.show', $animal) }}">Lihat Detail</a>

        @if ($animal->status === 'tersedia')
            <a class="pet-action primary" href="{{ route('adoptions.create', $animal) }}">Ajukan Adopsi</a>
        @else
            <span class="pet-action disabled">Tidak Bisa Diadopsi</span>
        @endif
    </div>
</div>
</article>
                @empty
                    <div class="empty-state">
                        <svg class="ic ic-fill" aria-hidden="true"><use href="#paw"/></svg>
                        Belum ada sahabat yang cocok dengan pencarian ini. Coba kata kunci atau filter lain.
                    </div>
                @endforelse
            </div>
        </div>
    </main>
</div>

</body>
</html>