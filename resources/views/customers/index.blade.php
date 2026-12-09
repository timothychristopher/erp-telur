@extends('layouts.app')

@section('konten')
    <h2 class="mb-4 text-dark">Master Customer (Outbound)</h2>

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
                    <h5 class="card-title mb-3">Tambah Customer</h5>
                    <form action="{{ route('customers.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Nama Customer</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Telepon</label>
                            <input type="text" name="telepon" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="3"></textarea>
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
                    <h5 class="mb-3 text-secondary"><i class="fas fa-users"></i> Daftar Customer</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama</th>
                                    <th>Telepon</th>
                                    <th>Alamat</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($customers as $c)
                                <tr>
                                    <td class="fw-bold">{{ $c->nama }}</td>
                                    <td>{{ $c->telepon ?? '-' }}</td>
                                    <td><small class="text-muted">{{ $c->alamat ?? '-' }}</small></td>
                                    <td class="text-center">
                                        <details>
                                            <summary class="btn btn-sm btn-outline-primary mb-1">Edit</summary>
                                            <form action="{{ route('customers.update', $c->id) }}" method="POST" class="border rounded p-2 mt-2 text-start">
                                                @csrf
                                                @method('PUT')
                                                <div class="mb-2"><input type="text" name="nama" class="form-control form-control-sm" value="{{ $c->nama }}" required></div>
                                                <div class="mb-2"><input type="text" name="telepon" class="form-control form-control-sm" value="{{ $c->telepon }}" placeholder="Telepon"></div>
                                                <div class="mb-2"><textarea name="alamat" class="form-control form-control-sm" rows="2">{{ $c->alamat }}</textarea></div>
                                                <button class="btn btn-sm btn-primary">Simpan</button>
                                            </form>
                                        </details>
                                        <form action="{{ route('customers.destroy', $c->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus customer {{ $c->nama }}?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada customer.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
