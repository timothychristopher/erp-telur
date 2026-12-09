<!DOCTYPE html>
<html>
<head>
    <title>Laporan Outbound</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; }
        h2,h3 { margin: 0; }
        .header { text-align: center; margin-bottom: 12px; border-bottom: 2px solid #000; padding-bottom: 6px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 4px; vertical-align: top; }
        th { background: #eee; }
        .meta { margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>CV. STANDARD FOOD GLOBALINDO</h2>
        <h3>Laporan Outbound / Pengiriman Barang</h3>
    </div>
    <div class="meta">
        <div>Periode: {{ request('tgl_mulai') ?: '-' }} s/d {{ request('tgl_sampai') ?: '-' }}</div>
        <div>Status: {{ request('status') ?: 'Semua' }} | Dicetak: {{ now()->format('d/m/Y H:i') }}</div>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>No Pengiriman</th>
                <th>Customer/Penerima</th>
                <th>Ekspedisi</th>
                <th>Gudang</th>
                <th>Item</th>
                <th>Total Qty</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pengirimans as $i => $p)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ \Carbon\Carbon::parse($p->tanggal)->format('d/m/Y') }}</td>
                <td>{{ $p->no_pengiriman }}</td>
                <td>{{ $p->customer->nama ?? $p->penerima }}<br><small>{{ $p->penerima }}</small></td>
                <td>{{ $p->ekspedisi->nama ?? '-' }}<br><small>{{ $p->no_resi ?? '' }}</small></td>
                <td>{{ $p->gudang->nama_gudang ?? '-' }}</td>
                <td>
                    @if($p->details->count())
                        @foreach($p->details as $d)
                            - {{ $d->produk->nama_produk ?? '-' }} ({{ $d->jumlah }})<br>
                        @endforeach
                    @else
                        - {{ $p->produk->nama_produk ?? '-' }} ({{ $p->jumlah ?? 0 }})
                    @endif
                </td>
                <td>{{ $p->total_qty }}</td>
                <td>{{ $p->status }}</td>
            </tr>
            @empty
            <tr><td colspan="9" style="text-align:center;">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
