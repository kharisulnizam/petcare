@extends('user.layout')

@section('title', 'Pengajuan Saya')

@section('content')
    <div class="d-flex align-items-end justify-content-between gap-3 mb-4">
        <div>
            <p class="text-success small fw-semibold text-uppercase mb-2">Perjalanan adopsi</p>
            <h1 class="page-title">Pengajuan Saya</h1>
            <p class="page-subtitle mb-0">Lihat perkembangan setiap pengajuan adopsimu.</p>
        </div>
        @if ($applications->isNotEmpty())<a class="button d-none d-sm-inline-flex" href="{{ route('catalog') }}">Cari Hewan</a>@endif
    </div>

    @if ($applications->isEmpty())
        <section class="panel p-4 p-md-5 text-center">
            <div class="display-6 mb-2" aria-hidden="true">🐾</div>
            <h2 class="h5 fw-semibold text-success">Belum ada pengajuan</h2>
            <p class="text-secondary small mb-3">Sahabat barumu mungkin sedang menunggu di katalog.</p>
            <a class="button" href="{{ route('catalog') }}">Cari Hewan</a>
        </section>
    @else
        <div class="d-grid gap-3">
            @foreach ($applications as $application)
                @php
                    $statusClass = match (strtolower($application->status)) {
                        'menunggu', 'pending' => 'status-waiting',
                        'disetujui', 'approved', 'accepted' => 'status-approved',
                        'ditolak', 'rejected' => 'status-rejected',
                        default => 'status-waiting',
                    };
                @endphp
                <article class="panel application-row">
                    <a class="application-image" href="{{ route('user.adoptions.show', $application) }}" aria-label="Detail pengajuan {{ $application->animal->name }}"><img src="{{ $application->animal->photo_url }}" alt="{{ $application->animal->name }}"></a>
                    <div class="application-main">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1"><h2 class="h6 fw-semibold mb-0">{{ $application->animal->name }}</h2><span class="status-badge {{ $statusClass }}">{{ $application->status_label }}</span></div>
                        <p class="application-meta mb-2">{{ $application->animal->type }}{{ $application->animal->breed ? ' · '.$application->animal->breed : '' }} · Diajukan {{ $application->created_at->format('d/m/Y') }}</p>
                        @if ($application->admin_note)<p class="admin-note mb-0"><strong>Catatan admin:</strong> {{ $application->admin_note }}</p>@endif
                    </div>
                    <a class="application-link" href="{{ route('user.adoptions.show', $application) }}">Lihat detail <span aria-hidden="true">→</span></a>
                </article>
            @endforeach
        </div>
        <div class="mt-3">{{ $applications->links() }}</div>
    @endif
@endsection

@push('styles')
<style>
    .application-row { display: grid; grid-template-columns: 116px minmax(0, 1fr) auto; align-items: center; gap: 18px; padding: 14px; }
    .application-image { display: block; overflow: hidden; width: 116px; height: 92px; border-radius: 5px; background: var(--sage); }
    .application-image img { width: 100%; height: 100%; object-fit: cover; }
    .application-meta { color: var(--muted); font-size: 10px; }
    .admin-note { color: var(--forest-soft); font-size: 10px; line-height: 1.65; }
    .status-badge { display: inline-flex; align-items: center; min-height: 23px; padding: 0 9px; border-radius: 20px; font-size: 9px; font-weight: 600; }
    .status-waiting { background: #f5efdf; color: #806b35; }
    .status-approved { background: #e6f1e5; color: #416d47; }
    .status-rejected { background: #f7e9e5; color: #985b4e; }
    .application-link { color: var(--forest); font-size: 10px; font-weight: 600; text-decoration: none; white-space: nowrap; }
    @media (max-width: 575px) {
        .application-row { grid-template-columns: 76px minmax(0, 1fr); gap: 12px; }
        .application-image { width: 76px; height: 76px; }
        .application-link { grid-column: 2; justify-self: start; }
    }
</style>
@endpush