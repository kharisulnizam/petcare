<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f6f7ef">
    <title>PetCare | Temukan sahabat yang menunggumu pulang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --sage: #dce8d7;
            --sage-deep: #7f9b7c;
            --forest: #284638;
            --forest-soft: #486654;
            --cream: #f6f7ef;
            --paper: #fffefa;
            --ink: #263c31;
            --muted: #748176;
            --line: #e8ebe1;
            --peach: #e5a984;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { margin: 0; background: var(--paper); color: var(--ink); font-family: 'Poppins', sans-serif; }
        a { color: inherit; }
        .site-nav { position: sticky; top: 0; z-index: 20; background: rgb(255 254 250 / 94%); border-bottom: 1px solid rgb(40 70 56 / 8%); backdrop-filter: blur(14px); }
        .nav-wrap { min-height: 76px; }
        .brand { display: inline-flex; align-items: center; gap: 10px; color: var(--forest); font-size: 22px; font-weight: 800; text-decoration: none; }
        .brand-mark { display: grid; width: 38px; height: 38px; place-items: center; border-radius: 13px; background: var(--sage); font-size: 20px; }
        .nav-links { display: flex; align-items: center; gap: 28px; }
        .nav-links > a:not(.button) { color: var(--forest-soft); font-size: 13px; font-weight: 500; text-decoration: none; transition: color .2s ease; }
        .nav-links > a:not(.button):hover { color: var(--sage-deep); }
        .button { display: inline-flex; min-height: 46px; align-items: center; justify-content: center; gap: 9px; padding: 0 21px; border: 1px solid transparent; border-radius: 6px; background: var(--forest); color: white; font: inherit; font-size: 13px; font-weight: 600; text-decoration: none; transition: background .2s ease, transform .2s ease; }
        .button:hover { transform: translateY(-2px); background: #355b46; color: white; }
        .button-light { border-color: rgb(40 70 56 / 22%); background: transparent; color: var(--forest); }
        .button-light:hover { background: white; color: var(--forest); }
        .button-small { min-height: 39px; padding: 0 15px; font-size: 12px; }
        .hero { position: relative; overflow: hidden; background: var(--cream); }
        .hero::after { position: absolute; right: 0; bottom: 0; left: 0; height: 1px; background: var(--line); content: ''; }
        .hero-inner { display: grid; min-height: 610px; grid-template-columns: 1fr 1fr; align-items: center; gap: 48px; padding-top: 54px; padding-bottom: 68px; }
        .eyebrow { display: inline-flex; align-items: center; gap: 9px; margin-bottom: 21px; color: var(--forest-soft); font-size: 11px; font-weight: 700; text-transform: uppercase; }
        .eyebrow::before { width: 25px; height: 1px; background: var(--peach); content: ''; }
        .hero h1 { max-width: 620px; margin: 0; color: var(--forest); font-size: clamp(42px, 5vw, 66px); font-weight: 700; line-height: 1.14; }
        .hero h1 span { color: var(--sage-deep); }
        .hero-copy { max-width: 475px; margin: 22px 0 28px; color: var(--muted); font-size: 14px; line-height: 1.9; }
        .hero-actions { display: flex; flex-wrap: wrap; gap: 11px; }
        .hero-note { display: flex; align-items: center; gap: 12px; margin-top: 34px; color: var(--muted); font-size: 11px; }
        .note-dots { display: flex; padding-left: 3px; }
        .note-dots span { width: 24px; height: 24px; margin-left: -4px; border: 2px solid var(--cream); border-radius: 50%; background: var(--sage); }
        .note-dots span:nth-child(2) { background: #e8cdb5; }
        .note-dots span:nth-child(3) { background: #c4d2c0; }
        .hero-visual { position: relative; min-height: 460px; }
        .hero-image-frame { position: absolute; inset: 5px 25px 15px 20px; overflow: hidden; border-radius: 47% 47% 8px 8px; background: #dfe8dc; }
        .hero-image-frame img { width: 100%; height: 100%; object-fit: cover; object-position: center; }
        .hero-image-frame::after { position: absolute; inset: 35% 0 0; background: linear-gradient(transparent, rgb(26 48 36 / 38%)); content: ''; }
        .image-caption { position: absolute; z-index: 1; right: 48px; bottom: 37px; left: 48px; color: white; }
        .image-caption small { display: block; margin-bottom: 5px; font-size: 10px; opacity: .84; }
        .image-caption strong { font-size: 18px; font-weight: 600; }
        .hero-stamp { position: absolute; z-index: 2; top: 27px; right: 0; display: grid; width: 106px; height: 106px; place-items: center; border: 1px solid white; border-radius: 50%; background: var(--paper); color: var(--forest); text-align: center; transform: rotate(8deg); }
        .hero-stamp span { max-width: 74px; font-size: 10px; font-weight: 600; line-height: 1.45; }
        .section { padding-top: 94px; padding-bottom: 94px; }
        .section-heading { max-width: 660px; margin-bottom: 42px; }
        .section-heading.center { margin-right: auto; margin-left: auto; text-align: center; }
        .section-kicker { margin-bottom: 12px; color: var(--sage-deep); font-size: 11px; font-weight: 700; text-transform: uppercase; }
        .section-title { margin: 0; color: var(--forest); font-size: clamp(29px, 3.2vw, 40px); font-weight: 700; line-height: 1.25; }
        .section-intro { margin: 14px 0 0; color: var(--muted); font-size: 13px; line-height: 1.8; }
        .steps-section { background: var(--paper); }
        .steps-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 25px; }
        .step { position: relative; min-height: 205px; padding: 26px 26px 24px; border-top: 1px solid var(--line); }
        .step-number { display: flex; align-items: center; justify-content: space-between; margin-bottom: 34px; color: var(--sage-deep); font-size: 11px; font-weight: 700; }
        .step-number::after { display: grid; width: 34px; height: 34px; place-items: center; border: 1px solid var(--line); border-radius: 50%; color: var(--forest); font-size: 15px; content: '↗'; }
        .step h3 { margin: 0 0 10px; color: var(--forest); font-size: 17px; font-weight: 600; }
        .step p { max-width: 300px; margin: 0; color: var(--muted); font-size: 12px; line-height: 1.8; }
        .catalog-section { background: var(--cream); }
        .catalog-top { display: flex; align-items: end; justify-content: space-between; gap: 25px; margin-bottom: 30px; }
        .catalog-top .section-heading { margin-bottom: 0; }
        .filter-bar { display: grid; grid-template-columns: minmax(190px, 1.4fr) minmax(135px, .7fr) minmax(160px, .8fr) auto; gap: 9px; margin-bottom: 28px; }
        .filter-control { min-height: 46px; border: 1px solid #dfe5da; border-radius: 5px; background: var(--paper); color: var(--ink); font-family: inherit; font-size: 12px; }
        input.filter-control { padding: 0 15px; }
        select.filter-control { padding: 0 35px 0 13px; }
        .filter-control:focus { border-color: var(--sage-deep); box-shadow: 0 0 0 3px rgb(127 155 124 / 14%); outline: none; }
        .filter-button { min-height: 46px; }
        .pet-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 18px; }
        .pet-card { overflow: hidden; border: 1px solid #e8e9df; border-radius: 7px; background: var(--paper); transition: transform .25s ease, box-shadow .25s ease; }
        .pet-card:hover { transform: translateY(-4px); box-shadow: 0 15px 34px rgb(40 70 56 / 9%); }
        .pet-photo { position: relative; overflow: hidden; aspect-ratio: 1.17 / 1; background: var(--sage); }
        .pet-photo img { width: 100%; height: 100%; object-fit: cover; transition: transform .45s ease; }
        .pet-card:hover .pet-photo img { transform: scale(1.035); }
        .pet-type { position: absolute; top: 12px; left: 12px; padding: 6px 10px; border: 1px solid rgb(255 255 255 / 55%); border-radius: 3px; background: rgb(255 254 250 / 92%); color: var(--forest); font-size: 10px; font-weight: 600; }
        .pet-info { padding: 16px; }
        .pet-info h3 { overflow: hidden; margin: 0 0 3px; color: var(--forest); font-size: 16px; font-weight: 700; text-overflow: ellipsis; white-space: nowrap; }
        .pet-breed { margin: 0; color: var(--muted); font-size: 11px; }
        .pet-meta { display: flex; flex-wrap: wrap; gap: 8px 13px; margin: 14px 0; padding-top: 12px; border-top: 1px solid var(--line); color: var(--forest-soft); font-size: 10px; }
        .pet-actions { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 7px; }
        .detail-button, .adopt-button { display: flex; min-width: 0; min-height: 39px; align-items: center; justify-content: center; padding: 0 7px; border: 1px solid #cbd8c9; border-radius: 4px; background: transparent; color: var(--forest); font: inherit; font-size: 10px; font-weight: 600; text-align: center; text-decoration: none; transition: background .2s ease, color .2s ease; white-space: nowrap; }
        .detail-button:hover { background: var(--forest); color: white; }
        .adopt-button { border-color: var(--forest); background: var(--forest); color: white; }
        .adopt-button:hover { background: #355b46; color: white; }
        .empty-state { grid-column: 1 / -1; padding: 40px 20px; border: 1px dashed #cbd8c9; border-radius: 6px; color: var(--muted); font-size: 13px; text-align: center; }
        .catalog-count { margin: 17px 0 0; color: var(--muted); font-size: 11px; }
        .modal-content { overflow: hidden; border: 0; border-radius: 8px; }
        .modal-photo { width: 100%; max-height: 330px; object-fit: cover; }
        .modal-animal-meta { display: flex; flex-wrap: wrap; gap: 8px 16px; margin: 18px 0; color: var(--forest-soft); font-size: 12px; }
        .modal-description { color: var(--muted); font-size: 13px; line-height: 1.85; }
        .footer { padding: 43px 0 24px; background: var(--forest); color: white; }
        .footer-top { display: flex; align-items: center; justify-content: space-between; gap: 25px; padding-bottom: 30px; }
        .footer-brand { color: white; }
        .footer-copy { max-width: 320px; margin: 10px 0 0; color: rgb(255 255 255 / 68%); font-size: 11px; line-height: 1.8; }
        .footer-links { display: flex; flex-wrap: wrap; gap: 22px; }
        .footer-links a { color: rgb(255 255 255 / 84%); font-size: 11px; text-decoration: none; }
        .footer-bottom { display: flex; justify-content: space-between; gap: 15px; padding-top: 18px; border-top: 1px solid rgb(255 255 255 / 18%); color: rgb(255 255 255 / 60%); font-size: 10px; }
        .reveal { animation: rise-in .7s both; }
        .reveal-delay { animation-delay: .12s; }
        @keyframes rise-in { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: translateY(0); } }
        @media (max-width: 991px) {
            .nav-links { gap: 17px; }
            .hero-inner { min-height: 550px; gap: 26px; }
            .hero-visual { min-height: 390px; }
            .pet-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 767px) {
            .nav-wrap { min-height: 68px; }
            .nav-links { gap: 13px; overflow-x: auto; width: 100%; padding: 0 0 12px; }
            .nav-links > a:not(.button) { flex: 0 0 auto; font-size: 11px; }
            .nav-links .button { flex: 0 0 auto; }
            .hero-inner { min-height: auto; grid-template-columns: 1fr; gap: 16px; padding-top: 54px; padding-bottom: 48px; }
            .hero h1 { max-width: 580px; font-size: clamp(39px, 11vw, 58px); }
            .hero-copy { margin-top: 16px; font-size: 13px; }
            .hero-visual { min-height: 340px; margin-top: 5px; }
            .hero-image-frame { inset: 0 18px 0 0; border-radius: 42% 42% 6px 6px; }
            .hero-stamp { top: 8px; right: 0; width: 83px; height: 83px; }
            .hero-stamp span { max-width: 62px; font-size: 8px; }
            .image-caption { right: 30px; bottom: 24px; left: 30px; }
            .section { padding-top: 68px; padding-bottom: 68px; }
            .steps-grid { grid-template-columns: 1fr; gap: 3px; }
            .step { min-height: auto; padding: 20px 10px 22px; }
            .step-number { margin-bottom: 19px; }
            .catalog-top { align-items: flex-start; flex-direction: column; }
            .filter-bar { grid-template-columns: 1fr 1fr; }
            .filter-bar input { grid-column: 1 / -1; }
            .filter-button { grid-column: 1 / -1; }
            .pet-grid { gap: 12px; }
            .pet-info { padding: 12px; }
            .pet-info h3 { font-size: 14px; }
            .pet-meta { gap: 6px 10px; font-size: 9px; }
            .pet-actions { grid-template-columns: 1fr; }
            .detail-button, .adopt-button { min-height: 36px; font-size: 10px; }
            .footer-top { align-items: flex-start; flex-direction: column; }
            .footer-links { gap: 16px; }
            .footer-bottom { flex-direction: column; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
        }
    </style>
</head>
<body>
<header class="site-nav">
    <div class="container nav-wrap d-flex align-items-center justify-content-between flex-wrap">
        <a class="brand" href="{{ route('home') }}"><span class="brand-mark" aria-hidden="true">🐾</span>PetCare</a>
        <nav class="nav-links" aria-label="Navigasi utama">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="#cara-adopsi">Cara Adopsi</a>
            <a href="#katalog">Cari Sahabat</a>
            @auth
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                    <a href="{{ route('admin.animals.index') }}">Kelola Hewan</a>
                    <a href="{{ route('admin.adoptions.index') }}">Kelola Pengajuan</a>
                    <a href="{{ route('admin.animal-posts.index') }}">Persetujuan Postingan Hewan</a>
                @else
                    <a href="{{ route('catalog') }}">Cari Sahabat</a>
                    <a href="{{ route('user.dashboard') }}">Dashboard</a>
                    <a href="{{ route('user.adoptions.index') }}">Pengajuan Saya</a>
                    <a href="{{ route('user.animal-posts.create') }}">Posting Hewan</a>
                    <a href="{{ route('user.animal-posts.index') }}">Postingan Saya</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="d-inline">@csrf<button class="button button-small button-light" type="submit">Keluar</button></form>
            @else
                <a href="{{ route('login') }}">Masuk</a>
                <a class="button button-small" href="{{ route('register') }}">Gabung PetCare</a>
            @endauth
        </nav>
    </div>
</header>

<main>
    <section class="hero">
        <div class="container hero-inner">
            <div class="reveal">
                <div class="eyebrow">Teman baru, cerita baru</div>
                <h1>Temukan sahabat berbulu yang <span>menunggumu pulang.</span></h1>
                <p class="hero-copy">Ada hati kecil yang siap mengisi rumahmu dengan hangat. Kenali mereka, temukan yang paling cocok, lalu mulai perjalanan bersama.</p>
                <div class="hero-actions">
                    <a class="button" href="#katalog">Cari Hewan <span aria-hidden="true">↘</span></a>
                    <a class="button button-light" href="#cara-adopsi">Cara Adopsi</a>
                </div>
                <div class="hero-note"><span class="note-dots" aria-hidden="true"><span></span><span></span><span></span></span><span>Setiap pertemuan bisa menjadi rumah selamanya.</span></div>
            </div>
            <div class="hero-visual reveal reveal-delay">
                <div class="hero-image-frame">
                    <img src="https://images.unsplash.com/photo-1543466835-00a7907e9de1?w=1100" alt="Anjing bersahabat menatap kamera" fetchpriority="high">
                    <div class="image-caption"><small>Mulai dari satu pertemuan</small><strong>Teman baikmu ada di sini.</strong></div>
                </div>
                <div class="hero-stamp"><span>Rumah penuh kasih dimulai dari kamu</span></div>
            </div>
        </div>
    </section>

    <section class="section steps-section" id="cara-adopsi">
        <div class="container">
            <div class="section-heading center">
                <div class="section-kicker">Langkah kecil, arti besar</div>
                <h2 class="section-title">Adopsi dengan hati, semudah ini.</h2>
                <p class="section-intro">Kami menemani setiap langkah sampai kamu bertemu sahabat yang tepat.</p>
            </div>
            <div class="steps-grid">
                <article class="step"><div class="step-number">LANGKAH 01</div><h3>Kenali calon sahabat</h3><p>Jelajahi cerita dan karakter hewan yang sedang mencari rumah.</p></article>
                <article class="step"><div class="step-number">LANGKAH 02</div><h3>Temukan yang cocok</h3><p>Pilih teman berbulu yang sesuai dengan keseharian dan keluargamu.</p></article>
                <article class="step"><div class="step-number">LANGKAH 03</div><h3>Sambut di rumah</h3><p>Mulai perjalanan baru bersama, dengan kasih sayang seumur hidup.</p></article>
            </div>
        </div>
    </section>

    <section class="section catalog-section" id="katalog">
        <div class="container">
            <div class="catalog-top">
                <div class="section-heading">
                    <div class="section-kicker">Sedang mencari rumah</div>
                    <h2 class="section-title">Katalog hewan terbaru</h2>
                    <p class="section-intro">Kenali wajah-wajah manis yang siap menjadi bagian dari ceritamu.</p>
                </div>
                <a class="button button-light button-small" href="#katalog">Jelajahi katalog <span aria-hidden="true">↓</span></a>
            </div>

            <form class="filter-bar" method="GET" action="{{ route('catalog') }}" aria-label="Cari dan filter hewan">
                <input class="filter-control" name="search" value="{{ $search }}" placeholder="Cari nama atau ras..." aria-label="Cari nama atau ras hewan">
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
                <button class="button filter-button" type="submit">Terapkan filter</button>
            </form>

            <div class="pet-grid" id="petList">
                @forelse ($animals as $animal)
                    <article class="pet-card">
                        <div class="pet-photo">
                            <img src="{{ $animal->photo_url }}" alt="Foto {{ $animal->name }}" loading="lazy">
                            <span class="pet-type">{{ $animal->type }}</span>
                        </div>
                        <div class="pet-info">
                            <h3>{{ $animal->name }}</h3>
                            <p class="pet-breed">{{ $animal->breed ?: 'Ras campuran' }}</p>
                            <div class="pet-meta"><span>{{ $animal->gender === 'Jantan' ? '♂ Jantan' : '♀ Betina' }}</span><span>{{ $animal->age }}</span></div>
                            <div class="pet-actions">
                                <a class="detail-button" href="{{ route('animals.show', $animal) }}">Lihat Detail</a>
                                <a class="adopt-button" href="{{ route('adoptions.create', $animal) }}">Ajukan Adopsi</a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="empty-state">Belum ada hewan yang cocok dengan pencarian ini. Coba kata kunci atau filter lain.</div>
                @endforelse
            </div>
            @if ($animals->isNotEmpty())<p class="catalog-count">Menampilkan {{ $animals->count() }} sahabat terbaru.</p>@endif
        </div>
    </section>
</main>

<footer class="footer">
    <div class="container">
        <div class="footer-top">
            <div><a class="brand footer-brand" href="{{ route('home') }}"><span class="brand-mark" aria-hidden="true">🐾</span>PetCare</a><p class="footer-copy">Membantu lebih banyak sahabat berbulu menemukan rumah yang penuh kasih.</p></div>
            <nav class="footer-links" aria-label="Navigasi footer"><a href="{{ route('home') }}">Beranda</a><a href="#cara-adopsi">Cara Adopsi</a><a href="#katalog">Katalog Hewan</a><a href="{{ route('register') }}">Bergabung</a></nav>
        </div>
        <div class="footer-bottom"><span>© 2026 PetCare</span><span>Peduli hewan, berbagi kasih.</span></div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>