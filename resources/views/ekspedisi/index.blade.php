@extends('layouts.app')

@section('konten')
    <h2 class="mb-4 text-dark">Master Ekspedisi (Outbound)</h2>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>
    @endif

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0" style="border-top: 4px solid #fd7e14 !important;">
                <div class="card-body">
                    <h5 class="card-title mb-3">Tambah Ekspedisi</h5>
                    <form action="{{ route('ekspedisi.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Nama Ekspedisi</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Telepon</label>
                            <input type="text" name="telepon" class="form-control">
                        </div>
                        <button type="submit" class="btn text-white w-100" style="background-color: #fd7e14;">
                            <i class="fas fa-save me-1"></i> Simpan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="mb-3 text-secondary"><i class="fas fa-truck-fast"></i> Daftar Ekspedisi</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama</th>
                                    <th>Telepon</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($ekspedisis as $e)
                                <tr>
                                    <td class="fw-bold">{{ $e->nama }}</td>
                                    <td>{{ $e->telepon ?? '-' }}</td>
                                    <td class="text-center">
                                        <details>
                                            <summary class="btn btn-sm btn-outline-primary mb-1">Edit</summary>
                                            <form action="{{ route('ekspedisi.update', $e->id) }}" method="POST" class="border rounded p-2 mt-2 text-start">
                                                @csrf
                                                @method('PUT')
                                                <div class="mb-2"><input type="text" name="nama" class="form-control form-control-sm" value="{{ $e->nama }}" required></div>
                                                <div class="mb-2"><input type="text" name="telepon" class="form-control form-control-sm" value="{{ $e->telepon }}" placeholder="Telepon"></div>
                                                <button class="btn btn-sm btn-primary">Simpan</button>
                                            </form>
                                        </details>
                                        <form action="{{ route('ekspedisi.destroy', $e->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus ekspedisi {{ $e->nama }}?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="3" class="text-center text-muted py-4">Belum ada ekspedisi.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
