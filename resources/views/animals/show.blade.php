<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f6f7ef">
    <title>{{ $animal->name }} | PetCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --sage: #dce8d7; --sage-deep: #7f9b7c; --forest: #284638; --forest-soft: #486654; --cream: #f6f7ef; --paper: #fffefa; --ink: #263c31; --muted: #748176; --line: #e8ebe1; }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--cream); color: var(--ink); font-family: 'Poppins', sans-serif; }
        .site-nav { position: sticky; top: 0; z-index: 5; background: rgb(255 254 250 / 94%); border-bottom: 1px solid rgb(40 70 56 / 8%); backdrop-filter: blur(14px); }
        .nav-wrap { min-height: 74px; }
        .brand { display: inline-flex; align-items: center; gap: 10px; color: var(--forest); font-size: 21px; font-weight: 800; text-decoration: none; }
        .brand-mark { display: grid; width: 38px; height: 38px; place-items: center; border-radius: 13px; background: var(--sage); font-size: 20px; }
        .nav-back { color: var(--forest-soft); font-size: 12px; text-decoration: none; }
        .detail-wrap { max-width: 1160px; padding-top: 37px; padding-bottom: 76px; }
        .crumb { margin-bottom: 22px; color: var(--muted); font-size: 11px; }
        .crumb a { color: var(--forest-soft); text-decoration: none; }
        .detail-grid { display: grid; grid-template-columns: minmax(0, 1.15fr) minmax(350px, .85fr); gap: clamp(30px, 5vw, 68px); align-items: start; }
        .photo-wrap { position: relative; overflow: hidden; min-height: 480px; border-radius: 7px; background: var(--sage); }
        .animal-photo { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
        .photo-label { position: absolute; top: 18px; left: 18px; padding: 8px 13px; border-radius: 4px; background: rgb(255 254 250 / 92%); color: var(--forest); font-size: 11px; font-weight: 600; }
        .detail-panel { padding-top: 9px; }
        .eyebrow { margin-bottom: 12px; color: var(--sage-deep); font-size: 11px; font-weight: 700; text-transform: uppercase; }
        h1 { margin: 0; color: var(--forest); font-size: clamp(36px, 4vw, 52px); font-weight: 700; line-height: 1.15; }
        .subheading { margin: 10px 0 23px; color: var(--muted); font-size: 13px; }
        .availability { display: inline-flex; align-items: center; gap: 8px; margin-bottom: 23px; padding: 8px 11px; border: 1px solid #d5e0d1; border-radius: 4px; background: #edf4e9; color: var(--forest); font-size: 11px; font-weight: 600; }
        .availability::before { width: 7px; height: 7px; border-radius: 50%; background: var(--sage-deep); content: ''; }
        .availability.unavailable { border-color: #e8d9cf; background: #f8eee8; color: #825b45; }
        .availability.unavailable::before { background: #bc8160; }
        .facts { display: grid; grid-template-columns: 1fr 1fr; border-top: 1px solid var(--line); border-left: 1px solid var(--line); }
        .fact { min-height: 77px; padding: 15px 16px; border-right: 1px solid var(--line); border-bottom: 1px solid var(--line); background: rgb(255 254 250 / 70%); }
        .fact-label { display: block; margin-bottom: 5px; color: var(--muted); font-size: 10px; }
        .fact-value { color: var(--forest); font-size: 12px; font-weight: 600; }
        .detail-copy { margin-top: 29px; }
        .detail-copy h2 { margin: 0 0 10px; color: var(--forest); font-size: 16px; font-weight: 700; }
        .detail-copy p { margin: 0; color: var(--muted); font-size: 12px; line-height: 1.9; white-space: pre-line; }
        .detail-actions { display: grid; grid-template-columns: 1fr auto; gap: 10px; margin-top: 28px; }
        .button { display: inline-flex; min-height: 47px; align-items: center; justify-content: center; gap: 8px; padding: 0 18px; border: 1px solid transparent; border-radius: 5px; background: var(--forest); color: white; font: inherit; font-size: 12px; font-weight: 600; text-decoration: none; transition: background .2s ease, transform .2s ease; }
        .button:hover { transform: translateY(-1px); background: #355b46; color: white; }
        .button:disabled { transform: none; background: #aab8aa; cursor: not-allowed; }
        .button-outline { border-color: #cad7c8; background: transparent; color: var(--forest); }
        .button-outline:hover { background: white; color: var(--forest); }
        .button-favorite { width: 49px; padding: 0; font-size: 18px; }
        .flash-message { margin-bottom: 18px; padding: 13px 15px; border: 1px solid #d5e0d1; border-radius: 5px; background: white; color: var(--forest); font-size: 12px; }
        .flash-error { border-color: #e8d9cf; color: #825b45; }
        .auth-hint { grid-column: 1 / -1; color: var(--muted); font-size: 10px; text-align: center; }
        @media (max-width: 767px) {
            .nav-wrap { min-height: 66px; }
            .detail-wrap { padding-top: 23px; padding-bottom: 52px; }
            .detail-grid { grid-template-columns: 1fr; gap: 25px; }
            .photo-wrap { min-height: 0; aspect-ratio: 1.05 / 1; }
            .detail-panel { padding-top: 0; }
            h1 { font-size: 39px; }
        }
    </style>
</head>
<body>
<header class="site-nav">
    <div class="container nav-wrap d-flex align-items-center justify-content-between">
        <a class="brand" href="{{ route('home') }}"><span class="brand-mark" aria-hidden="true">🐾</span>PetCare</a>
        <a class="nav-back" href="{{ route('catalog') }}">← Kembali ke katalog</a>
    </div>
</header>
<main class="container detail-wrap">
    <div class="crumb"><a href="{{ route('home') }}">Beranda</a> / <a href="{{ route('catalog') }}">Katalog</a> / {{ $animal->name }}</div>
    @if (session('success'))<div class="flash-message">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="flash-message flash-error">{{ session('error') }}</div>@endif
    <div class="detail-grid">
        <div class="photo-wrap">
            <img class="animal-photo" src="{{ $animal->photo_url }}" alt="Foto {{ $animal->name }}">
            <span class="photo-label">{{ $animal->type }}</span>
        </div>
        <section class="detail-panel" aria-labelledby="animal-name">
            <div class="eyebrow">Kenali calon sahabatmu</div>
            <h1 id="animal-name">{{ $animal->name }}</h1>
            <p class="subheading">{{ $animal->type }}{{ $animal->breed ? ' · '.$animal->breed : '' }}</p>
            <span class="availability {{ $animal->status === 'tersedia' ? '' : 'unavailable' }}">{{ ucfirst($animal->status) }}</span>
            <div class="facts">
                <div class="fact"><span class="fact-label">Jenis hewan</span><span class="fact-value">{{ $animal->type }}</span></div>
                <div class="fact"><span class="fact-label">Ras</span><span class="fact-value">{{ $animal->breed ?: 'Ras campuran' }}</span></div>
                <div class="fact"><span class="fact-label">Usia</span><span class="fact-value">{{ $animal->age }}</span></div>
                <div class="fact"><span class="fact-label">Jenis kelamin</span><span class="fact-value">{{ $animal->gender }}</span></div>
            </div>
            <div class="detail-copy">
                <h2>Vaksinasi</h2>
                <p>{{ $animal->vaccination_info ?: 'Informasi vaksin belum dicatat.' }}</p>
            </div>
            <div class="detail-copy">
                <h2>Deskripsi & karakter</h2>
                <p>{{ $animal->description }}</p>
            </div>
            <div class="detail-actions">
                @if ($animal->status === 'tersedia')
                    <a class="button" href="{{ route('adoptions.create', $animal) }}">Ajukan Adopsi <span aria-hidden="true">→</span></a>
                @else
                    <button class="button" type="button" disabled>Tidak tersedia untuk adopsi</button>
                @endif
                @auth
                    <form method="POST" action="{{ route('animals.favorites.toggle', $animal) }}">
                        @csrf
                        <button class="button button-outline button-favorite" type="submit" aria-label="{{ $isFavorited ? 'Hapus dari favorit' : 'Simpan ke favorit' }}" title="{{ $isFavorited ? 'Hapus dari favorit' : 'Simpan ke favorit' }}">{{ $isFavorited ? '♥' : '♡' }}</button>
                    </form>
                @else
                    <a class="button button-outline button-favorite" href="{{ route('login') }}" aria-label="Masuk untuk menyimpan ke favorit" title="Masuk untuk menyimpan ke favorit">♡</a>
                @endauth
                @guest<span class="auth-hint">Masuk untuk menyimpan hewan ini ke favorit.</span>@endguest
            </div>
        </section>
    </div>
</main>
</body>
</html>