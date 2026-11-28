@extends('user.layout')

@section('title', 'Postingan Saya')

@section('content')
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
        <div><p class="text-success small fw-semibold text-uppercase mb-2">Kontribusi komunitas</p><h1 class="page-title">Postingan Hewan Saya</h1><p class="page-subtitle mb-0">Pantau status pemeriksaan setiap hewan yang kamu ajukan.</p></div>
        <a class="button-primary" href="{{ route('user.animal-posts.create') }}">+ Posting Hewan</a>
    </div>

    @if ($posts->isEmpty())
        <section class="empty-posts"><div class="display-6 mb-2" aria-hidden="true">🐾</div><h2 class="h5 fw-semibold text-success">Belum ada postingan</h2><p class="text-secondary small mb-3">Bantu hewan menemukan rumah dengan membagikan informasinya.</p><a class="button-primary" href="{{ route('user.animal-posts.create') }}">Posting Hewan</a></section>
    @else
        <div class="post-list">
            @foreach ($posts as $post)
                @php
                    $badgeClass = match ($post->approval_status) {
                        \App\Models\Animal::APPROVAL_APPROVED => 'badge-approved',
                        \App\Models\Animal::APPROVAL_REJECTED => 'badge-rejected',
                        default => 'badge-pending',
                    };
                @endphp
                <article class="post-row">
                    <img class="post-photo" src="{{ $post->photo_url }}" alt="{{ $post->name }}">
                    <div class="post-info"><div class="d-flex flex-wrap align-items-center gap-2"><h2 class="post-name">{{ $post->name }}</h2><span class="approval-badge {{ $badgeClass }}">{{ $post->approval_status_label }}</span></div><p class="post-meta">{{ $post->type }}{{ $post->breed ? ' · '.$post->breed : '' }} · {{ $post->age }} · {{ $post->created_at->format('d/m/Y') }}</p>@if ($post->approval_status === \App\Models\Animal::APPROVAL_REJECTED)<p class="rejection-reason mb-0"><strong>Alasan penolakan:</strong> {{ $post->rejection_reason ?: 'Tidak ada alasan yang dicatat.' }}</p>@endif</div>
                </article>
            @endforeach
        </div>
        <div class="mt-3">{{ $posts->links() }}</div>
    @endif
@endsection

@push('styles')
<style>
    .button-primary { display: inline-flex; min-height: 40px; align-items: center; justify-content: center; gap: 8px; padding: 0 15px; border: 0; border-radius: 4px; background: var(--forest); color: white; font: inherit; font-size: 10px; font-weight: 600; text-decoration: none; }
    .button-primary:hover { background: #355b46; color: white; }
    .empty-posts { padding: 52px 20px; border: 1px dashed #cbd8c9; border-radius: 6px; background: var(--paper); text-align: center; }
    .post-list { display: grid; gap: 12px; }
    .post-row { display: grid; grid-template-columns: 108px minmax(0, 1fr); align-items: center; gap: 16px; padding: 13px; border: 1px solid var(--line); border-radius: 6px; background: var(--paper); }
    .post-photo { width: 108px; height: 88px; border-radius: 4px; object-fit: cover; background: var(--sage); }
    .post-name { margin: 0; color: var(--forest); font-size: 14px; font-weight: 700; }
    .post-meta { margin: 6px 0 0; color: var(--muted); font-size: 9px; }
    .approval-badge { display: inline-flex; min-height: 22px; align-items: center; padding: 0 9px; border-radius: 20px; font-size: 9px; font-weight: 600; }
    .badge-pending { background: #f5efdf; color: #806b35; }
    .badge-approved { background: #e6f1e5; color: #416d47; }
    .badge-rejected { background: #f7e9e5; color: #985b4e; }
    .rejection-reason { margin-top: 8px; color: #925b4c; font-size: 9px; line-height: 1.65; }
    @media (max-width: 575px) { .post-row { grid-template-columns: 78px minmax(0, 1fr); gap: 11px; padding: 10px; } .post-photo { width: 78px; height: 78px; } }
</style>
@endpush