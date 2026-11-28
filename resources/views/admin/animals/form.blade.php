<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }} | PetCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --forest: #174b3b; --paper: #fbfcf7; }
        body { background: var(--paper); color: #173e32; font-family: 'Poppins', sans-serif; }
        .topbar { background: white; border-bottom: 1px solid #e8eee8; }
        .brand { color: var(--forest); font-size: 20px; font-weight: 800; text-decoration: none; }
        .btn-forest { background: var(--forest); border-color: var(--forest); color: white; }
        .btn-forest:hover { background: #286b53; border-color: #286b53; color: white; }
        .form-shell { max-width: 780px; }
    </style>
</head>
<body>
<header class="topbar py-3"><div class="container form-shell d-flex justify-content-between align-items-center"><a class="brand" href="{{ route('home') }}">PetCare <span class="fw-normal text-secondary">/ Admin</span></a><div class="d-flex align-items-center gap-2 flex-wrap justify-content-end"><a href="{{ route('admin.animal-posts.index') }}" class="btn btn-sm btn-outline-success">Persetujuan Postingan Hewan</a><a href="{{ route('admin.adoptions.index') }}" class="btn btn-sm btn-outline-success">Kelola Pengajuan</a><a href="{{ route('admin.animals.index') }}" class="btn btn-sm btn-outline-success">Kembali</a><form method="POST" action="{{ route('logout') }}">@csrf></div></div></header>
<main class="container form-shell py-4 py-md-5">
    <h1 class="h3 fw-bold mb-4">{{ $pageTitle }}</h1>
    @if ($errors->any())<div class="alert alert-danger"><strong>Periksa kembali isian berikut:</strong><ul class="mb-0 mt-2">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form class="bg-white border rounded-3 p-3 p-md-4" method="POST" action="{{ $formAction }}" enctype="multipart/form-data">
        @csrf
        @if ($formMethod !== 'POST')@method($formMethod)@endif
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label" for="name">Nama hewan</label><input id="name" name="name" class="form-control" value="{{ old('name', $animal?->name) }}" required maxlength="100"></div>
            <div class="col-md-6"><label class="form-label" for="type">Jenis hewan</label><select id="type" name="type" class="form-select" required><option value="">Pilih jenis</option>@foreach (\App\Models\Animal::TYPES as $type)<option value="{{ $type }}" @selected(old('type', $animal?->type) === $type)>{{ $type }}</option>@endforeach</select></div>
            <div class="col-md-6"><label class="form-label" for="breed">Ras</label><input id="breed" name="breed" class="form-control" value="{{ old('breed', $animal?->breed) }}" maxlength="100" placeholder="Contoh: Persia"></div>
            <div class="col-md-6"><label class="form-label" for="age">Umur</label><input id="age" name="age" class="form-control" value="{{ old('age', $animal?->age) }}" required maxlength="50" placeholder="Contoh: 5 bulan"></div>
            <div class="col-md-6"><label class="form-label" for="gender">Jenis kelamin</label><select id="gender" name="gender" class="form-select" required><option value="">Pilih jenis kelamin</option>@foreach (\App\Models\Animal::GENDERS as $gender)<option value="{{ $gender }}" @selected(old('gender', $animal?->gender) === $gender)>{{ $gender }}</option>@endforeach</select></div>
            <div class="col-md-6"><label class="form-label" for="status">Status</label><select id="status" name="status" class="form-select" required>@foreach (\App\Models\Animal::STATUSES as $status)<option value="{{ $status }}" @selected(old('status', $animal?->status ?? 'tersedia') === $status)>{{ ucfirst($status) }}</option>@endforeach</select></div>
            <div class="col-12"><label class="form-label" for="description">Deskripsi</label><textarea id="description" name="description" class="form-control" rows="4" required maxlength="5000">{{ old('description', $animal?->description) }}</textarea></div>
            <div class="col-12"><label class="form-label" for="vaccination_info">Informasi vaksin</label><textarea id="vaccination_info" name="vaccination_info" class="form-control" rows="3" maxlength="2000" placeholder="Contoh: Vaksin rabies, 12 Oktober 2026">{{ old('vaccination_info', $animal?->vaccination_info) }}</textarea></div>
            <div class="col-12"><label class="form-label" for="photo">Foto hewan</label><input id="photo" name="photo" type="file" class="form-control" accept="image/jpeg,image/png,image/webp"><div class="form-text">Format JPG, PNG, atau WebP. Maksimal 3 MB.</div>
                @if ($animal?->photo)<img src="{{ $animal->photo_url }}" alt="Foto {{ $animal->name }}" class="mt-3 rounded" style="width: 150px; height: 120px; object-fit: cover">@endif
            </div>
        </div>
        <div class="d-flex gap-2 mt-4"><button class="btn btn-forest">Simpan Data</button><a href="{{ route('admin.animals.index') }}" class="btn btn-light">Batal</a></div>
    </form>
</main>
</body>
</html>