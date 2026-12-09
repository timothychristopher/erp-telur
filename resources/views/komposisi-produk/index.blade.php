@extends('layouts.app')

@section('konten')
<h2 class="mb-4 text-dark">Komposisi / Resep Produk</h2>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle"></i> {{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show"><i class="fas fa-exclamation-triangle"></i> {{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif
@if($errors->any())
    <div class="alert alert-danger">
        <div class="fw-bold mb-1">Periksa input:</div>
        <ul class="mb-0">
            @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
        </ul>
    </div>
@endif

<div class="row">
    <div class="col-lg-5 mb-4">
        <div class="card shadow-sm border-0" style="border-top:4px solid #6f42c1 !important;">
            <div class="card-body">
                <h5 class="mb-3" style="color:#6f42c1;"><i class="fas fa-clipboard-list"></i> Buat Komposisi Produk</h5>
                <form action="{{ route('komposisi-produk.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">PRODUK</label>
                        <select name="produk_id" class="form-select" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach($produks as $p)
                                <option value="{{ $p->id }}" {{ old('produk_id') == $p->id ? 'selected' : '' }}>{{ $p->kode_produk }} - {{ $p->nama_produk }}</option>
                            @endforeach
                        </select>
                        <div class="form-text">1 produk = 1 resep utama (MVP).</div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">KODE RESEP (OPSIONAL)</label>
                            <input type="text" name="kode_resep" class="form-control" value="{{ old('kode_resep') }}" placeholder="RSP-LEW-001">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">STATUS</label>
                            <select name="is_active" class="form-select">
                                <option value="1" {{ old('is_active','1') == '1' ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label small fw-bold text-muted">BASIS BATCH (KG)</label>
                            <input type="number" step="0.01" min="0.01" name="basis_batch_kg" class="form-control" value="{{ old('basis_batch_kg', 100) }}" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label small fw-bold text-muted">TARGET HASIL (KG)</label>
                            <input type="number" step="0.01" min="0.01" name="target_hasil_kg" class="form-control" value="{{ old('target_hasil_kg') }}" placeholder="95">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label small fw-bold text-muted">TOLERANSI (%)</label>
                            <input type="number" step="0.01" min="0" max="100" name="toleransi_persen" class="form-control" value="{{ old('toleransi_persen', 5) }}">
                        </div>
                    </div>

                    <div class="mb-3 p-3 border rounded bg-light">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label small fw-bold text-primary mb-0">KOMPOSISI BAHAN BAKU (PER BATCH)</label>
                            <button type="button" class="btn btn-sm btn-outline-primary" id="addBahanRow"><i class="fas fa-plus"></i> Tambah</button>
                        </div>
                        <div id="bahanRows">
                            <div class="row g-2 mb-2 bahan-row">
                                <div class="col-7">
                                    <select name="bahan_baku_id[]" class="form-select form-select-sm">
                                        <option value="">-- Pilih Bahan --</option>
                                        @foreach($bahanBakus as $b)
                                            <option value="{{ $b->id }}">{{ $b->nama_bahan }} ({{ $b->satuan->nama_satuan ?? 'kg' }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-3"><input type="number" step="0.01" min="0.01" name="bahan_qty[]" class="form-control form-control-sm" placeholder="Qty"></div>
                                <div class="col-2 d-grid"><button type="button" class="btn btn-sm btn-outline-danger remove-row">X</button></div>
                                <div class="col-6"><input type="text" name="bahan_satuan[]" class="form-control form-control-sm" placeholder="Satuan (opsional, mis. kg)"></div>
                                <div class="col-6"><input type="text" name="bahan_keterangan[]" class="form-control form-control-sm" placeholder="Keterangan (opsional)"></div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3 p-3 border rounded bg-light">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label small fw-bold text-warning mb-0">KOMPOSISI KEMASAN (PER BATCH)</label>
                            <button type="button" class="btn btn-sm btn-outline-warning" id="addKemasanRow"><i class="fas fa-plus"></i> Tambah</button>
                        </div>
                        <div id="kemasanRows">
                            <div class="row g-2 mb-2 kemasan-row">
                                <div class="col-7">
                                    <select name="kemasan_id[]" class="form-select form-select-sm">
                                        <option value="">-- Pilih Kemasan --</option>
                                        @foreach($kemasans as $k)
                                            <option value="{{ $k->id }}">{{ $k->nama_kemasan }} {{ $k->kapasitas ? '(' . $k->kapasitas . ')' : '' }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-3"><input type="number" step="0.01" min="0.01" name="kemasan_qty[]" class="form-control form-control-sm" placeholder="Qty"></div>
                                <div class="col-2 d-grid"><button type="button" class="btn btn-sm btn-outline-danger remove-row">X</button></div>
                                <div class="col-6"><input type="text" name="kemasan_satuan[]" class="form-control form-control-sm" placeholder="Satuan (pcs)" value="pcs"></div>
                                <div class="col-6"><input type="text" name="kemasan_keterangan[]" class="form-control form-control-sm" placeholder="Keterangan (opsional)"></div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">CATATAN</label>
                        <textarea name="catatan" class="form-control" rows="2" placeholder="Contoh: Resep liquid egg whole 1L, loss wajar 2-5%">{{ old('catatan') }}</textarea>
                    </div>

                    <div class="alert alert-info py-2 small mb-3">
                        <i class="fas fa-info-circle"></i> Rules make-sense: minimal 1 komponen, qty &gt; 0, tidak boleh duplikat, target hasil tidak boleh tidak wajar. Saat produksi, sistem hanya memberi <strong>warning</strong> (tidak memblokir).
                    </div>

                    <button type="submit" class="btn text-white w-100" style="background-color:#6f42c1;"><i class="fas fa-save"></i> Simpan Komposisi</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0 text-secondary"><i class="fas fa-list"></i> Daftar Komposisi Produk</h5>
                    <span class="badge bg-light text-dark border">{{ $compositions->count() }} resep</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th>Komposisi</th>
                                <th>Batch/Target</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($compositions as $c)
                                <tr>
                                    <td>
                                        <div class="fw-bold">{{ $c->produk->nama_produk ?? '-' }}</div>
                                        <div class="small text-muted">{{ $c->kode_resep ?: 'Tanpa kode resep' }}</div>
                                    </td>
                                    <td class="small">
                                        @php $bCount = $c->items->where('tipe','bahan_baku')->count(); $kCount = $c->items->where('tipe','kemasan')->count(); @endphp
                                        <div><span class="badge bg-primary">{{ $bCount }} bahan</span> <span class="badge bg-warning text-dark">{{ $kCount }} kemasan</span></div>
                                        <div class="text-muted mt-1">
                                            @foreach($c->items->take(3) as $it)
                                                <div>• {{ $it->tipe === 'bahan_baku' ? ($it->bahanBaku->nama_bahan ?? 'Bahan') : ($it->kemasan->nama_kemasan ?? 'Kemasan') }}: {{ rtrim(rtrim(number_format((float)$it->qty_per_batch,2,'.',''), '0'), '.') }} {{ $it->satuan ?: '' }}</div>
                                            @endforeach
                                            @if($c->items->count() > 3)<div class="text-muted">+{{ $c->items->count() - 3 }} item lagi</div>@endif
                                        </div>
                                    </td>
                                    <td class="small">
                                        <div>Basis: <strong>{{ rtrim(rtrim(number_format((float)$c->basis_batch_kg,2,'.',''), '0'), '.') }} kg</strong></div>
                                        <div>Target: {{ $c->target_hasil_kg ? rtrim(rtrim(number_format((float)$c->target_hasil_kg,2,'.',''), '0'), '.') . ' kg' : '-' }}</div>
                                        <div>Toleransi: {{ rtrim(rtrim(number_format((float)$c->toleransi_persen,2,'.',''), '0'), '.') }}%</div>
                                    </td>
                                    <td>
                                        @if($c->is_active)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-secondary">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('komposisi-produk.edit', $c->id) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="fas fa-edit"></i></a>
                                            <form action="{{ route('komposisi-produk.destroy', $c->id) }}" method="POST" onsubmit="return confirm('Hapus komposisi produk ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada komposisi produk. Buat resep pertama di form kiri.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    function bindRemoveButtons(scope) {
        (scope || document).querySelectorAll('.remove-row').forEach(function (btn) {
            if (btn.dataset.bound) return;
            btn.dataset.bound = '1';
            btn.addEventListener('click', function () {
                const row = btn.closest('.bahan-row, .kemasan-row');
                const container = row.parentElement;
                const rows = container.querySelectorAll('.bahan-row, .kemasan-row');
                if (rows.length <= 1) {
                    row.querySelectorAll('input').forEach(i => i.value = '');
                    row.querySelectorAll('select').forEach(s => s.value = '');
                    const satuan = row.querySelector('input[name="kemasan_satuan[]"]');
                    if (satuan) satuan.value = 'pcs';
                    return;
                }
                row.remove();
            });
        });
    }

    const bahanRows = document.getElementById('bahanRows');
    const kemasanRows = document.getElementById('kemasanRows');
    const bahanTemplate = bahanRows.querySelector('.bahan-row').cloneNode(true);
    const kemasanTemplate = kemasanRows.querySelector('.kemasan-row').cloneNode(true);

    document.getElementById('addBahanRow').addEventListener('click', function () {
        const clone = bahanTemplate.cloneNode(true);
        clone.querySelectorAll('input').forEach(i => i.value = '');
        clone.querySelectorAll('select').forEach(s => s.value = '');
        bahanRows.appendChild(clone);
        bindRemoveButtons(clone);
    });

    document.getElementById('addKemasanRow').addEventListener('click', function () {
        const clone = kemasanTemplate.cloneNode(true);
        clone.querySelectorAll('input').forEach(i => { i.value = i.name === 'kemasan_satuan[]' ? 'pcs' : ''; });
        clone.querySelectorAll('select').forEach(s => s.value = '');
        kemasanRows.appendChild(clone);
        bindRemoveButtons(clone);
    });

    bindRemoveButtons(document);
});
</script>
@endsection
