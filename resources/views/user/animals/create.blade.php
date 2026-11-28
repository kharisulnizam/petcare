@extends('user.layout')

@section('title', 'Posting Hewan')

@section('content')
    <a class="small text-success text-decoration-none" href="{{ route('user.animal-posts.index') }}">← Kembali ke postingan saya</a>
    <h1 class="page-title mt-3">Posting Hewan untuk Adopsi</h1>
    <p class="page-subtitle">Bagikan informasi yang akurat. Postingan akan tampil di katalog setelah disetujui tim PetCare.</p>

    <section class="post-form-panel">
        @if ($errors->any())
            <div class="alert alert-danger"><strong>Periksa kembali data berikut:</strong><ul class="mb-0 mt-2">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <form method="POST" action="{{ route('user.animal-posts.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label" for="name">Nama hewan <span class="required-mark">*</span></label><input id="name" name="name" class="form-control" value="{{ old('name') }}" maxlength="100" required>@error('name')<div class="invalid-copy">{{ $message }}</div>@enderror</div>
                <div class="col-md-6"><label class="form-label" for="type">Jenis hewan <span class="required-mark">*</span></label><select id="type" name="type" class="form-select" required><option value="">Pilih jenis</option>@foreach (\App\Models\Animal::TYPES as $type)<option value="{{ $type }}" @selected(old('type') === $type)>{{ $type }}</option>@endforeach</select>@error('type')<div class="invalid-copy">{{ $message }}</div>@enderror</div>
                <div class="col-md-6"><label class="form-label" for="breed">Ras</label><input id="breed" name="breed" class="form-control" value="{{ old('breed') }}" maxlength="100" placeholder="Contoh: Persia"></div>
                <div class="col-md-6"><label class="form-label" for="age">Umur <span class="required-mark">*</span></label><input id="age" name="age" class="form-control" value="{{ old('age') }}" maxlength="50" placeholder="Contoh: 8 bulan" required>@error('age')<div class="invalid-copy">{{ $message }}</div>@enderror</div>
                <div class="col-md-6"><label class="form-label" for="gender">Jenis kelamin <span class="required-mark">*</span></label><select id="gender" name="gender" class="form-select" required><option value="">Pilih jenis kelamin</option>@foreach (\App\Models\Animal::GENDERS as $gender)<option value="{{ $gender }}" @selected(old('gender') === $gender)>{{ $gender }}</option>@endforeach</select>@error('gender')<div class="invalid-copy">{{ $message }}</div>@enderror</div>
                <div class="col-md-6"><label class="form-label" for="photo">Foto hewan <span class="required-mark">*</span></label><input id="photo" name="photo" type="file" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required><div class="form-hint">JPG, JPEG, PNG, atau WebP. Maksimal 3 MB.</div>@error('photo')<div class="invalid-copy">{{ $message }}</div>@enderror</div>
                <div class="col-12"><label class="form-label" for="description">Deskripsi atau karakteristik <span class="required-mark">*</span></label><textarea id="description" name="description" class="form-control" rows="4" maxlength="5000" required>{{ old('description') }}</textarea>@error('description')<div class="invalid-copy">{{ $message }}</div>@enderror</div>
                <div class="col-12"><label class="form-label" for="vaccination_info">Informasi vaksin/kesehatan</label><textarea id="vaccination_info" name="vaccination_info" class="form-control" rows="3" maxlength="2000" placeholder="Tuliskan informasi jika tersedia">{{ old('vaccination_info') }}</textarea>@error('vaccination_info')<div class="invalid-copy">{{ $message }}</div>@enderror</div>
                <div class="col-12"><label class="form-label" for="adoption_reason">Alasan mencarikan adopter <span class="required-mark">*</span></label><textarea id="adoption_reason" name="adoption_reason" class="form-control" rows="4" minlength="20" maxlength="2000" required>{{ old('adoption_reason') }}</textarea><div class="form-hint">Ceritakan situasi hewan dan rumah seperti apa yang diharapkan.</div>@error('adoption_reason')<div class="invalid-copy">{{ $message }}</div>@enderror</div>
            </div>
            <div class="form-actions"><a class="button-outline" href="{{ route('user.animal-posts.index') }}">Batal</a><button class="button-primary" type="submit">Kirim untuk Persetujuan <span aria-hidden="true">→</span></button></div>
        </form>
    </section>
@endsection

@push('styles')
<style>
    .post-form-panel { max-width: 860px; padding: clamp(18px, 4vw, 30px); border: 1px solid var(--line); border-radius: 7px; background: var(--paper); }
    .form-label { margin-bottom: 7px; color: var(--forest-soft); font-size: 10px; font-weight: 600; }
    .form-control, .form-select { min-height: 43px; border-color: #dfe5da; border-radius: 4px; font-family: inherit; font-size: 11px; }
    textarea.form-control { min-height: 100px; padding-top: 11px; resize: vertical; }
    .form-control:focus, .form-select:focus { border-color: var(--sage-deep); box-shadow: 0 0 0 3px rgb(127 155 124 / 14%); }
    .required-mark { color: #b87959; }
    .form-hint, .invalid-copy { margin-top: 5px; color: var(--muted); font-size: 9px; }
    .invalid-copy { color: #a64d40; }
    .form-actions { display: flex; justify-content: space-between; gap: 10px; margin-top: 24px; padding-top: 18px; border-top: 1px solid var(--line); }
    .button-primary, .button-outline { display: inline-flex; min-height: 42px; align-items: center; justify-content: center; gap: 8px; padding: 0 16px; border: 1px solid transparent; border-radius: 4px; font: inherit; font-size: 10px; font-weight: 600; text-decoration: none; }
    .button-primary { background: var(--forest); color: white; }
    .button-primary:hover { background: #355b46; color: white; }
    .button-outline { border-color: #cad7c8; background: transparent; color: var(--forest); }
    @media (max-width: 575px) { .form-actions { flex-direction: column-reverse; } .button-primary, .button-outline { width: 100%; } }
</style>
@endpush