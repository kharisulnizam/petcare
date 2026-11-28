@extends('user.layout')

@section('title', 'Dashboard')

@section('content')
    <h1 class="page-title">Halo, {{ auth()->user()->name }}</h1>
    <p class="page-subtitle">Pantau perjalanan adopsimu dan kabar dari tim PetCare.</p>

    @php
        $waitingCount = (int) $counts->get('menunggu', 0) + (int) $counts->get('pending', 0);
        $approvedCount = (int) $counts->get('disetujui', 0) + (int) $counts->get('approved', 0) + (int) $counts->get('accepted', 0);
        $rejectedCount = (int) $counts->get('ditolak', 0) + (int) $counts->get('rejected', 0);
    @endphp

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-4"><div class="panel p-3"><span class="text-secondary small">Total pengajuan</span><div class="fs-3 fw-semibold text-success">{{ $counts->sum() }}</div></div></div>
        <div class="col-6 col-sm-4"><div class="panel p-3"><span class="text-secondary small">Menunggu</span><div class="fs-3 fw-semibold text-success">{{ $waitingCount }}</div></div></div>
        <div class="col-6 col-sm-4"><div class="panel p-3"><span class="text-secondary small">Selesai ditinjau</span><div class="fs-3 fw-semibold text-success">{{ $approvedCount + $rejectedCount }}</div></div></div>
    </div>

    <div class="d-flex justify-content-between align-items-center gap-3 mb-3">
        <h2 class="h6 fw-semibold mb-0">Pengajuan terbaru</h2>
        <a href="{{ route('user.adoptions.index') }}" class="small text-success text-decoration-none">Lihat semua</a>
    </div>
    @if ($applications->isEmpty())
        <section class="panel p-4 p-md-5 text-center">
            <div class="display-6 mb-2" aria-hidden="true">🐾</div>
            <h2 class="h5 fw-semibold text-success">Perjalanan adopsimu dimulai di sini</h2>
            <p class="text-secondary small mb-3">Belum ada pengajuan. Temukan sahabat yang cocok untukmu.</p>
            <a class="button" href="{{ route('catalog') }}">Cari Hewan</a>
        </section>
    @else
        <div class="panel table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th class="ps-3">Hewan</th><th>Tanggal</th><th>Status</th><th class="text-end pe-3">Detail</th></tr></thead>
                <tbody>
                @foreach ($applications as $application)
                    <tr>
                        <td class="ps-3"><div class="d-flex align-items-center gap-2"><img src="{{ $application->animal->photo_url }}" alt="{{ $application->animal->name }}" style="width:48px;height:44px;object-fit:cover;border-radius:4px"><span class="fw-semibold small">{{ $application->animal->name }}</span></div></td>
                        <td class="small text-secondary">{{ $application->created_at->format('d/m/Y') }}</td>
                        <td><span class="badge text-bg-light">{{ $application->status_label }}</span></td>
                        <td class="text-end pe-3"><a class="small text-success text-decoration-none" href="{{ route('user.adoptions.show', $application) }}">Buka</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection