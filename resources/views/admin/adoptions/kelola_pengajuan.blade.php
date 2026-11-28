
@extends('admin.layout')

@section('title', 'Kelola Pengajuan')

@push('styles')
<style>
    .filter {
        min-height: 40px;
        border-color: #dfe5da;
        border-radius: 4px;
        background: #fffefa;
        color: #284638;
        font-family: inherit;
        font-size: 10px;
    }

    .application-card {
        overflow: hidden;
        border: 1px solid #e8ebe1;
        border-radius: 7px;
        background: #fffefa;
    }

    .application-head {
        display: grid;
        grid-template-columns: 90px minmax(0, 1fr) auto;
        align-items: center;
        gap: 15px;
        padding: 16px 18px;
        border-bottom: 1px solid #e8ebe1;
    }

    .pet-photo {
        width: 90px;
        height: 74px;
        border-radius: 5px;
        object-fit: cover;
        background: #dce8d7;
    }

    .pet-name {
        margin: 0;
        color: #284638;
        font-size: 15px;
        font-weight: 700;
    }

    .pet-meta, .application-date {
        margin: 4px 0 0;
        color: #748176;
        font-size: 10px;
    }

    .status-badge {
        display: inline-flex;
        min-height: 24px;
        align-items: center;
        padding: 0 10px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-waiting { background: #f5efdf; color: #806b35; }
    .status-approved { background: #e6f1e5; color: #416d47; }
    .status-rejected { background: #f7e9e5; color: #985b4e; }

    .application-content {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        padding: 18px;
    }

    .section-label {
        margin: 0 0 10px;
        color: #284638;
        font-size: 11px;
        font-weight: 700;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: 105px 1fr;
        gap: 7px 10px;
        margin: 0;
    }

    .detail-grid dt {
        color: #748176;
        font-size: 9px;
        font-weight: 500;
    }

    .detail-grid dd {
        margin: 0;
        color: #486654;
        font-size: 10px;
        line-height: 1.6;
        overflow-wrap: anywhere;
        white-space: pre-line;
    }

    .note-label {
        color: #284638;
        font-size: 10px;
        font-weight: 600;
    }

    .note-field {
        min-height: 75px;
        border-color: #dfe5da;
        border-radius: 4px;
        font-family: inherit;
        font-size: 10px;
    }

    .note-field:focus {
        border-color: #7f9b7c;
        box-shadow: 0 0 0 3px rgb(127 155 124 / 14%);
    }

    .action-row {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 10px;
    }

    .action-button {
        min-height: 36px;
        padding: 0 13px;
        border: 1px solid transparent;
        border-radius: 4px;
        font: inherit;
        font-size: 10px;
        font-weight: 600;
    }

    .approve-button {
        background: #284638;
        color: white;
    }

    .approve-button:hover {
        background: #355b46;
        color: white;
    }

    .reject-button {
        border-color: #e3c9c1;
        background: #fffaf8;
        color: #925b4c;
    }

    .reject-button:hover {
        background: #f7e9e5;
        color: #925b4c;
    }

    .final-note {
        padding: 12px;
        border-radius: 4px;
        background: #f3f6ef;
        color: #486654;
        font-size: 10px;
        line-height: 1.7;
        white-space: pre-line;
    }

    .empty-state {
        padding: 55px 20px;
        border: 1px dashed #cbd8c9;
        border-radius: 6px;
        background: #fffefa;
        color: #748176;
        text-align: center;
    }

    @media (max-width: 767px) {
        .application-head {
            grid-template-columns: 72px minmax(0, 1fr);
            gap: 11px;
            padding: 13px;
        }

        .pet-photo {
            width: 72px;
            height: 68px;
        }

        .application-head > .status-badge {
            grid-column: 2;
            justify-self: start;
        }

        .application-content {
            grid-template-columns: 1fr;
            gap: 18px;
            padding: 14px;
        }
    }
</style>
@endpush

@section('content')

<div class="mb-4">
    <h1 class="page-title">Kelola Pengajuan</h1>
    <p class="page-copy">
        Tinjau permohonan adopter dan perbarui status dengan catatan yang jelas.
    </p>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        {{ $errors->first() }}
    </div>
@endif

<form class="d-flex flex-wrap gap-2 mb-3"
      method="GET"
      action="{{ route('admin.adoptions.index') }}">

    <select class="form-select filter w-auto"
            name="status"
            aria-label="Filter status pengajuan">

        <option value="">Semua status</option>
        <option value="menunggu" @selected($status === 'menunggu')>Menunggu</option>
        <option value="disetujui" @selected($status === 'disetujui')>Disetujui</option>
        <option value="ditolak" @selected($status === 'ditolak')>Ditolak</option>
    </select>

    <button class="btn btn-sm btn-outline-success" type="submit">
        Terapkan
    </button>
</form>

@forelse ($applications as $application)

    @php
        $statusClass = match (strtolower($application->status)) {
            'menunggu', 'pending', 'dalam proses' => 'status-waiting',
            'disetujui', 'approved', 'accepted' => 'status-approved',
            'ditolak', 'rejected' => 'status-rejected',
            default => 'status-waiting',
        };

        $isWaiting = in_array(
            $application->status,
            \App\Models\AdoptionRequest::WAITING_STATUSES,
            true
        );
    @endphp

    <article class="application-card mb-3">

        <div class="application-head">

            <img class="pet-photo"
                 src="{{ $application->animal->photo_url }}"
                 alt="{{ $application->animal->name }}">

            <div>
                <h2 class="pet-name">
                    {{ $application->animal->name }}
                </h2>

                <p class="pet-meta">
                    {{ $application->animal->type }}
                    {{ $application->animal->breed ? ' · '.$application->animal->breed : '' }}
                    · {{ $application->animal->age }}
                </p>

                <p class="application-date">
                    {{ $application->created_at->format('d/m/Y H:i') }}
                    · {{ $application->user->name }}
                    ({{ $application->user->email }})
                </p>
            </div>

            <span class="status-badge {{ $statusClass }}">
                {{ $application->status_label }}
            </span>

        </div>

        <div class="application-content">

            <section>
                <h3 class="section-label">Data pemohon</h3>

                <dl class="detail-grid">
                    <dt>Nama lengkap</dt>
                    <dd>{{ $application->full_name }}</dd>

                    <dt>WhatsApp</dt>
                    <dd>{{ $application->phone }}</dd>

                    <dt>Alamat</dt>
                    <dd>{{ $application->address }}</dd>

                    <dt>Tempat tinggal</dt>
                    <dd>{{ ucfirst($application->housing_type) }}</dd>

                    <dt>Alasan</dt>
                    <dd>{{ $application->reason }}</dd>
                </dl>
            </section>

            <section>

                @if ($isWaiting)

                    <h3 class="section-label">Tinjau pengajuan</h3>

                    <form method="POST"
                          action="{{ route('admin.adoptions.update', $application) }}">

                        @csrf
                        @method('PATCH')

                        <label class="note-label d-block mb-1"
                               for="admin-note-{{ $application->id }}">
                            Catatan untuk pemohon (opsional)
                        </label>

                        <textarea
                            class="form-control note-field"
                            id="admin-note-{{ $application->id }}"
                            name="admin_note"
                            maxlength="2000"
                            placeholder="Tulis catatan atau alasan keputusan...">{{ old('admin_note') }}</textarea>

                        <div class="action-row">

                            <button class="action-button approve-button"
                                    name="decision"
                                    value="approve"
                                    type="submit">
                                Setujui
                            </button>

                            <button class="action-button reject-button"
                                    name="decision"
                                    value="reject"
                                    type="submit">
                                Tolak
                            </button>

                        </div>
                    </form>

                @else

                    <h3 class="section-label">Catatan admin</h3>

                    @if ($application->admin_note)
                        <p class="final-note mb-0">
                            {{ $application->admin_note }}
                        </p>
                    @else
                        <p class="text-secondary small mb-0">
                            Tidak ada catatan.
                        </p>
                    @endif

                @endif

            </section>

        </div>
    </article>

@empty

    <div class="empty-state">
        <div class="fs-3 mb-2" aria-hidden="true">🐾</div>
        <h2 class="h6 text-success">Belum ada pengajuan</h2>
        <p class="small mb-0">
            Pengajuan user akan muncul di halaman ini.
        </p>
    </div>

@endforelse

<div class="mt-3">
    {{ $applications->links() }}
</div>

@endsection
