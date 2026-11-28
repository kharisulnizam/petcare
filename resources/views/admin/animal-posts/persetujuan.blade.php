
@extends('admin.layout')

@section('title', 'Persetujuan Postingan Anabul')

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

    .post-card {
        overflow: hidden;
        margin-bottom: 14px;
        border: 1px solid #e8ebe1;
        border-radius: 7px;
        background: #fffefa;
    }

    .post-head {
        display: grid;
        grid-template-columns: 128px minmax(0, 1fr) auto;
        align-items: center;
        gap: 16px;
        padding: 15px 17px;
        border-bottom: 1px solid #e8ebe1;
    }

    .post-image {
        width: 128px;
        height: 98px;
        border-radius: 5px;
        object-fit: cover;
        background: #dce8d7;
    }

    .post-name {
        margin: 0;
        color: #284638;
        font-size: 15px;
        font-weight: 700;
    }

    .post-meta {
        margin: 5px 0 0;
        color: #748176;
        font-size: 10px;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .approval-badge {
        display: inline-flex;
        min-height: 24px;
        align-items: center;
        padding: 0 10px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 600;
        white-space: nowrap;
    }

    .badge-pending { background: #f5efdf; color: #806b35; }
    .badge-approved { background: #e6f1e5; color: #416d47; }
    .badge-rejected { background: #f7e9e5; color: #985b4e; }

    .post-content {
        display: grid;
        grid-template-columns: minmax(0, 1.25fr) minmax(260px, .75fr);
        gap: 24px;
        padding: 18px;
    }

    .section-label {
        margin: 0 0 10px;
        color: #284638;
        font-size: 11px;
        font-weight: 700;
    }

    .description {
        color: #486654;
        font-size: 10px;
        line-height: 1.75;
        white-space: pre-line;
    }

    .rejection-reason {
        padding: 10px;
        border-radius: 4px;
        background: #f8eee9;
        color: #8c594a;
        font-size: 10px;
        line-height: 1.7;
        white-space: pre-line;
    }

    .reason-field {
        min-height: 83px;
        border-color: #dfe5da;
        border-radius: 4px;
        font-family: inherit;
        font-size: 10px;
    }

    .reason-field:focus {
        border-color: #7f9b7c;
        box-shadow: 0 0 0 3px rgb(127 155 124 / 14%);
    }

    .review-actions {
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

    .empty-state {
        padding: 50px 18px;
        border: 1px dashed #cbd8c9;
        border-radius: 6px;
        background: #fffefa;
        color: #748176;
        text-align: center;
    }

    @media (max-width: 767px) {
        .post-head {
            grid-template-columns: 82px minmax(0, 1fr);
            gap: 11px;
            padding: 13px;
        }

        .post-image {
            width: 82px;
            height: 78px;
        }

        .post-head > .approval-badge {
            grid-column: 2;
            justify-self: start;
        }

        .post-content {
            grid-template-columns: 1fr;
            gap: 18px;
            padding: 14px;
        }
    }
</style>
@endpush

@section('content')

<div class="mb-4">
    <h1 class="page-title">Persetujuan Postingan Anabul</h1>
    <p class="page-copy">
        Periksa detail dan foto sebelum postingan dipublikasikan di katalog PetCare.
    </p>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        {{ $errors->first() }}
    </div>
@endif

<form class="d-flex flex-wrap gap-2 mb-3"
      method="GET"
      action="{{ route('admin.animal-posts.index') }}">

    <select class="form-select filter w-auto"
            name="status"
            aria-label="Filter status persetujuan">

        <option value="">Semua status</option>
        <option value="pending" @selected($status === 'pending')>Menunggu</option>
        <option value="approved" @selected($status === 'approved')>Disetujui</option>
        <option value="rejected" @selected($status === 'rejected')>Ditolak</option>
    </select>

    <button class="btn btn-sm btn-outline-success" type="submit">
        Terapkan
    </button>
</form>

@forelse ($posts as $post)

    @php
        $badgeClass = match ($post->approval_status) {
            \App\Models\Animal::APPROVAL_APPROVED => 'badge-approved',
            \App\Models\Animal::APPROVAL_REJECTED => 'badge-rejected',
            default => 'badge-pending',
        };
    @endphp

    <article class="post-card">

        <div class="post-head">

            <img class="post-image"
                 src="{{ $post->photo_url }}"
                 alt="{{ $post->name }}">

            <div>
                <h2 class="post-name">
                    {{ $post->name }} · {{ $post->type }}
                </h2>

                <p class="post-meta">
                    {{ $post->breed ?: 'Ras campuran' }}
                    · {{ $post->age }}
                    · {{ $post->gender }}
                    <br>
                    Diposting {{ $post->created_at->format('d/m/Y H:i') }}
                    oleh {{ $post->owner->name }}
                    ({{ $post->owner->email }})
                </p>
            </div>

            <span class="approval-badge {{ $badgeClass }}">
                {{ $post->approval_status_label }}
            </span>

        </div>

        <div class="post-content">

            <section>
                <h3 class="section-label">Informasi hewan</h3>

                <p class="description mb-2">
                    {{ $post->description }}
                </p>

                <p class="post-meta mb-2">
                    <strong>Vaksin/kesehatan:</strong>
                    {{ $post->vaccination_info ?: 'Tidak dicantumkan' }}
                </p>

                <p class="description mb-0">
                    <strong>Alasan mencarikan adopter:</strong>
                    <br>
                    {{ $post->adoption_reason }}
                </p>

                @if (
                    $post->approval_status === \App\Models\Animal::APPROVAL_REJECTED
                    && $post->rejection_reason
                )
                    <p class="rejection-reason mt-3 mb-0">
                        <strong>Alasan penolakan:</strong>
                        {{ $post->rejection_reason }}
                    </p>
                @endif
            </section>

            <section>

                @if ($post->approval_status === \App\Models\Animal::APPROVAL_PENDING)

                    <h3 class="section-label">Keputusan admin</h3>

                    <form method="POST"
                          action="{{ route('admin.animal-posts.update', $post) }}">

                        @csrf
                        @method('PATCH')

                        <label class="section-label"
                               for="rejection-reason-{{ $post->id }}">
                            Alasan penolakan
                        </label>

                        <textarea
                            class="form-control reason-field"
                            id="rejection-reason-{{ $post->id }}"
                            name="rejection_reason"
                            maxlength="2000"
                            placeholder="Wajib diisi jika posting ditolak"></textarea>

                        <div class="review-actions">

                            <button class="action-button approve-button"
                                    name="decision"
                                    value="approve"
                                    type="submit">
                                Setujui & Publikasikan
                            </button>

                            <button class="action-button reject-button"
                                    name="decision"
                                    value="reject"
                                    type="submit">
                                Tolak Postingan
                            </button>

                        </div>
                    </form>

                @else

                    <h3 class="section-label">Status publikasi</h3>

                    <p class="post-meta">
                        {{ $post->approval_status === \App\Models\Animal::APPROVAL_APPROVED
                            ? 'Posting tampil di katalog publik.'
                            : 'Posting tidak ditampilkan di katalog publik.' }}
                    </p>

                @endif

            </section>

        </div>
    </article>

@empty

    <div class="empty-state">
        <div class="fs-3 mb-2" aria-hidden="true">🐾</div>
        <h2 class="h6 text-success">Tidak ada postingan</h2>
        <p class="small mb-0">
            Posting user akan muncul di antrean ini.
        </p>
    </div>

@endforelse

<div class="mt-3">
    {{ $posts->links() }}
</div>

@endsection
