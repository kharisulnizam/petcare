<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#F7F2E8">
    <title>PetCare | Setiap Hewan Berhak Punya Rumah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script>document.documentElement.classList.add('js');</script>

    <style>
        :root {
            --sage:#789B7C;
            --cream:#F7F2E8;
            --paper:#FFFFFF;
            --ink:#243528;
            --muted:#4F6353;
            --forest:#3E5C43;
            --forest-dark:#2F4A35;
            --deep:#17261B;
            --line:#E6DFCF;
        }

        * { box-sizing:border-box; }

        html { scroll-behavior:smooth; scroll-padding-top:90px; }

        body {
            margin:0;
            background:var(--paper);
            color:var(--ink);
            font:400 16px/1.65 'Nunito',sans-serif;
            overflow-x:hidden;
        }

        h1,h2,h3,.brand { font-family:'Fredoka',sans-serif; }
        a { color:inherit; }

        .ic {
            width:24px; height:24px; flex:none;
            fill:none; stroke:currentColor; stroke-width:2;
            stroke-linecap:round; stroke-linejoin:round;
        }
        .ic-fill { fill:currentColor; stroke:none; }

        a:focus-visible, button:focus-visible {
            outline:3px solid var(--deep);
            outline-offset:3px;
        }

        /* NAVBAR */
        .site-nav {
            position:sticky; top:0; z-index:100;
            background:rgb(255 255 255 / 92%);
            backdrop-filter:blur(14px);
            border-bottom:1px solid var(--line);
            transition:box-shadow .3s ease;
        }
        .site-nav.scrolled { box-shadow:0 8px 24px rgb(62 92 67 / 10%); }

        .nav-wrap {
            display:flex; align-items:center; justify-content:space-between;
            gap:16px; min-height:76px;
        }

        .brand {
            display:inline-flex; align-items:center; gap:10px;
            color:var(--forest); font-size:26px; font-weight:600; text-decoration:none;
        }
        .brand-mark {
            display:grid; width:40px; height:40px; place-items:center;
            border-radius:13px; background:var(--sage); color:#fff;
            transition:transform .4s ease;
        }
        .brand-mark .ic { width:20px; height:20px; }
        .brand:hover .brand-mark { transform:rotate(-12deg) scale(1.08); }

        .nav-links { display:flex; align-items:center; gap:26px; }
        .nav-links a:not(.button) {
            padding:6px 0; border-bottom:2px solid transparent;
            color:var(--ink); font-size:15px; font-weight:700; text-decoration:none;
            transition:border-color .2s ease;
        }
        .nav-links a:not(.button):hover { border-color:var(--sage); }

        .nav-toggle {
            display:none; width:44px; height:44px; place-items:center;
            border:2px solid var(--line); border-radius:14px;
            background:#fff; color:var(--forest); cursor:pointer;
        }

        /* BUTTON */
        .button {
            display:inline-flex; min-height:48px; align-items:center; justify-content:center; gap:8px;
            padding:0 26px; border:2px solid var(--forest); border-radius:999px;
            background:var(--forest); color:#fff;
            font:800 15px 'Nunito',sans-serif; text-decoration:none; cursor:pointer;
            transition:transform .25s ease,box-shadow .25s ease,background .25s ease;
        }
        .button:hover {
            transform:translateY(-3px);
            border-color:var(--forest-dark); background:var(--forest-dark); color:#fff;
            box-shadow:0 10px 22px rgb(47 74 53 / 25%);
        }
        .button-outline { border-color:var(--sage); background:#fff; color:var(--forest); }
        .button-outline:hover { border-color:var(--forest); background:var(--cream); color:var(--forest-dark); }
        .button-small { min-height:40px; padding:0 20px; font-size:14px; }

        /* PHOTO FRAME (foto asli; jika file belum ada, bingkai hijau tetap tampil rapi) */
        .photo {
            position:relative; margin:0; overflow:hidden;
            background:var(--sage); isolation:isolate;
        }
        .photo img {
            position:relative; z-index:1; display:block;
            width:100%; height:100%; object-fit:cover; object-position:center 30%;
        }
        .ph-paw {
            position:absolute; inset:0; margin:auto;
            width:26%; height:26%; fill:#fff; opacity:.45;
        }

        /* HERO */
        .hero { position:relative; overflow:hidden; background:var(--cream); }
        .hero::before {
            position:absolute; top:-190px; right:-170px;
            width:580px; height:580px; border-radius:50%;
            background:rgb(120 155 124 / 22%); content:'';
        }
        .hero-inner {
            position:relative;
            display:grid; grid-template-columns:1.02fr .98fr; align-items:center; gap:48px;
            min-height:660px; padding-top:56px; padding-bottom:64px;
        }
        .hero-content { animation:enter .8s both; }

        .tag {
            display:inline-flex; align-items:center; gap:8px;
            margin-bottom:22px; padding:6px 16px; border-radius:999px;
            background:#fff; color:var(--forest); font-size:14px; font-weight:800;
        }
        .tag .ic { width:16px; height:16px; color:var(--sage); }

        .hero h1 {
            max-width:620px; margin:0;
            color:var(--deep); font-size:clamp(40px,5.4vw,68px);
            font-weight:600; line-height:1.08; letter-spacing:-1px;
        }
        .hero-copy { max-width:480px; margin:22px 0 30px; color:var(--muted); font-size:17px; }
        .hero-actions { display:flex; flex-wrap:wrap; gap:12px; }
        .hero-caption { margin:28px 0 0; color:var(--muted); font-size:15px; }
        .hero-caption strong { color:var(--deep); }

        .collage {
            position:relative; width:min(100%,520px); aspect-ratio:1 / 1.08;
            margin-left:auto; animation:enter-right 1s .15s both;
        }
        .c-main {
            position:absolute; inset:0 0 12% 16%;
            border-radius:999px 999px 32px 32px;
            box-shadow:0 24px 50px rgb(23 38 27 / 22%);
        }
        .c-cat {
            position:absolute; left:0; bottom:0; z-index:2;
            width:46%; aspect-ratio:1;
            border:8px solid var(--cream); border-radius:50%;
            box-shadow:0 14px 30px rgb(23 38 27 / 22%);
            animation:float 5s ease-in-out infinite;
        }
        .c-chip {
            position:absolute; right:-4px; bottom:22%; z-index:3;
            display:inline-flex; align-items:center; gap:8px;
            padding:10px 18px; border-radius:999px;
            background:#fff; color:var(--forest); font-size:14px; font-weight:800;
            box-shadow:0 10px 26px rgb(23 38 27 / 16%);
            animation:float 4s 1s ease-in-out infinite;
        }
        .c-chip .ic { width:18px; height:18px; color:var(--sage); }
        .paw-trail { position:absolute; z-index:0; width:30px; height:30px; fill:var(--sage); opacity:.55; }

        /* SECTION */
        .section { padding:88px 0; }
        .section-kicker { margin:0 0 12px; color:var(--forest); font-size:15px; font-weight:800; }
        .section-title {
            margin:0; color:var(--deep);
            font-size:clamp(28px,3.4vw,42px); font-weight:600; line-height:1.2;
        }
        .section-copy { margin:0 0 16px; color:var(--muted); font-size:17px; line-height:1.85; }
        .section-heading { max-width:640px; margin-bottom:40px; }

        /* KATEGORI */
        .tiles { display:grid; grid-template-columns:1fr 1fr; gap:24px; }
        .tile {
            position:relative; display:block; min-height:420px;
            overflow:hidden; border-radius:32px; background:var(--sage);
            color:#fff; text-decoration:none;
        }
        .tile .photo { position:absolute; inset:0; }
        .tile img { transition:transform .8s ease; }
        .tile:hover img { transform:scale(1.06); }
        .tile-body {
            position:absolute; right:0; bottom:0; left:0; z-index:2;
            padding:90px 28px 28px;
            background:linear-gradient(to top,rgb(23 38 27 / 85%),rgb(23 38 27 / 0%));
        }
        .tile h3 { margin:0; font-size:36px; font-weight:600; }
        .tile p { margin:4px 0 16px; color:rgb(255 255 255 / 92%); }
        .pill {
            display:inline-flex; align-items:center; min-height:40px; padding:0 20px;
            border-radius:999px; background:#fff; color:var(--forest-dark);
            font-size:14px; font-weight:800;
        }

        /* TENTANG */
        .about { background:var(--cream); }
        .about-grid { display:grid; grid-template-columns:.9fr 1.1fr; align-items:center; gap:72px; }
        .about-photo { position:relative; }
        .about-photo::before {
            position:absolute; inset:22px -22px -22px 22px;
            border-radius:32px; background:var(--sage); opacity:.45; content:'';
        }
        .about-photo .photo { position:relative; z-index:1; aspect-ratio:4 / 5; border-radius:32px; }

        /* FITUR */
        .feature-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:18px; }
        .feature {
            padding:28px 24px; border-radius:24px; background:var(--cream);
            transition:transform .3s ease,box-shadow .3s ease;
        }
        .feature:hover { transform:translateY(-6px); box-shadow:0 18px 36px rgb(62 92 67 / 12%); }
        .feature-icon {
            display:grid; width:52px; height:52px; place-items:center;
            margin-bottom:22px; border-radius:16px; background:var(--sage); color:var(--deep);
        }
        .feature h3 { margin:0 0 8px; color:var(--deep); font-size:20px; font-weight:600; }
        .feature p { margin:0; color:var(--muted); font-size:15px; }

        /* LANGKAH */
        .steps { background:var(--cream); }
        .steps-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:24px; }
        .step { padding:32px 28px; border-radius:24px; background:#fff; }
        .step-no {
            display:grid; width:48px; height:48px; place-items:center;
            margin-bottom:20px; border-radius:50%; background:var(--sage); color:var(--deep);
            font:600 22px 'Fredoka',sans-serif;
        }
        .step h3 { margin:0 0 8px; color:var(--deep); font-size:21px; font-weight:600; }
        .step p { margin:0; color:var(--muted); font-size:15px; }

        /* CTA */
        .join-band {
            position:relative; display:flex; align-items:center; justify-content:space-between; gap:28px;
            overflow:hidden; padding:clamp(32px,5vw,56px);
            border-radius:32px; background:var(--sage);
        }
        .join-band .paw-trail { fill:#fff; opacity:.3; }
        .join-band > * { position:relative; z-index:1; }
        .join-band h2 { max-width:560px; margin:0; color:var(--deep); font-size:clamp(26px,3.2vw,38px); font-weight:600; line-height:1.2; }
        .join-band p { margin:10px 0 0; color:var(--deep); }
        .join-actions { display:flex; flex:0 0 auto; flex-wrap:wrap; gap:10px; }

        /* FOOTER */
        .footer { padding:44px 0 22px; background:var(--forest-dark); color:#fff; }
        .footer-top { display:flex; align-items:flex-start; justify-content:space-between; gap:28px; padding-bottom:28px; }
        .footer .brand { color:#fff; }
        .footer-copy { max-width:320px; margin:10px 0 0; color:rgb(255 255 255 / 75%); font-size:15px; }
        .footer-links { display:flex; flex-wrap:wrap; gap:22px; }
        .footer-links a { color:rgb(255 255 255 / 88%); font-size:15px; font-weight:700; text-decoration:none; }
        .footer-links a:hover { color:#fff; text-decoration:underline; }
        .footer-bottom {
            display:flex; justify-content:space-between; gap:15px;
            padding-top:18px; border-top:1px solid rgb(255 255 255 / 20%);
            color:rgb(255 255 255 / 70%); font-size:14px;
        }

        /* SCROLL REVEAL */
        .js .reveal { opacity:0; transform:translateY(28px); transition:opacity .7s ease,transform .7s ease; }
        .js .reveal.show { opacity:1; transform:none; }

        @keyframes enter { from { opacity:0; transform:translateX(-30px); } to { opacity:1; transform:none; } }
        @keyframes enter-right { from { opacity:0; transform:translateX(30px) scale(.96); } to { opacity:1; transform:none; } }
        @keyframes float { 0%,100% { transform:translateY(0); } 50% { transform:translateY(-10px); } }

        /* RESPONSIVE */
        @media (max-width:991px) {
            .nav-toggle { display:grid; }
            .nav-links {
                position:absolute; top:100%; right:0; left:0;
                display:none; flex-direction:column; align-items:flex-start; gap:14px;
                padding:18px 24px 24px; background:#fff; border-bottom:1px solid var(--line);
            }
            .site-nav.open .nav-links { display:flex; }
            .hero-inner { grid-template-columns:1fr; min-height:auto; gap:36px; padding-top:44px; }
            .collage { margin:0 auto; }
            .about-grid { grid-template-columns:1fr; gap:48px; }
            .feature-grid { grid-template-columns:repeat(2,1fr); }
        }

        @media (max-width:767px) {
            .section { padding:64px 0; }
            .tiles, .steps-grid { grid-template-columns:1fr; }
            .tile { min-height:340px; }
            .join-band, .footer-top, .footer-bottom { flex-direction:column; align-items:flex-start; }
        }

        @media (max-width:520px) {
            .feature-grid { grid-template-columns:1fr; }
            .c-chip { right:0; font-size:13px; }
        }

        @media (prefers-reduced-motion:reduce) {
            html { scroll-behavior:auto; }
            *, *::before, *::after { animation:none !important; transition:none !important; }
            .js .reveal { opacity:1; transform:none; }
        }
    </style>
</head>

<body>

<svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <symbol id="paw" viewBox="0 0 24 24"><circle cx="6" cy="11" r="2.4"/><circle cx="10" cy="6.5" r="2.4"/><circle cx="14.5" cy="6.5" r="2.4"/><circle cx="18.5" cy="11" r="2.4"/><path d="M12 12c-3 0-6 3-6 5.5S8 20 9 19.7c1-.3 2-.5 3-.5s2 .2 3 .5c1 .3 3-.2 3-2.2S15 12 12 12z"/></symbol>
    <symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></symbol>
    <symbol id="i-heart" viewBox="0 0 24 24"><path d="M12 21s-8-5.2-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 10c0 5.8-8 11-8 11z"/></symbol>
    <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></symbol>
    <symbol id="i-check" viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"/></symbol>
    <symbol id="i-menu" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16"/></symbol>
</svg>

@php
    // Tujuan tombol "jelajahi": admin ke dashboard, user ke katalog, tamu ke halaman masuk.
    $browseUrl = auth()->check()
        ? (auth()->user()->role === 'admin' ? route('admin.dashboard') : route('catalog'))
        : route('login');
@endphp

<header class="site-nav">
    <div class="container nav-wrap">
        <a class="brand" href="{{ route('home') }}">
            <span class="brand-mark"><svg class="ic ic-fill" aria-hidden="true"><use href="#paw"/></svg></span>PetCare
        </a>

        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="menu-utama" aria-label="Buka menu">
            <svg class="ic" aria-hidden="true"><use href="#i-menu"/></svg>
        </button>

        <nav class="nav-links" id="menu-utama" aria-label="Navigasi utama">
            @guest
                <a href="{{ route('home') }}">Beranda</a>
                <a href="#tentang">Tentang Kami</a>
                <a href="#cara-adopsi">Cara Adopsi</a>
                <a href="{{ route('login') }}"></a>
                
            @else
                <a href="{{ route('home') }}"></a>

                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}"></a>
                    <a href="{{ route('admin.animals.index') }}"></a>
                    <a href="{{ route('admin.adoptions.index') }}"></a>
                    <a href="{{ route('admin.animal-posts.index') }}"></a>
                @else
                    <a href="{{ route('catalog') }}"></a>
                    <a href="{{ route('user.dashboard') }}"></a>
                    <a href="{{ route('user.adoptions.index') }}"></a>
                    <a href="{{ route('user.animal-posts.create') }}"></a>
                    <a href="{{ route('user.animal-posts.index') }}"></a>
                @endif

                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button class="button button-small button-outline" type="submit">Keluar</button>
                </form>
            @endguest
        </nav>
    </div>
</header>

<main>
    <section class="hero">
        <div class="container hero-inner">

            <div class="hero-content">
                <span class="tag"><svg class="ic ic-fill" aria-hidden="true"><use href="#paw"/></svg>Teman baik dimulai dari rumah</span>

                <h1>Setiap hewan berhak punya rumah.</h1>

                <p class="hero-copy">
                    PetCare mempertemukan kucing dan anjing yang membutuhkan rumah
                    dengan orang-orang yang siap menyayangi mereka. Temukan kisah
                    baru, atau bantu seekor hewan menemukan keluarganya.
                </p>

                <div class="hero-actions">
                    @guest
                        <a class="button" href="{{ route('login') }}">Masuk</a>
                        <a class="button button-outline" href="{{ route('register') }}">Daftar Sekarang</a>
                    @else
                        <a class="button" href="{{ $browseUrl }}">
                            {{ auth()->user()->role === 'admin' ? 'Dashboard Admin' : 'Cari Anabul' }}
                        </a>

                        @if (auth()->user()->role === 'user')
                            <a class="button button-outline" href="{{ route('user.animal-posts.create') }}">Posting Hewan</a>
                        @endif
                    @endguest
                </div>

                <p class="hero-caption">
                    <strong>Lebih dari sekadar adopsi.</strong>
                    Awal dari persahabatan seumur hidup.
                </p>
            </div>

            {{-- FOTO ASLI: simpan di public/images/ --}}
            <div class="collage" role="group" aria-label="Foto kucing dan anjing sahabat PetCare">
                <svg class="paw-trail" style="left:2%;top:6%;transform:rotate(-18deg)" aria-hidden="true"><use href="#paw"/></svg>
                <svg class="paw-trail" style="right:0;top:2%;transform:rotate(14deg)" aria-hidden="true"><use href="#paw"/></svg>

                <figure class="photo c-main">
                    <svg class="ph-paw" aria-hidden="true"><use href="#paw"/></svg>
                    <img src="{{ asset('https://i.pinimg.com/736x/d5/eb/64/d5eb64fea18d1f945d988eaf56dcb46f.jpg') }}" alt="Anjing yang menunggu diadopsi" fetchpriority="high" onerror="this.hidden=true">
                </figure>

                <figure class="photo c-cat">
                    <svg class="ph-paw" aria-hidden="true"><use href="#paw"/></svg>
                    <img src="{{ asset('https://i.pinimg.com/1200x/28/94/0f/28940f60beea232f6175815376193a93.jpg') }}" alt="Kucing yang menunggu diadopsi" onerror="this.hidden=true">
                </figure>

                <span class="c-chip"><svg class="ic ic-fill" aria-hidden="true"><use href="#paw"/></svg>Menunggu rumah baru</span>
            </div>

        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-heading reveal">
                <p class="section-kicker">Pilih sahabatmu</p>
                <h2 class="section-title">Kucing atau anjing, semuanya menunggu dipeluk.</h2>
            </div>

            <div class="tiles">
                <a class="tile reveal" href="{{ $browseUrl }}">
                    <figure class="photo">
                        <svg class="ph-paw" aria-hidden="true"><use href="#paw"/></svg>
                        <img src="{{ asset('https://i.pinimg.com/736x/c7/19/f4/c719f4a3e50c92117b2282e492ab7b88.jpg') }}" alt="Kucing yang siap diadopsi" loading="lazy" onerror="this.hidden=true">
                    </figure>
                    <div class="tile-body">
                        <h3>Kucing</h3>
                        <p>Manis, mandiri, dan penyayang.</p>
                        <span class="pill">Lihat kucing</span>
                    </div>
                </a>

                <a class="tile reveal" href="{{ $browseUrl }}">
                    <figure class="photo">
                        <svg class="ph-paw" aria-hidden="true"><use href="#paw"/></svg>
                        <img src="{{ asset('https://i.pinimg.com/736x/65/9d/d8/659dd82aedbf968f1cb6fb69a5fdc5a7.jpg') }}" alt="Anjing yang siap diadopsi" loading="lazy" onerror="this.hidden=true">
                    </figure>
                    <div class="tile-body">
                        <h3>Anjing</h3>
                        <p>Setia, ceria, dan selalu menyambutmu.</p>
                        <span class="pill">Lihat anjing</span>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <section class="section about" id="tentang">
        <div class="container about-grid">
            <div class="about-photo reveal">
                <figure class="photo">
                    <svg class="ph-paw" aria-hidden="true"><use href="#paw"/></svg>
                    <img src="{{ asset('https://i.pinimg.com/736x/d2/66/35/d2663588148a2b56c681dcf465d0d6d6.jpg') }}" alt="Kucing dan anjing bersama" loading="lazy" onerror="this.hidden=true">
                </figure>
            </div>

            <div class="reveal">
                <p class="section-kicker">Tentang PetCare</p>
                <h2 class="section-title mb-4">Satu rumah baru dapat mengubah seluruh hidupnya.</h2>

                <p class="section-copy">
                    PetCare adalah platform yang mempertemukan hewan yang membutuhkan
                    rumah dengan calon adopter yang siap memberikan perawatan dan kasih sayang.
                </p>

                <p class="section-copy mb-0">
                    Melalui proses posting dan pemeriksaan admin, informasi hewan
                    ditinjau sebelum ditampilkan. Calon adopter dapat mengenal hewan,
                    mengirim pengajuan, dan memantau kabarnya melalui akun PetCare.
                </p>
            </div>
        </div>
    </section>

    <section class="section" id="fitur">
        <div class="container">
            <div class="section-heading reveal">
                <p class="section-kicker">Ruang untuk saling membantu</p>
                <h2 class="section-title">Satu tempat, banyak cara untuk peduli.</h2>
                <p class="section-copy mt-3 mb-0">Dari menemukan teman sampai membantu hewan lain mendapatkan rumah.</p>
            </div>

            <div class="feature-grid">
                <article class="feature reveal">
                    <div class="feature-icon"><svg class="ic" aria-hidden="true"><use href="#i-search"/></svg></div>
                    <h3>Cari dan adopsi</h3>
                    <p>Kenali hewan yang sudah melalui pemeriksaan dan ajukan adopsi dengan mudah.</p>
                </article>

                <article class="feature reveal">
                    <div class="feature-icon"><svg class="ic" aria-hidden="true"><use href="#i-heart"/></svg></div>
                    <h3>Posting hewan</h3>
                    <p>Bantu hewan milikmu atau hewan terlantar menemukan calon adopter.</p>
                </article>

                <article class="feature reveal">
                    <div class="feature-icon"><svg class="ic" aria-hidden="true"><use href="#i-clock"/></svg></div>
                    <h3>Pantau pengajuan</h3>
                    <p>Lihat status dan catatan admin dari akunmu kapan saja.</p>
                </article>

                <article class="feature reveal">
                    <div class="feature-icon"><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg></div>
                    <h3>Persetujuan admin</h3>
                    <p>Postingan diperiksa sebelum dipublikasikan untuk menjaga kualitas informasi.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="section steps" id="cara-adopsi">
        <div class="container">
            <div class="section-heading reveal">
                <p class="section-kicker">Cara adopsi</p>
                <h2 class="section-title">Langkah sederhana menuju teman baru.</h2>
            </div>

            <div class="steps-grid">
                <article class="step reveal">
                    <div class="step-no">1</div>
                    <h3>Masuk dan temukan</h3>
                    <p>Buat akun, lalu jelajahi kucing dan anjing yang tersedia untuk diadopsi.</p>
                </article>

                <article class="step reveal">
                    <div class="step-no">2</div>
                    <h3>Ajukan dengan cerita</h3>
                    <p>Ceritakan tentang dirimu dan rumah yang akan menyambut sahabat baru.</p>
                </article>

                <article class="step reveal">
                    <div class="step-no">3</div>
                    <h3>Pantau kabar</h3>
                    <p>Tim PetCare akan meninjau pengajuan dan statusnya dapat kamu pantau dari dashboard.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="join-band reveal">
                <svg class="paw-trail" style="right:6%;top:14%;width:44px;height:44px;transform:rotate(16deg)" aria-hidden="true"><use href="#paw"/></svg>
                <svg class="paw-trail" style="right:16%;bottom:12%;width:34px;height:34px;transform:rotate(-12deg)" aria-hidden="true"><use href="#paw"/></svg>

                <div>
                    <h2>Siap membuka pintu untuk sebuah cerita baru?</h2>
                    <p>Bergabunglah bersama komunitas PetCare.</p>
                </div>

                <div class="join-actions">
                    @guest
                        <a class="button" href="{{ route('register') }}">Daftar Sekarang</a>
                        <a class="button button-outline" href="{{ route('login') }}">Masuk</a>
                    @else
                        <a class="button" href="{{ $browseUrl }}">
                            {{ auth()->user()->role === 'admin' ? 'Dashboard Admin' : 'Mulai Jelajahi' }}
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </section>
</main>

<footer class="footer">
    <div class="container">
        <div class="footer-top">
            <div>
                <a class="brand" href="{{ route('home') }}">
                    <span class="brand-mark"><svg class="ic ic-fill" aria-hidden="true"><use href="#paw"/></svg></span>PetCare
                </a>
                <p class="footer-copy">
                    Mempertemukan hewan yang membutuhkan rumah dengan keluarga
                    yang siap menyayangi.
                </p>
            </div>

            <nav class="footer-links" aria-label="Navigasi footer">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="#tentang">Tentang Kami</a>
                <a href="#cara-adopsi">Cara Adopsi</a>
                <a href="{{ route('login') }}">Masuk</a>
            </nav>
        </div>

        <div class="footer-bottom">
            <span>&copy; 2026 PetCare</span>
            <span>Peduli hewan, berbagi kasih.</span>
        </div>
    </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const navbar = document.querySelector('.site-nav');
    const toggle = document.querySelector('.nav-toggle');

    // Bayangan navbar saat halaman digulir
    function updateNavbar() {
        navbar.classList.toggle('scrolled', window.scrollY > 30);
    }
    updateNavbar();
    window.addEventListener('scroll', updateNavbar, { passive: true });

    // Menu di layar kecil
    toggle.addEventListener('click', function () {
        const open = navbar.classList.toggle('open');
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
    });

    // Elemen muncul saat masuk layar
    const items = document.querySelectorAll('.reveal');

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('show');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        items.forEach(function (item) { observer.observe(item); });
    } else {
        items.forEach(function (item) { item.classList.add('show'); });
    }
});
</script>

</body>
</html>
