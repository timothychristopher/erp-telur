@extends('layouts.app')

@section('konten')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1 text-dark">Detail Pengiriman</h2>
            <div class="text-muted">{{ $pengiriman->no_pengiriman }} • Status: <span class="badge bg-{{ $pengiriman->status_badge }}">{{ $pengiriman->status }}</span></div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('pengiriman.index') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
            <a href="{{ route('pengiriman.pdf', $pengiriman->id) }}" class="btn btn-danger" target="_blank"><i class="fas fa-file-pdf"></i> Surat Jalan</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-white fw-bold">Informasi Pengiriman</div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-2"><small class="text-muted d-block">No. Pengiriman</small><strong>{{ $pengiriman->no_pengiriman }}</strong></div>
                        <div class="col-md-3 mb-2"><small class="text-muted d-block">Tanggal</small>{{ \Carbon\Carbon::parse($pengiriman->tanggal)->format('d/m/Y') }}</div>
                        <div class="col-md-3 mb-2"><small class="text-muted d-block">Jadwal Kirim</small>{{ $pengiriman->jadwal_kirim ? \Carbon\Carbon::parse($pengiriman->jadwal_kirim)->format('d/m/Y H:i') : '-' }}</div>
                        <div class="col-md-6 mb-2"><small class="text-muted d-block">Customer</small>{{ $pengiriman->customer->nama ?? '-' }}</div>
                        <div class="col-md-6 mb-2"><small class="text-muted d-block">Penerima</small>{{ $pengiriman->penerima }}</div>
                        <div class="col-md-12 mb-2"><small class="text-muted d-block">Alamat Tujuan</small>{{ $pengiriman->alamat_tujuan }}</div>
                        <div class="col-md-4 mb-2"><small class="text-muted d-block">Gudang Asal</small>{{ $pengiriman->gudang->nama_gudang ?? '-' }}</div>
                        <div class="col-md-4 mb-2"><small class="text-muted d-block">Ekspedisi</small>{{ $pengiriman->ekspedisi->nama ?? '-' }}</div>
                        <div class="col-md-4 mb-2"><small class="text-muted d-block">No. Resi</small>{{ $pengiriman->no_resi ?? '-' }}</div>
                        <div class="col-md-4 mb-2"><small class="text-muted d-block">Kurir/Driver</small>{{ $pengiriman->kurir_nama ?? '-' }}</div>
                        <div class="col-md-4 mb-2"><small class="text-muted d-block">No. HP Kurir</small>{{ $pengiriman->kurir_hp ?? '-' }}</div>
                        <div class="col-md-4 mb-2"><small class="text-muted d-block">No. Kendaraan</small>{{ $pengiriman->no_kendaraan ?? '-' }}</div>
                        <div class="col-md-4 mb-2"><small class="text-muted d-block">Tanggal Dikirim</small>{{ $pengiriman->tanggal_dikirim ? \Carbon\Carbon::parse($pengiriman->tanggal_dikirim)->format('d/m/Y H:i') : '-' }}</div>
                        <div class="col-md-4 mb-2"><small class="text-muted d-block">Tanggal Diterima</small>{{ $pengiriman->tanggal_diterima ? \Carbon\Carbon::parse($pengiriman->tanggal_diterima)->format('d/m/Y H:i') : '-' }}</div>
                        <div class="col-md-4 mb-2"><small class="text-muted d-block">Total Qty</small><span class="badge bg-dark">{{ $pengiriman->total_qty }}</span></div>
                        <div class="col-12 mb-2"><small class="text-muted d-block">Catatan</small>{{ $pengiriman->catatan ?: '-' }}</div>
                        @if($pengiriman->alasan_batal)
                            <div class="col-12 mb-2"><small class="text-muted d-block">Alasan Batal</small><span class="text-danger">{{ $pengiriman->alasan_batal }}</span></div>
                        @endif
                        @if($pengiriman->alasan_retur)
                            <div class="col-12 mb-2"><small class="text-muted d-block">Alasan Retur</small><span class="text-warning">{{ $pengiriman->alasan_retur }}</span></div>
                        @endif
                        @if($pengiriman->bukti_serah_terima)
                            <div class="col-12 mb-2">
                                <small class="text-muted d-block">Bukti Serah Terima (POD)</small>
                                <a href="{{ asset('storage/' . $pengiriman->bukti_serah_terima) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-paperclip"></i> Lihat Bukti
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-white fw-bold">Item Produk</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Kode Produk</th>
                                    <th>Nama Produk</th>
                                    <th class="text-end">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pengiriman->details as $i => $d)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ $d->produk->kode_produk ?? '-' }}</td>
                                    <td>{{ $d->produk->nama_produk ?? '-' }}</td>
                                    <td class="text-end">{{ $d->jumlah }}</td>
                                </tr>
                                @empty
                                    @if($pengiriman->produk)
                                    <tr>
                                        <td>1</td>
                                        <td>{{ $pengiriman->produk->kode_produk ?? '-' }}</td>
                                        <td>{{ $pengiriman->produk->nama_produk ?? '-' }}</td>
                                        <td class="text-end">{{ $pengiriman->jumlah }}</td>
                                    </tr>
                                    @else
                                    <tr><td colspan="4" class="text-center text-muted">Tidak ada item.</td></tr>
                                    @endif
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-end">Total</th>
                                    <th class="text-end">{{ $pengiriman->total_qty }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-white fw-bold">Aksi Status</div>
                <div class="card-body">
                    @php
                        $from = $pengiriman->status;
                        $transitions = match($from) {
                            'Draft' => ['Disiapkan','Dikirim','Dibatalkan'],
                            'Disiapkan' => ['Dikirim','Dibatalkan'],
                            'Dikirim' => ['Selesai','Dibatalkan','Diretur'],
                            'Selesai' => ['Diretur'],
                            default => [],
                        };
                    @endphp

                    @if(count($transitions) === 0)
                        <div class="text-muted">Tidak ada aksi status lanjutan untuk status <strong>{{ $from }}</strong>.</div>
                    @else
                        <form action="{{ route('pengiriman.status', $pengiriman->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PATCH')
                            <div class="mb-2">
                                <label class="form-label fw-bold">Ubah Status Ke</label>
                                <select name="status" id="statusSelect" class="form-select" required>
                                    <option value="">-- Pilih Status --</option>
                                    @foreach($transitions as $t)
                                        <option value="{{ $t }}">{{ $t }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-2" id="fieldTanggalDiterima" style="display:none;">
                                <label class="form-label">Tanggal Diterima</label>
                                <input type="datetime-local" name="tanggal_diterima" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}">
                            </div>
                            <div class="mb-2" id="fieldAlasanBatal" style="display:none;">
                                <label class="form-label">Alasan Pembatalan <span class="text-danger">*</span></label>
                                <textarea name="alasan_batal" class="form-control" rows="2" placeholder="Wajib diisi jika dibatalkan"></textarea>
                            </div>
                            <div class="mb-2" id="fieldAlasanRetur" style="display:none;">
                                <label class="form-label">Alasan Retur <span class="text-danger">*</span></label>
                                <textarea name="alasan_retur" class="form-control" rows="2" placeholder="Wajib diisi jika retur"></textarea>
                            </div>
                            <div class="mb-2" id="fieldBukti" style="display:none;">
                                <label class="form-label">Bukti Serah Terima (POD)</label>
                                <input type="file" name="bukti_serah_terima" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                                <small class="text-muted">JPG/PNG/PDF, maks 2MB.</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Catatan</label>
                                <textarea name="catatan" class="form-control" rows="2" placeholder="Catatan status (opsional)"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100" onclick="return confirm('Yakin ubah status pengiriman ini?')">
                                <i class="fas fa-sync-alt me-1"></i> Update Status
                            </button>
                        </form>
                        <div class="small text-muted mt-2">
                            <div><strong>Aturan:</strong></div>
                            <ul class="mb-0 ps-3">
                                <li>Draft/Disiapkan ? Dikirim: stok dipotong.</li>
                                <li>Dikirim/Selesai ? Dibatalkan/Retur: stok dikembalikan.</li>
                            </ul>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-white fw-bold">Timeline Status</div>
                <div class="card-body">
                    @forelse($pengiriman->statusLogs as $log)
                        <div class="mb-3 pb-2 border-bottom">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <span class="badge bg-secondary">{{ $log->status_dari ?? 'BARU' }}</span>
                                    <i class="fas fa-arrow-right mx-1 text-muted"></i>
                                    <span class="badge bg-primary">{{ $log->status_ke }}</span>
                                </div>
                                <small class="text-muted">{{ $log->created_at?->format('d/m/Y H:i') }}</small>
                            </div>
                            <div class="small text-muted mt-1">Oleh: {{ $log->user->nama ?? 'System' }}</div>
                            @if($log->catatan)<div class="small mt-1">{{ $log->catatan }}</div>@endif
                        </div>
                    @empty
                        <div class="text-muted">Belum ada log status.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const select = document.getElementById('statusSelect');
    if (!select) return;
    function toggle() {
        const v = select.value;
        document.getElementById('fieldTanggalDiterima').style.display = (v === 'Selesai') ? '' : 'none';
        document.getElementById('fieldAlasanBatal').style.display = (v === 'Dibatalkan') ? '' : 'none';
        document.getElementById('fieldAlasanRetur').style.display = (v === 'Diretur') ? '' : 'none';
        document.getElementById('fieldBukti').style.display = (v === 'Selesai' || v === 'Dikirim') ? '' : 'none';
    }
    select.addEventListener('change', toggle);
    toggle();
});
</script>
@endsection
