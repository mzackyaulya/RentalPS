@extends('layout.main')

@section('title', 'Edit Console')

@section('content')

<div class="py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-white">Edit Console</h2>
        <a href="{{ route('console.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    {{-- Error Validation --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan!</strong><br>
            <ul class="mt-2 mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card bg-dark text-white">
        <div class="card-body">

            <form action="{{ route('console.update', $console->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Kode console --}}
                <div class="mb-3">
                    <label class="form-label">Kode Console <span class="text-danger">*</span></label>
                    <input type="text"
                           name="kode"
                           class="form-control"
                           value="{{ old('kode', $console->kode) }}"
                           required>
                    <small class="text-muted">Contoh: PS001, PS002, dll.</small>
                </div>

                {{-- Nama --}}
                <div class="mb-3">
                    <label class="form-label">Nama Console</label>
                    <input type="text"
                           name="nama"
                           class="form-control"
                           value="{{ old('nama', $console->nama) }}"
                           placeholder="Contoh: Playstation 5 VIP">
                </div>

                {{-- Lokasi --}}
                <div class="mb-3">
                    <label class="form-label">Lokasi</label>
                    <input type="text"
                           name="lokasi"
                           class="form-control"
                           value="{{ old('lokasi', $console->lokasi) }}"
                           placeholder="Contoh: Ruang A, Lantai 2">
                </div>

                {{-- Status --}}
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="idle" {{ old('status', $console->status) === 'idle' ? 'selected' : '' }}>Idle</option>
                        <option value="running" {{ old('status', $console->status) === 'running' ? 'selected' : '' }}>Running</option>
                        <option value="off" {{ old('status', $console->status) === 'off' ? 'selected' : '' }}>Off</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Perubahan
                </button>

            </form>

        </div>
    </div>

</div>

@endsection
