@extends('layout.main')

@section('title', 'Daftar Console')

@section('content')

<div class="py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-white">Daftar Console</h2>

        <a href="{{ route('console.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Console
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-dark table-striped align-middle">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($consoles as $console)
                    <tr>
                        <td>{{ $console->kode }}</td>
                        <td>{{ $console->nama ?? '-' }}</td>
                        <td>{{ $console->lokasi ?? '-' }}</td>
                        <td>
                            @if($console->status === 'running')
                                <span class="badge bg-success">Running</span>
                            @elseif($console->status === 'idle')
                                <span class="badge bg-secondary">Idle</span>
                            @else
                                <span class="badge bg-danger">Off</span>
                            @endif
                        </td>
                        <td>

                            <!-- Edit -->
                            <a href="{{ route('console.edit', $console->id) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil-square"></i>
                            </a>

                            <!-- Delete -->
                            <form action="{{ route('console.delete', $console->id) }}" method="POST"
                                  style="display:inline-block;"
                                  onsubmit="return confirm('Yakin ingin menghapus console ini?');">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-white-50 py-3">
                            Belum ada console yang ditambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
