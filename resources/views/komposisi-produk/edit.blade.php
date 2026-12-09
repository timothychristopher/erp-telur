@extends('layouts.app')

@section('konten')
<h2 class="mb-4 text-dark">Edit Komposisi / Resep Produk</h2>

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

<div class="card shadow-sm border-0" style="border-top:4px solid #6f42c1 !important;">
    <div class="card-body">
        <form action="{{ route('komposisi-produk.update', $productComposition->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label small fw-bold text-muted">PRODUK</label>
                    <select name="produk_id" class="form-select" required>
                        @foreach($produks as $p)
                            <option value="{{ $p->id }}" {{ old('produk_id', $productComposition->produk_id) == $p->id ? 'selected' : '' }}>{{ $p->kode_produk }} - {{ $p->nama_produk }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label small fw-bold text-muted">KODE RESEP</label>
                    <input type="text" name="kode_resep" class="form-control" value="{{ old('kode_resep', $productComposition->kode_resep) }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label small fw-bold text-muted">STATUS</label>
                    <select name="is_active" class="form-select">
                        <option value="1" {{ old('is_active', $productComposition->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ old('is_active', $productComposition->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label small fw-bold text-muted">BASIS BATCH (KG)</label>
                    <input type="number" step="0.01" min="0.01" name="basis_batch_kg" class="form-control" value="{{ old('basis_batch_kg', $productComposition->basis_batch_kg) }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label small fw-bold text-muted">TARGET HASIL (KG)</label>
                    <input type="number" step="0.01" min="0.01" name="target_hasil_kg" class="form-control" value="{{ old('target_hasil_kg', $productComposition->target_hasil_kg) }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label small fw-bold text-muted">TOLERANSI (%)</label>
                    <input type="number" step="0.01" min="0" max="100" name="toleransi_persen" class="form-control" value="{{ old('toleransi_persen', $productComposition->toleransi_persen) }}">
                </div>
            </div>

            @php $bahanItems = $productComposition->items->where('tipe','bahan_baku')->values(); $kemasanItems = $productComposition->items->where('tipe','kemasan')->values(); @endphp

            <div class="mb-3 p-3 border rounded bg-light">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label small fw-bold text-primary mb-0">KOMPOSISI BAHAN BAKU</label>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="addBahanRow"><i class="fas fa-plus"></i> Tambah</button>
                </div>
                <div id="bahanRows">
                    @forelse($bahanItems as $it)
                        <div class="row g-2 mb-2 bahan-row">
                            <div class="col-7">
                                <select name="bahan_baku_id[]" class="form-select form-select-sm">
                                    <option value="">-- Pilih Bahan --</option>
                                    @foreach($bahanBakus as $b)
                                        <option value="{{ $b->id }}" {{ $it->bahan_baku_id == $b->id ? 'selected' : '' }}>{{ $b->nama_bahan }} ({{ $b->satuan->nama_satuan ?? 'kg' }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-3"><input type="number" step="0.01" min="0.01" name="bahan_qty[]" class="form-control form-control-sm" value="{{ $it->qty_per_batch }}"></div>
                            <div class="col-2 d-grid"><button type="button" class="btn btn-sm btn-outline-danger remove-row">X</button></div>
                            <div class="col-6"><input type="text" name="bahan_satuan[]" class="form-control form-control-sm" value="{{ $it->satuan }}" placeholder="Satuan"></div>
                            <div class="col-6"><input type="text" name="bahan_keterangan[]" class="form-control form-control-sm" value="{{ $it->keterangan }}" placeholder="Keterangan"></div>
                        </div>
                    @empty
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
                            <div class="col-6"><input type="text" name="bahan_satuan[]" class="form-control form-control-sm" placeholder="Satuan"></div>
                            <div class="col-6"><input type="text" name="bahan_keterangan[]" class="form-control form-control-sm" placeholder="Keterangan"></div>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="mb-3 p-3 border rounded bg-light">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label small fw-bold text-warning mb-0">KOMPOSISI KEMASAN</label>
                    <button type="button" class="btn btn-sm btn-outline-warning" id="addKemasanRow"><i class="fas fa-plus"></i> Tambah</button>
                </div>
                <div id="kemasanRows">
                    @forelse($kemasanItems as $it)
                        <div class="row g-2 mb-2 kemasan-row">
                            <div class="col-7">
                                <select name="kemasan_id[]" class="form-select form-select-sm">
                                    <option value="">-- Pilih Kemasan --</option>
                                    @foreach($kemasans as $k)
                                        <option value="{{ $k->id }}" {{ $it->kemasan_id == $k->id ? 'selected' : '' }}>{{ $k->nama_kemasan }} {{ $k->kapasitas ? '(' . $k->kapasitas . ')' : '' }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-3"><input type="number" step="0.01" min="0.01" name="kemasan_qty[]" class="form-control form-control-sm" value="{{ $it->qty_per_batch }}"></div>
                            <div class="col-2 d-grid"><button type="button" class="btn btn-sm btn-outline-danger remove-row">X</button></div>
                            <div class="col-6"><input type="text" name="kemasan_satuan[]" class="form-control form-control-sm" value="{{ $it->satuan }}" placeholder="Satuan"></div>
                            <div class="col-6"><input type="text" name="kemasan_keterangan[]" class="form-control form-control-sm" value="{{ $it->keterangan }}" placeholder="Keterangan"></div>
                        </div>
                    @empty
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
                            <div class="col-6"><input type="text" name="kemasan_satuan[]" class="form-control form-control-sm" value="pcs" placeholder="Satuan"></div>
                            <div class="col-6"><input type="text" name="kemasan_keterangan[]" class="form-control form-control-sm" placeholder="Keterangan"></div>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-muted">CATATAN</label>
                <textarea name="catatan" class="form-control" rows="2">{{ old('catatan', $productComposition->catatan) }}</textarea>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('komposisi-produk.index') }}" class="btn btn-outline-secondary">Kembali</a>
                <button type="submit" class="btn text-white" style="background-color:#6f42c1;"><i class="fas fa-save"></i> Simpan Perubahan</button>
            </div>
        </form>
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
        bahanRows.appendChild(clone); bindRemoveButtons(clone);
    });
    document.getElementById('addKemasanRow').addEventListener('click', function () {
        const clone = kemasanTemplate.cloneNode(true);
        clone.querySelectorAll('input').forEach(i => { i.value = i.name === 'kemasan_satuan[]' ? 'pcs' : ''; });
        clone.querySelectorAll('select').forEach(s => s.value = '');
        kemasanRows.appendChild(clone); bindRemoveButtons(clone);
    });
    bindRemoveButtons(document);
});
</script>
@endsection
