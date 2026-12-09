<!DOCTYPE html>
<html>
<head>
    <title>Surat Jalan - {{ $pengiriman->no_pengiriman }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; }
        .header { text-align: center; margin-bottom: 16px; border-bottom: 2px solid #000; padding-bottom: 8px; }
        .header h2 { margin: 0 0 4px 0; font-size: 18px; }
        .muted { color: #555; }
        .info-table { width: 100%; margin-bottom: 14px; border-collapse: collapse; }
        .info-table td { padding: 3px 4px; vertical-align: top; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .data-table th, .data-table td { border: 1px solid #000; padding: 6px; }
        .data-table th { background: #f2f2f2; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .footer { margin-top: 28px; width: 100%; }
        .signature { text-align: center; width: 25%; float: left; }
        .badge { display: inline-block; padding: 2px 6px; border: 1px solid #333; font-size: 10px; }
        .notes { margin-top: 10px; border: 1px solid #999; padding: 8px; min-height: 28px; }
        .clearfix:after { content: ""; display: table; clear: both; }
    </style>
</head>
<body>
    <div class="header">
        <h2>CV. STANDARD FOOD GLOBALINDO</h2>
        <div><strong>SURAT JALAN / DELIVERY NOTE</strong></div>
        <div class="muted">Dokumen outbound logistik produk</div>
    </div>

    <table class="info-table">
        <tr>
            <td width="18%">No. Pengiriman</td>
            <td width="32%">: <strong>{{ $pengiriman->no_pengiriman }}</strong></td>
            <td width="18%">Tanggal</td>
            <td width="32%">: {{ \Carbon\Carbon::parse($pengiriman->tanggal)->format('d F Y') }}</td>
        </tr>
        <tr>
            <td>Status</td>
            <td>: <span class="badge">{{ $pengiriman->status }}</span></td>
            <td>Jadwal Kirim</td>
            <td>: {{ $pengiriman->jadwal_kirim ? \Carbon\Carbon::parse($pengiriman->jadwal_kirim)->format('d/m/Y H:i') : '-' }}</td>
        </tr>
        <tr>
            <td>Customer</td>
            <td>: {{ $pengiriman->customer->nama ?? '-' }}</td>
            <td>Gudang Asal</td>
            <td>: {{ $pengiriman->gudang->nama_gudang ?? '-' }}</td>
        </tr>
        <tr>
            <td>Penerima</td>
            <td>: {{ $pengiriman->penerima }}</td>
            <td>Ekspedisi</td>
            <td>: {{ $pengiriman->ekspedisi->nama ?? '-' }}</td>
        </tr>
        <tr>
            <td>Alamat Tujuan</td>
            <td>: {{ $pengiriman->alamat_tujuan }}</td>
            <td>Kurir / Kendaraan</td>
            <td>: {{ $pengiriman->kurir_nama ?? '-' }} {{ $pengiriman->no_kendaraan ? '(' . $pengiriman->no_kendaraan . ')' : '' }}</td>
        </tr>
        <tr>
            <td>No. HP Kurir</td>
            <td>: {{ $pengiriman->kurir_hp ?? '-' }}</td>
            <td>No. Resi / Ref</td>
            <td>: {{ $pengiriman->no_resi ?? '-' }}</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th width="6%" class="text-center">No</th>
                <th width="18%">Kode Produk</th>
                <th>Nama Produk</th>
                <th width="12%" class="text-right">Jumlah</th>
                <th width="10%">Satuan</th>
            </tr>
        </thead>
        <tbody>
            @php $rows = $pengiriman->details; $total = 0; @endphp
            @if($rows && $rows->count() > 0)
                @foreach($rows as $i => $row)
                    @php $total += (int)$row->jumlah; @endphp
                    <tr>
                        <td class="text-center">{{ $i + 1 }}</td>
                        <td>{{ $row->produk->kode_produk ?? '-' }}</td>
                        <td>{{ $row->produk->nama_produk ?? '-' }}</td>
                        <td class="text-right">{{ $row->jumlah }}</td>
                        <td>{{ $row->produk->satuan->nama_satuan ?? 'PCS' }}</td>
                    </tr>
                @endforeach
            @else
                @php $total = (int)($pengiriman->jumlah ?? 0); @endphp
                <tr>
                    <td class="text-center">1</td>
                    <td>{{ $pengiriman->produk->kode_produk ?? '-' }}</td>
                    <td>{{ $pengiriman->produk->nama_produk ?? '-' }}</td>
                    <td class="text-right">{{ $pengiriman->jumlah ?? 0 }}</td>
                    <td>{{ $pengiriman->produk->satuan->nama_satuan ?? 'PCS' }}</td>
                </tr>
            @endif
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" class="text-right">Total Qty</th>
                <th class="text-right">{{ $total }}</th>
                <th></th>
            </tr>
        </tfoot>
    </table>

    <div class="notes">
        <strong>Catatan:</strong><br>
        {{ $pengiriman->catatan ?: '-' }}
    </div>

    <div class="footer clearfix">
        <div class="signature">
            <p>Disiapkan Oleh,</p>
            <br><br><br>
            <p>( {{ Auth::user()->nama ?? 'Admin Gudang' }} )</p>
        </div>
        <div class="signature">
            <p>Dikirim Oleh (Driver),</p>
            <br><br><br>
            <p>( {{ $pengiriman->kurir_nama ?: '........................' }} )</p>
        </div>
        <div class="signature">
            <p>Security / Checker,</p>
            <br><br><br>
            <p>( ........................ )</p>
        </div>
        <div class="signature">
            <p>Diterima Oleh,</p>
            <br><br><br>
            <p>( {{ $pengiriman->penerima ?: '........................' }} )</p>
        </div>
    </div>

    <div style="margin-top: 10px; font-size: 10px;" class="muted">
        Dicetak: {{ $tanggal }} {{ now()->format('H:i') }} | Dokumen ini sah sebagai bukti serah terima pengiriman barang.
    </div>
</body>
</html>
