
@extends('admin.layout')

@section('title', 'Kelola Anabul')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h1 class="page-title">Data Anabul</h1>
        <p class="page-copy mb-0">
            Kelola informasi anabul yang tersedia untuk diadopsi.
        </p>
    </div>

    <a href="{{ route('admin.animals.create') }}"
       class="btn btn-success"
       style="background:#284638;border-color:#284638;">
        + Tambah Hewan
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form class="row g-2 mb-3"
      method="GET"
      action="{{ route('admin.animals.index') }}">

    <div class="col-sm-6 col-md-4">
        <input
            class="form-control"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari nama atau ras">
    </div>

    <div class="col-sm-4 col-md-3">
        <select class="form-select" name="type">
            <option value="">Semua jenis</option>

            @foreach (\App\Models\Animal::TYPES as $type)
                <option value="{{ $type }}"
                    @selected(request('type') === $type)>
                    {{ $type }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-auto">
        <button class="btn btn-outline-success">Filter</button>
    </div>
</form>

<div class="bg-white border rounded-3 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-3">Anabul</th>
                    <th>Jenis / Ras</th>
                    <th>Umur</th>
                    <th>Kelamin</th>
                    <th>Status</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($animals as $animal)
                    <tr>
                        <td class="ps-3">
                            <div class="d-flex align-items-center gap-3">
                                <img
                                    class="animal-thumb"
                                    src="{{ $animal->photo_url }}"
                                    alt="{{ $animal->name }}"
                                    style="width:58px;height:52px;object-fit:cover;border-radius:9px;background:#dce8d7;">

                                <span class="fw-semibold">
                                    {{ $animal->name }}
                                </span>
                            </div>
                        </td>

                        <td>
                            {{ $animal->type }}
                            <br>
                            <small class="text-secondary">
                                {{ $animal->breed ?: 'Ras campuran' }}
                            </small>
                        </td>

                        <td>{{ $animal->age }}</td>
                        <td>{{ $animal->gender }}</td>

                        <td>
                            <span class="badge rounded-pill"
                                  style="background:#eaf1e6;color:#284638;">
                                {{ ucfirst($animal->status) }}
                            </span>
                        </td>

                        <td class="text-end pe-3 text-nowrap">
                            <a href="{{ route('admin.animals.edit', $animal) }}"
                               class="btn btn-sm btn-outline-success">
                                Edit
                            </a>

                            <form class="d-inline"
                                  method="POST"
                                  action="{{ route('admin.animals.destroy', $animal) }}"
                                  onsubmit="return confirm('Hapus data {{ $animal->name }}?')">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-sm btn-outline-danger">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6"
                            class="text-center text-secondary py-5">
                            Belum ada data hewan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $animals->links() }}
</div>

@endsection
