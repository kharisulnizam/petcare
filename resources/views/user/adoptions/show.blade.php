@extends('user.layout')

@section('title', 'Detail Pengajuan')

@section('content')
    @php
        $statusClass = match (strtolower($application->status)) {
            'menunggu', 'pending' => 'status-waiting',
            'disetujui', 'approved', 'accepted' => 'status-approved',
            'ditolak', 'rejected' => 'status-rejected',
            default => 'status-waiting',
        };
    @endphp
    <a class="small text-success text-decoration-none" href="{{ route('user.adoptions.index') }}">← Kembali ke Pengajuan Saya</a>
    <div class="d-flex flex-wrap align-items-center gap-2 mt-3 mb-1"><h1 class="page-title">Detail Pengajuan</h1><span class="status-badge {{ $statusClass }}">{{ $application->status_label }}</span></div>
    <p class="page-subtitle">Diajukan pada {{ $application->created_at->format('d F Y, H:i') }}</p>

    <div class="row g-3">
        <div class="col-12 col-lg-5">
            <section class="panel overflow-hidden">
                <img class="animal-photo" src="{{ $application->animal->photo_url }}" alt="{{ $application->animal->name }}">
                <div class="p-3"><p class="text-success small fw-semibold text-uppercase mb-1">Hewan yang diajukan</p><h2 class="h5 fw-semibold mb-1">{{ $application->animal->name }}</h2><p class="text-secondary small mb-0">{{ $application->animal->type }}{{ $application->animal->breed ? ' · '.$application->animal->breed : '' }} · {{ $application->animal->age }}</p><a class="small d-inline-block mt-3 text-success text-decoration-none" href="{{ route('animals.show', $application->animal) }}">Lihat profil hewan →</a></div>
            </section>
        </div>
        <div class="col-12 col-lg-7">
            <section class="panel p-3 p-md-4 mb-3">
                <h2 class="h6 fw-semibold text-success mb-3">Data pengajuan</h2>
                <dl class="detail-list mb-0">
                    <div><dt>Nama lengkap</dt><dd>{{ $application->full_name }}</dd></div>
                    <div><dt>Nomor WhatsApp</dt><dd>{{ $application->phone }}</dd></div>
                    <div><dt>Alamat</dt><dd>{{ $application->address }}</dd></div>
                    <div><dt>Tempat tinggal</dt><dd>{{ ucfirst($application->housing_type) }}</dd></div>
                    <div><dt>Alasan adopsi</dt><dd>{{ $application->reason }}</dd></div>
                </dl>
            </section>
            <section class="panel p-3 p-md-4">
                <h2 class="h6 fw-semibold text-success mb-2">Catatan dari admin</h2>
                @if ($application->admin_note)
                    <p class="detail-note mb-0">{{ $application->admin_note }}</p>
                @else
                    <p class="text-secondary small mb-0">Belum ada catatan dari admin.</p>
                @endif
                <p class="status-reminder mb-0">Status pengajuan diperbarui oleh tim PetCare.</p>
            </section>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .status-badge { display: inline-flex; align-items: center; min-height: 24px; padding: 0 10px; border-radius: 20px; font-size: 9px; font-weight: 600; }
    .status-waiting { background: #f5efdf; color: #806b35; }
    .status-approved { background: #e6f1e5; color: #416d47; }
    .status-rejected { background: #f7e9e5; color: #985b4e; }
    .animal-photo { display: block; width: 100%; aspect-ratio: 1.4 / 1; object-fit: cover; background: var(--sage); }
    .detail-list > div { display: grid; grid-template-columns: minmax(115px, .7fr) 1.3fr; gap: 14px; padding: 11px 0; border-bottom: 1px solid var(--line); }
    .detail-list > div:last-child { border-bottom: 0; }
    .detail-list dt { color: var(--muted); font-size: 10px; font-weight: 500; }
    .detail-list dd { margin: 0; color: var(--forest); font-size: 11px; line-height: 1.7; white-space: pre-line; overflow-wrap: anywhere; }
    .detail-note { padding: 12px; border-left: 3px solid var(--sage-deep); background: #f3f6ef; color: var(--forest-soft); font-size: 11px; line-height: 1.8; white-space: pre-line; }
    .status-reminder { margin-top: 15px; color: var(--muted); font-size: 9px; }
</style>
@endpush