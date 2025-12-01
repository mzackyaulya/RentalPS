@extends('layout.main')

@section('title', 'Tambah Console')

@section('content')

<div class="py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-white">Tambah Console</h2>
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

            <form action="{{ route('console.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Console</label>
                    <input type="text" name="nama" class="form-control"
                           placeholder="Contoh: Playstation 5 VIP">
                </div>

                <div class="mb-3">
                    <label class="form-label">Lokasi</label>
                    <input type="text" name="lokasi" class="form-control"
                           placeholder="Contoh: Ruang A, Lantai 2">
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Console
                </button>

            </form>

        </div>
    </div>

</div>

@endsection
