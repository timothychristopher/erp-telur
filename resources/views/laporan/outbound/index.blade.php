@extends('layouts.app')

@section('konten')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1 text-dark">Laporan Outbound</h2>
            <p class="text-muted mb-0">Rekap pengiriman keluar, status, dan total qty.</p>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-3">
        <div class="card-body">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small text-muted">Dari Tanggal</label>
                    <input type="date" name="tgl_mulai" class="form-control" value="{{ request('tgl_mulai') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Sampai Tanggal</label>
                    <input type="date" name="tgl_sampai" class="form-control" value="{{ request('tgl_sampai') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua</option>
                        @foreach(['Draft','Disiapkan','Dikirim','Selesai','Dibatalkan','Diretur'] as $st)
                            <option value="{{ $st }}" {{ request('status')==$st?'selected':'' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-primary w-100">Filter</button>
                    <a href="{{ route('laporan.outbound.pdf', request()->query()) }}" class="btn btn-danger w-100" target="_blank">PDF</a>
                </div>
            </form>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-3 mb-2"><div class="card border-0 shadow-sm"><div class="card-body py-3"><div class="text-muted small">Total Pengiriman</div><div class="h4 mb-0">{{ $summary['total'] }}</div></div></div></div>
        <div class="col-md-3 mb-2"><div class="card border-0 shadow-sm"><div class="card-body py-3"><div class="text-muted small">Total Qty</div><div class="h4 mb-0">{{ $summary['qty'] }}</div></div></div></div>
        <div class="col-md-2 mb-2"><div class="card border-0 shadow-sm"><div class="card-body py-3"><div class="text-muted small">Dikirim</div><div class="h4 mb-0">{{ $summary['dikirim'] }}</div></div></div></div>
        <div class="col-md-2 mb-2"><div class="card border-0 shadow-sm"><div class="card-body py-3"><div class="text-muted small">Selesai</div><div class="h4 mb-0">{{ $summary['selesai'] }}</div></div></div></div>
        <div class="col-md-2 mb-2"><div class="card border-0 shadow-sm"><div class="card-body py-3"><div class="text-muted small">Batal/Retur</div><div class="h4 mb-0">{{ $summary['batal_retur'] }}</div></div></div></div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>No. Pengiriman</th>
                            <th>Customer/Penerima</th>
                            <th>Ekspedisi</th>
                            <th>Item</th>
                            <th>Total Qty</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pengirimans as $p)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($p->tanggal)->format('d/m/Y') }}</td>
                            <td>{{ $p->no_pengiriman }}</td>
                            <td>{{ $p->customer->nama ?? $p->penerima }}</td>
                            <td>{{ $p->ekspedisi->nama ?? '-' }}</td>
                            <td>
                                @if($p->details->count())
                                    {{ $p->details->map(fn($d)=> ($d->produk->nama_produk ?? '-') . ' (' . $d->jumlah . ')')->implode(', ') }}
                                @else
                                    {{ $p->produk->nama_produk ?? '-' }} ({{ $p->jumlah ?? 0 }})
                                @endif
                            </td>
                            <td>{{ $p->total_qty }}</td>
                            <td><span class="badge bg-{{ $p->status_badge }}">{{ $p->status }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center text-muted py-3">Tidak ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
