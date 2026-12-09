@extends('layouts.app')

@section('konten')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1 text-dark">Manajemen Logistik Keluar (Outbound)</h2>
            <p class="text-muted mb-0">Draft, reservasi stok, pengiriman multi-item, tracking status, dan surat jalan.</p>
        </div>
        <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus fa-sm text-white-50"></i> Buat Pengiriman Baru
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-1"></i> <strong>Gagal!</strong> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="row mb-3">
        <div class="col-md-2 mb-2"><div class="card border-0 shadow-sm"><div class="card-body py-3"><div class="text-muted small">Total</div><div class="h4 mb-0">{{ $summary['total'] }}</div></div></div></div>
        <div class="col-md-2 mb-2"><div class="card border-0 shadow-sm"><div class="card-body py-3"><div class="text-muted small">Draft/Disiapkan</div><div class="h4 mb-0">{{ $summary['draft'] }}</div></div></div></div>
        <div class="col-md-2 mb-2"><div class="card border-0 shadow-sm"><div class="card-body py-3"><div class="text-muted small">Dikirim</div><div class="h4 mb-0 text-primary">{{ $summary['dikirim'] }}</div></div></div></div>
        <div class="col-md-2 mb-2"><div class="card border-0 shadow-sm"><div class="card-body py-3"><div class="text-muted small">Selesai</div><div class="h4 mb-0 text-success">{{ $summary['selesai'] }}</div></div></div></div>
        <div class="col-md-2 mb-2"><div class="card border-0 shadow-sm"><div class="card-body py-3"><div class="text-muted small">Batal/Retur</div><div class="h4 mb-0 text-danger">{{ $summary['batal_retur'] }}</div></div></div></div>
    </div>

    <div class="card shadow-sm border-0 mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('pengiriman.index') }}" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small text-muted">Cari</label>
                    <input type="text" name="q" class="form-control" value="{{ request('q') }}" placeholder="No pengiriman / penerima / resi / customer">
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        @foreach(['Draft','Disiapkan','Dikirim','Selesai','Dibatalkan','Diretur'] as $st)
                            <option value="{{ $st }}" {{ request('status')==$st?'selected':'' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">Dari Tanggal</label>
                    <input type="date" name="tanggal_dari" class="form-control" value="{{ request('tanggal_dari') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">Sampai Tanggal</label>
                    <input type="date" name="tanggal_sampai" class="form-control" value="{{ request('tanggal_sampai') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">Customer</label>
                    <select name="customer_id" class="form-select">
                        <option value="">Semua</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}" {{ request('customer_id')==$c->id?'selected':'' }}>{{ $c->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-1 d-grid">
                    <button class="btn btn-outline-primary">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle" width="100%" cellspacing="0">
                    <thead class="bg-light text-dark">
                        <tr>
                            <th>No. Pengiriman</th>
                            <th>Tanggal</th>
                            <th>Customer / Penerima</th>
                            <th>Item</th>
                            <th>Total Qty</th>
                            <th>Gudang</th>
                            <th>Ekspedisi / Resi</th>
                            <th>Status</th>
                            <th class="text-center" style="min-width:170px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pengirimans as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->no_pengiriman }}</strong>
                                @if($item->no_resi)<div class="small text-muted">Resi: {{ $item->no_resi }}</div>@endif
                            </td>
                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}
                                @if($item->jadwal_kirim)<div class="small text-muted">Jadwal: {{ \Carbon\Carbon::parse($item->jadwal_kirim)->format('d/m/Y H:i') }}</div>@endif
                            </td>
                            <td>
                                <div class="fw-bold">{{ $item->customer->nama ?? $item->penerima }}</div>
                                <small class="text-muted">{{ $item->penerima }} - {{ \Illuminate\Support\Str::limit($item->alamat_tujuan, 45) }}</small>
                            </td>
                            <td>
                                @php $details = $item->details; @endphp
                                @if($details->count() > 0)
                                    <ul class="mb-0 ps-3 small">
                                        @foreach($details->take(2) as $d)
                                            <li>{{ $d->produk->nama_produk ?? '-' }} ({{ $d->jumlah }})</li>
                                        @endforeach
                                        @if($details->count() > 2)<li class="text-muted">+{{ $details->count() - 2 }} item lain</li>@endif
                                    </ul>
                                @else
                                    <span class="small">{{ $item->produk->nama_produk ?? '-' }}</span>
                                @endif
                            </td>
                            <td><span class="badge bg-dark">{{ $item->total_qty }}</span></td>
                            <td>{{ $item->gudang->nama_gudang ?? '-' }}</td>
                            <td>
                                <div>{{ $item->ekspedisi->nama ?? '-' }}</div>
                                <small class="text-muted">{{ $item->kurir_nama ?? '' }} {{ $item->no_kendaraan ? '(' . $item->no_kendaraan . ')' : '' }}</small>
                            </td>
                            <td>
                                <span class="badge bg-{{ $item->status_badge }}">{{ $item->status }}</span>
                                @if($item->status == 'Dikirim' && $item->tanggal_dikirim)
                                    <div class="small text-muted">{{ \Carbon\Carbon::parse($item->tanggal_dikirim)->format('d/m H:i') }}</div>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('pengiriman.show', $item->id) }}" class="btn btn-info btn-sm mb-1" title="Detail / Tracking">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('pengiriman.pdf', $item->id) }}" class="btn btn-danger btn-sm mb-1" target="_blank" title="Surat Jalan">
                                    <i class="fas fa-file-pdf"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="9" class="text-center py-4 text-muted">Belum ada data pengiriman.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-2">{{ $pengirimans->links() }}</div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTambahLabel">Buat Pengiriman Outbound</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('pengiriman.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Status Awal</label>
                            <select name="status_awal" class="form-select" required>
                                <option value="Draft" {{ old('status_awal')=='Draft'?'selected':'' }}>Draft (reservasi stok)</option>
                                <option value="Dikirim" {{ old('status_awal')=='Dikirim'?'selected':'' }}>Langsung Dikirim (potong stok)</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Gudang Asal</label>
                            <select name="gudang_id" class="form-select" required>
                                <option value="">-- Pilih Gudang --</option>
                                @foreach($gudangs as $g)
                                    <option value="{{ $g->id }}" {{ old('gudang_id')==$g->id?'selected':'' }}>{{ $g->nama_gudang }} (Terpakai: {{ $g->terpakai }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Jadwal Kirim</label>
                            <input type="datetime-local" name="jadwal_kirim" class="form-control" value="{{ old('jadwal_kirim') }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Customer (opsional)</label>
                            <select name="customer_id" class="form-select">
                                <option value="">-- Pilih Customer / isi manual --</option>
                                @foreach($customers as $c)
                                    <option value="{{ $c->id }}" {{ old('customer_id')==$c->id?'selected':'' }}>{{ $c->nama }}</option>
                                @endforeach
                            </select>
                            <small class="text-muted">Master customer: <a href="{{ route('customers.index') }}" target="_blank">kelola</a></small>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Penerima</label>
                            <input type="text" name="penerima" class="form-control" value="{{ old('penerima') }}" placeholder="Nama penerima / toko" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Ekspedisi (opsional)</label>
                            <select name="ekspedisi_id" class="form-select">
                                <option value="">-- Pilih Ekspedisi --</option>
                                @foreach($ekspedisis as $e)
                                    <option value="{{ $e->id }}" {{ old('ekspedisi_id')==$e->id?'selected':'' }}>{{ $e->nama }}</option>
                                @endforeach
                            </select>
                            <small class="text-muted">Master ekspedisi: <a href="{{ route('ekspedisi.index') }}" target="_blank">kelola</a></small>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold">Nama Kurir/Driver</label>
                            <input type="text" name="kurir_nama" class="form-control" value="{{ old('kurir_nama') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">No. HP Kurir</label>
                            <input type="text" name="kurir_hp" class="form-control" value="{{ old('kurir_hp') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">No. Kendaraan</label>
                            <input type="text" name="no_kendaraan" class="form-control" value="{{ old('no_kendaraan') }}" placeholder="B 1234 XX">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">No. Resi / Referensi</label>
                            <input type="text" name="no_resi" class="form-control" value="{{ old('no_resi') }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Alamat Tujuan</label>
                            <textarea name="alamat_tujuan" class="form-control" rows="2" required>{{ old('alamat_tujuan') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Catatan</label>
                            <textarea name="catatan" class="form-control" rows="2" placeholder="Instruksi packing/pengiriman, dll.">{{ old('catatan') }}</textarea>
                        </div>
                    </div>

                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="mb-0 fw-bold">Item Produk (Multi-Item)</h6>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddItem"><i class="fas fa-plus"></i> Tambah Item</button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered align-middle" id="itemsTable">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:60%">Produk</th>
                                    <th style="width:25%">Jumlah</th>
                                    <th style="width:15%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="item-row">
                                    <td>
                                        <select name="items[0][produk_id]" class="form-select" required>
                                            <option value="">-- Pilih Produk --</option>
                                            @foreach($produks as $p)
                                                <option value="{{ $p->id }}">{{ $p->nama_produk }} (Stok: {{ $p->stok }} | Free: {{ $p->stok_tersedia }})</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td><input type="number" name="items[0][jumlah]" class="form-control" min="1" value="1" required></td>
                                    <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger btn-remove-item"><i class="fas fa-trash"></i></button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <small class="text-muted">* "Free" = stok - stok yang sudah direservasi draft pengiriman lain.</small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Pengiriman</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tableBody = document.querySelector('#itemsTable tbody');
    const btnAdd = document.getElementById('btnAddItem');
    let idx = 1;

    const productOptions = {!! json_encode($produks->map(function($p) {
        return [
            'id' => $p->id,
            'nama' => $p->nama_produk,
            'stok' => $p->stok,
            'free' => $p->stok_tersedia,
        ];
    })->values()->all()) !!};
    function escapeHtml(s){ return String(s).replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;').replaceAll(String.fromCharCode(34),'&quot;').replaceAll(String.fromCharCode(39),'&#039;'); }
    function productOptionsHtml() {
        return productOptions.map(function(p){
            return '<option value="' + p.id + '">' + escapeHtml(p.nama) + ' (Stok: ' + p.stok + ' | Free: ' + p.free + ')</option>';
        }).join('');
    }

    btnAdd.addEventListener('click', function () {
        const tr = document.createElement('tr');
        tr.className = 'item-row';
        tr.innerHTML = `
            <td>
                <select name="items[${idx}][produk_id]" class="form-select" required>
                    <option value="">-- Pilih Produk --</option>
                    ${productOptionsHtml()}
                </select>
            </td>
            <td><input type="number" name="items[${idx}][jumlah]" class="form-control" min="1" value="1" required></td>
            <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger btn-remove-item"><i class="fas fa-trash"></i></button></td>
        `;
        tableBody.appendChild(tr);
        idx++;
    });

    tableBody.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-remove-item');
        if (!btn) return;
        const rows = tableBody.querySelectorAll('.item-row');
        if (rows.length <= 1) {
            rows[0].querySelectorAll('select,input').forEach(el => { if (el.tagName === 'SELECT') el.selectedIndex = 0; else el.value = 1; });
            return;
        }
        btn.closest('tr').remove();
    });
});
</script>
@endsection
