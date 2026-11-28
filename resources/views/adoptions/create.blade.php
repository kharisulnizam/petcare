<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f6f7ef">
    <title>Form Pengajuan Adopsi | PetCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --sage: #dce8d7; --sage-deep: #7f9b7c; --forest: #284638; --forest-soft: #486654; --cream: #f6f7ef; --paper: #fffefa; --muted: #748176; --line: #e8ebe1; }
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; background: var(--cream); color: #263c31; font-family: 'Poppins', sans-serif; }
        .topbar { background: rgb(255 254 250 / 94%); border-bottom: 1px solid var(--line); }
        .topbar-inner { min-height: 72px; }
        .brand { display: inline-flex; align-items: center; gap: 9px; color: var(--forest); font-size: 20px; font-weight: 800; text-decoration: none; }
        .brand-mark { display: grid; width: 35px; height: 35px; place-items: center; border-radius: 12px; background: var(--sage); }
        .back-link { color: var(--forest-soft); font-size: 12px; text-decoration: none; }
        .page-wrap { max-width: 760px; padding-top: 40px; padding-bottom: 64px; }
        .page-heading { margin-bottom: 25px; text-align: center; }
        .eyebrow { margin-bottom: 9px; color: var(--sage-deep); font-size: 10px; font-weight: 700; text-transform: uppercase; }
        h1 { margin: 0; color: var(--forest); font-size: clamp(27px, 5vw, 36px); font-weight: 700; }
        .intro { margin: 9px 0 0; color: var(--muted); font-size: 12px; }
        .form-card { overflow: hidden; border: 1px solid #e6e9df; border-radius: 8px; background: var(--paper); box-shadow: 0 16px 45px rgb(40 70 56 / 6%); }
        .animal-summary { display: grid; grid-template-columns: minmax(140px, 190px) minmax(0, 1fr); align-items: center; gap: 20px; padding: 20px 22px; background: #edf3e9; }
        .animal-thumb { display: block; width: 100%; aspect-ratio: 1.35 / 1; border-radius: 6px; object-fit: cover; background: var(--sage); }
        .summary-label { display: block; margin-bottom: 5px; color: var(--muted); font-size: 10px; }
        .summary-name { display: block; margin-bottom: 10px; color: var(--forest); font-size: 19px; font-weight: 700; }
        .summary-meta { display: flex; flex-wrap: wrap; gap: 7px; color: var(--forest-soft); font-size: 10px; }
        .summary-meta span { padding: 6px 9px; border: 1px solid #d5e0d1; border-radius: 4px; background: rgb(255 254 250 / 75%); }
        .availability-badge { display: inline-flex; align-items: center; gap: 6px; margin-top: 12px; padding: 6px 9px; border-radius: 20px; background: #e0eddd; color: var(--forest); font-size: 9px; font-weight: 600; }
        .availability-badge::before { width: 6px; height: 6px; border-radius: 50%; background: var(--sage-deep); content: ''; }
        .progress-wrap { padding: 23px 26px 20px; border-bottom: 1px solid var(--line); }
        .progress-labels { display: grid; grid-template-columns: repeat(3, 1fr); margin-bottom: 10px; }
        .progress-label { color: #a0aaa0; font-size: 9px; text-align: center; }
        .progress-label:first-child { color: var(--forest); font-weight: 700; }
        .progress-track { height: 4px; border-radius: 3px; background: #e8ebe4; }
        .progress-value { width: 33.333%; height: 100%; border-radius: inherit; background: var(--sage-deep); }
        .form-body { padding: 26px; }
        .form-section-title { margin: 0 0 5px; color: var(--forest); font-size: 15px; font-weight: 700; }
        .form-section-copy { margin: 0 0 20px; color: var(--muted); font-size: 11px; }
        .form-label { margin-bottom: 7px; color: var(--forest-soft); font-size: 11px; font-weight: 600; }
        .form-control, .form-select { min-height: 45px; border-color: #dfe5da; border-radius: 4px; background-color: white; font-family: inherit; font-size: 12px; }
        textarea.form-control { min-height: 115px; padding-top: 12px; resize: vertical; }
        .form-control:focus, .form-select:focus { border-color: var(--sage-deep); box-shadow: 0 0 0 3px rgb(127 155 124 / 14%); }
        .form-text { color: var(--muted); font-size: 10px; }
        .required-mark { color: #b87959; }
        .alert { font-size: 11px; }
        .form-actions { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-top: 24px; padding-top: 20px; border-top: 1px solid var(--line); }
        .button { display: inline-flex; min-height: 45px; align-items: center; justify-content: center; gap: 8px; padding: 0 18px; border: 1px solid transparent; border-radius: 4px; background: var(--forest); color: white; font: inherit; font-size: 11px; font-weight: 600; text-decoration: none; transition: background .2s ease, transform .2s ease; }
        .button:hover { transform: translateY(-1px); background: #355b46; color: white; }
        .button-outline { border-color: #cad7c8; background: transparent; color: var(--forest); }
        .button-outline:hover { background: #f4f7f1; color: var(--forest); }
        .secure-note { margin: 16px 0 0; color: var(--muted); font-size: 10px; text-align: center; }
        @media (max-width: 575px) {
            .page-wrap { padding-top: 28px; padding-bottom: 40px; }
            .animal-summary { grid-template-columns: 105px minmax(0, 1fr); gap: 13px; padding: 14px; }
            .animal-thumb { aspect-ratio: 1 / 1; }
            .summary-name { margin-bottom: 7px; font-size: 16px; }
            .summary-meta { gap: 5px; }
            .summary-meta span { padding: 5px 7px; font-size: 9px; }
            .progress-wrap { padding: 20px 15px 17px; }
            .progress-label { font-size: 8px; }
            .form-body { padding: 20px 16px; }
            .summary-meta { max-width: 95px; line-height: 1.6; }
            .form-actions { align-items: stretch; flex-direction: column-reverse; }
            .form-actions .button { width: 100%; }
        }
    </style>
</head>
<body>
<header class="topbar">
    <div class="container topbar-inner d-flex align-items-center justify-content-between">
        <a class="brand" href="{{ route('home') }}"><span class="brand-mark" aria-hidden="true">🐾</span>PetCare</a>
        <a class="back-link" href="{{ route('animals.show', $animal) }}">← Kembali ke detail hewan</a>
    </div>
</header>
<main class="container page-wrap">
    <div class="page-heading">
        <div class="eyebrow">Satu langkah lebih dekat</div>
        <h1>Form Pengajuan Adopsi</h1>
        <p class="intro">Ceritakan sedikit tentang dirimu dan rumah yang akan menyambut sahabat baru.</p>
    </div>

    <section class="form-card" aria-label="Form pengajuan adopsi {{ $animal->name }}">
        <div class="animal-summary">
            <img class="animal-thumb" src="{{ $animal->photo_url }}" alt="Foto {{ $animal->name }}" loading="eager">
            <div>
                <span class="summary-label">Hewan yang diajukan</span>
                <span class="summary-name">{{ $animal->name }}</span>
                <div class="summary-meta">
                    @if ($animal->type)<span>{{ $animal->type }}</span>@endif
                    @if ($animal->breed)<span>{{ $animal->breed }}</span>@endif
                    @if ($animal->age)<span>{{ $animal->age }}</span>@endif
                </div>
                @if ($animal->status)<span class="availability-badge">{{ ucfirst($animal->status) }}</span>@endif
            </div>
        </div>
        <div class="progress-wrap" aria-label="Tahap 1 dari 3">
            <div class="progress-labels"><span class="progress-label">Data diri</span><span class="progress-label">Kesesuaian rumah</span><span class="progress-label">Konfirmasi</span></div>
            <div class="progress-track"><div class="progress-value"></div></div>
        </div>
        <div class="form-body">
            <h2 class="form-section-title">Tentang calon adopter</h2>
            <p class="form-section-copy">Pastikan informasi kontak dan rencana perawatanmu sudah benar.</p>
            @if ($errors->any())
                <div class="alert alert-danger"><strong>Periksa kembali form:</strong><ul class="mb-0 mt-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif
            <form method="POST" action="{{ route('adoptions.store', $animal) }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="full_name">Nama lengkap <span class="required-mark">*</span></label>
                    <input class="form-control" id="full_name" name="full_name" value="{{ old('full_name', auth()->user()->name) }}" autocomplete="name" maxlength="100" required>
                    @error('full_name')<div class="text-danger form-text">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="phone">Nomor WhatsApp <span class="required-mark">*</span></label>
                    <input class="form-control" id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" inputmode="tel" maxlength="30" placeholder="Contoh: 081234567890" required>
                    <div class="form-text">Gunakan nomor aktif yang dapat dihubungi.</div>
                    @error('phone')<div class="text-danger form-text">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="address">Alamat lengkap <span class="required-mark">*</span></label>
                    <textarea class="form-control" id="address" name="address" autocomplete="street-address" maxlength="500" placeholder="Nama jalan, nomor rumah/kamar, kelurahan, kota" required>{{ old('address') }}</textarea>
                    @error('address')<div class="text-danger form-text">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="housing_type">Jenis tempat tinggal <span class="required-mark">*</span></label>
                    <select class="form-select" id="housing_type" name="housing_type" required>
                        <option value="">Pilih jenis tempat tinggal</option>
                        <option value="rumah sendiri" @selected(old('housing_type') === 'rumah sendiri')>Rumah sendiri</option>
                        <option value="kontrakan" @selected(old('housing_type') === 'kontrakan')>Kontrakan</option>
                        <option value="kos" @selected(old('housing_type') === 'kos')>Kos</option>
                        <option value="lainnya" @selected(old('housing_type') === 'lainnya')>Lainnya</option>
                    </select>
                    @error('housing_type')<div class="text-danger form-text">{{ $message }}</div>@enderror
                </div>
                <div class="mb-1">
                    <label class="form-label" for="reason">Alasan ingin mengadopsi <span class="required-mark">*</span></label>
                    <textarea class="form-control" id="reason" name="reason" rows="4" minlength="20" maxlength="2000" placeholder="Ceritakan mengapa kamu ingin mengadopsi dan bagaimana rencana merawatnya..." required>{{ old('reason') }}</textarea>
                    <div class="form-text">Minimal 20 karakter.</div>
                    @error('reason')<div class="text-danger form-text">{{ $message }}</div>@enderror
                </div>
                <div class="form-actions">
                    <a class="button button-outline" href="{{ route('animals.show', $animal) }}">Kembali ke detail</a>
                    <button class="button" type="submit">Kirim Pengajuan <span aria-hidden="true">→</span></button>
                </div>
            </form>
            <p class="secure-note">Pengajuan dikirim menggunakan akun PetCare yang sedang masuk.</p>
        </div>
    </section>
</main>
</body>
</html>