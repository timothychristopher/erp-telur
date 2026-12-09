<?php

namespace App\Http\Controllers;

use App\Models\Pengiriman;
use App\Models\PengirimanDetail;
use App\Models\PengirimanStatusLog;
use App\Models\Produk;
use App\Models\Gudang;
use App\Models\Customer;
use App\Models\Ekspedisi;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class PengirimanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengiriman::with(['produk', 'gudang', 'customer', 'ekspedisi', 'details.produk', 'statusLogs.user']);

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($w) use ($q) {
                $w->where('no_pengiriman', 'like', "%{$q}%")
                  ->orWhere('penerima', 'like', "%{$q}%")
                  ->orWhere('alamat_tujuan', 'like', "%{$q}%")
                  ->orWhere('no_resi', 'like', "%{$q}%")
                  ->orWhere('kurir_nama', 'like', "%{$q}%")
                  ->orWhereHas('customer', fn($c) => $c->where('nama', 'like', "%{$q}%"));
            });
        }
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('tanggal_dari')) $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        if ($request->filled('tanggal_sampai')) $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        if ($request->filled('customer_id')) $query->where('customer_id', $request->customer_id);
        if ($request->filled('ekspedisi_id')) $query->where('ekspedisi_id', $request->ekspedisi_id);

        $pengirimans = $query->latest('tanggal')->latest('id')->paginate(15)->withQueryString();
        $produks = Produk::orderBy('nama_produk')->get();
        $gudangs = Gudang::where('nama_gudang', 'LIKE', '%Freezer Produk Jadi%')->orderBy('nama_gudang')->get();
        $customers = Customer::orderBy('nama')->get();
        $ekspedisis = Ekspedisi::orderBy('nama')->get();

        $summary = [
            'total' => Pengiriman::count(),
            'draft' => Pengiriman::whereIn('status', ['Draft', 'Disiapkan'])->count(),
            'dikirim' => Pengiriman::where('status', 'Dikirim')->count(),
            'selesai' => Pengiriman::where('status', 'Selesai')->count(),
            'batal_retur' => Pengiriman::whereIn('status', ['Dibatalkan', 'Diretur'])->count(),
        ];

        return view('pengiriman.index', compact('pengirimans', 'produks', 'gudangs', 'customers', 'ekspedisis', 'summary'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'gudang_id' => 'required|exists:gudangs,id',
            'penerima' => 'required|string|max:255',
            'alamat_tujuan' => 'required|string',
            'customer_id' => 'nullable|exists:customers,id',
            'ekspedisi_id' => 'nullable|exists:ekspedisis,id',
            'kurir_nama' => 'nullable|string|max:255',
            'kurir_hp' => 'nullable|string|max:30',
            'no_kendaraan' => 'nullable|string|max:50',
            'no_resi' => 'nullable|string|max:100',
            'jadwal_kirim' => 'nullable|date',
            'catatan' => 'nullable|string',
            'status_awal' => 'required|in:Draft,Dikirim',
            'items' => 'required|array|min:1',
            'items.*.produk_id' => 'required|exists:produks,id',
            'items.*.jumlah' => 'required|integer|min:1',
        ], [
            'items.required' => 'Minimal 1 item produk harus diisi.',
            'penerima.required' => 'Nama penerima wajib diisi.',
            'alamat_tujuan.required' => 'Alamat tujuan wajib diisi.',
        ]);

        $items = collect($request->items)
            ->filter(fn($i) => !empty($i['produk_id']) && !empty($i['jumlah']))
            ->groupBy('produk_id')
            ->map(fn($rows, $produkId) => ['produk_id' => (int)$produkId, 'jumlah' => (int)$rows->sum('jumlah')])
            ->values();

        if ($items->isEmpty()) return back()->withInput()->with('error', 'Item pengiriman tidak valid.');

        $totalQty = (int) $items->sum('jumlah');

        DB::beginTransaction();
        try {
            $gudang = Gudang::where('id', $request->gudang_id)->lockForUpdate()->firstOrFail();

            $lockedProducts = [];
            foreach ($items as $item) {
                $produk = Produk::where('id', $item['produk_id'])->lockForUpdate()->firstOrFail();
                $availableFree = (int)$produk->stok - (int)($produk->stok_direservasi ?? 0);
                if ($request->status_awal === 'Draft') {
                    if ($availableFree < $item['jumlah']) {
                        throw new \RuntimeException("Stok tersedia untuk {$produk->nama_produk} tidak cukup. Tersedia (free): {$availableFree}, diminta: {$item['jumlah']}.");
                    }
                } else {
                    if ((int)$produk->stok < $item['jumlah']) {
                        throw new \RuntimeException("Stok {$produk->nama_produk} tidak cukup. Sisa stok: {$produk->stok}, diminta: {$item['jumlah']}.");
                    }
                }
                $lockedProducts[$produk->id] = $produk;
            }

            if ($request->status_awal === 'Dikirim') {
                if ((int)$gudang->terpakai < $totalQty) {
                    throw new \RuntimeException("Stok di gudang {$gudang->nama_gudang} tidak mencukupi. Terpakai/tersedia di gudang: {$gudang->terpakai}, diminta: {$totalQty}.");
                }
            }

            $noPengiriman = $this->generateNoPengiriman();

            $pengiriman = Pengiriman::create([
                'no_pengiriman' => $noPengiriman,
                'tanggal' => $request->tanggal,
                'customer_id' => $request->customer_id,
                'ekspedisi_id' => $request->ekspedisi_id,
                'gudang_id' => $gudang->id,
                'penerima' => $request->penerima,
                'kurir_nama' => $request->kurir_nama,
                'kurir_hp' => $request->kurir_hp,
                'no_kendaraan' => $request->no_kendaraan,
                'no_resi' => $request->no_resi,
                'alamat_tujuan' => $request->alamat_tujuan,
                'jadwal_kirim' => $request->jadwal_kirim,
                'catatan' => $request->catatan,
                'status' => $request->status_awal,
                'tanggal_dikirim' => $request->status_awal === 'Dikirim' ? now() : null,
                'produk_id' => $items->first()['produk_id'], // legacy compat
                'jumlah' => $totalQty, // legacy compat
            ]);

            foreach ($items as $item) {
                PengirimanDetail::create([
                    'pengiriman_id' => $pengiriman->id,
                    'produk_id' => $item['produk_id'],
                    'jumlah' => $item['jumlah'],
                ]);

                $produk = $lockedProducts[$item['produk_id']];
                if ($request->status_awal === 'Draft') {
                    $produk->stok_direservasi = (int)($produk->stok_direservasi ?? 0) + $item['jumlah'];
                    $produk->save();
                } else {
                    $produk->stok = (int)$produk->stok - $item['jumlah'];
                    $produk->save();
                }
            }

            if ($request->status_awal === 'Dikirim') {
                $gudang->terpakai = max(0, (int)$gudang->terpakai - $totalQty);
                $gudang->save();
            }

            PengirimanStatusLog::create([
                'pengiriman_id' => $pengiriman->id,
                'status_dari' => null,
                'status_ke' => $request->status_awal,
                'catatan' => $request->status_awal === 'Dikirim'
                    ? 'Pengiriman dibuat dan langsung dikirim.'
                    : 'Pengiriman dibuat sebagai draft (stok direservasi).',
                'user_id' => Auth::id(),
            ]);

            AuditLog::create([
                'user_id' => Auth::id(),
                'aksi' => 'Tambah',
                'tabel' => 'pengirimans',
                'keterangan' => "Membuat pengiriman {$noPengiriman} ({$request->status_awal}) tujuan {$request->penerima}, total {$totalQty} item.",
                'ip_address' => $request->ip(),
            ]);

            DB::commit();
            return back()->with('success', "Pengiriman {$noPengiriman} berhasil dibuat ({$request->status_awal}).");
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memproses pengiriman: ' . $e->getMessage());
        }
    }

    public function show(Pengiriman $pengiriman)
    {
        $pengiriman->load(['details.produk', 'gudang', 'customer', 'ekspedisi', 'statusLogs.user']);
        return view('pengiriman.show', compact('pengiriman'));
    }

    public function updateStatus(Request $request, Pengiriman $pengiriman)
    {
        $request->validate([
            'status' => 'required|in:Disiapkan,Dikirim,Selesai,Dibatalkan,Diretur',
            'catatan' => 'nullable|string',
            'alasan_batal' => 'nullable|string|required_if:status,Dibatalkan',
            'alasan_retur' => 'nullable|string|required_if:status,Diretur',
            'tanggal_diterima' => 'nullable|date',
            'bukti_serah_terima' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $to = $request->status;

        DB::beginTransaction();
        try {
            $pengiriman = Pengiriman::where('id', $pengiriman->id)->lockForUpdate()->with('details')->firstOrFail();
            $from = $pengiriman->status;
            $allowed = $this->allowedTransitions($from);
            if (!in_array($to, $allowed, true)) {
                throw new \RuntimeException("Transisi status dari {$from} ke {$to} tidak diizinkan.");
            }

            $details = $pengiriman->details;
            if ($details->isEmpty() && $pengiriman->produk_id && $pengiriman->jumlah) {
                // Legacy fallback
                $details = collect([(object)['produk_id' => $pengiriman->produk_id, 'jumlah' => $pengiriman->jumlah]]);
            }
            $totalQty = (int) $details->sum('jumlah');

            $products = [];
            foreach ($details as $d) {
                $products[$d->produk_id] = Produk::where('id', $d->produk_id)->lockForUpdate()->firstOrFail();
            }
            $gudang = Gudang::where('id', $pengiriman->gudang_id)->lockForUpdate()->firstOrFail();

            // Draft -> Disiapkan (no stock movement, reservation stays)
            if ($from === 'Draft' && $to === 'Disiapkan') {
                // no-op
            }

            // Draft/Disiapkan -> Dikirim (release reservation if any, deduct actual stock)
            if (in_array($from, ['Draft', 'Disiapkan'], true) && $to === 'Dikirim') {
                foreach ($details as $d) {
                    $p = $products[$d->produk_id];
                    $reserved = (int)($p->stok_direservasi ?? 0);
                    if ($reserved >= $d->jumlah) {
                        $p->stok_direservasi = $reserved - $d->jumlah;
                    }
                    if ((int)$p->stok < $d->jumlah) {
                        throw new \RuntimeException("Stok {$p->nama_produk} tidak cukup saat kirim. Sisa: {$p->stok}, dibutuhkan: {$d->jumlah}.");
                    }
                    $p->stok = (int)$p->stok - $d->jumlah;
                    $p->save();
                }
                $gudang->terpakai = max(0, (int)$gudang->terpakai - $totalQty);
                $gudang->save();
                $pengiriman->tanggal_dikirim = $pengiriman->tanggal_dikirim ?? now();
            }

            // Draft/Disiapkan -> Dibatalkan (release reservation)
            if (in_array($from, ['Draft', 'Disiapkan'], true) && $to === 'Dibatalkan') {
                foreach ($details as $d) {
                    $p = $products[$d->produk_id];
                    $p->stok_direservasi = max(0, (int)($p->stok_direservasi ?? 0) - $d->jumlah);
                    $p->save();
                }
                $pengiriman->alasan_batal = $request->alasan_batal;
            }

            // Dikirim -> Selesai
            if ($from === 'Dikirim' && $to === 'Selesai') {
                $pengiriman->tanggal_diterima = $request->filled('tanggal_diterima') ? $request->tanggal_diterima : now();
            }

            // Dikirim -> Dibatalkan (return stock)
            if ($from === 'Dikirim' && $to === 'Dibatalkan') {
                foreach ($details as $d) {
                    $p = $products[$d->produk_id];
                    $p->stok = (int)$p->stok + $d->jumlah;
                    $p->save();
                }
                $gudang->terpakai = (int)$gudang->terpakai + $totalQty;
                $gudang->save();
                $pengiriman->alasan_batal = $request->alasan_batal;
            }

            // Dikirim/Selesai -> Diretur (return stock)
            if (in_array($from, ['Dikirim', 'Selesai'], true) && $to === 'Diretur') {
                foreach ($details as $d) {
                    $p = $products[$d->produk_id];
                    $p->stok = (int)$p->stok + $d->jumlah;
                    $p->save();
                }
                $gudang->terpakai = (int)$gudang->terpakai + $totalQty;
                $gudang->save();
                $pengiriman->alasan_retur = $request->alasan_retur;
            }

            if ($request->hasFile('bukti_serah_terima')) {
                $path = $request->file('bukti_serah_terima')->store('bukti-serah-terima', 'public');
                $pengiriman->bukti_serah_terima = $path;
            }

            $pengiriman->status = $to;
            if ($request->filled('catatan')) {
                $pengiriman->catatan = trim(($pengiriman->catatan ? $pengiriman->catatan . "\n" : '') . $request->catatan);
            }
            $pengiriman->save();

            PengirimanStatusLog::create([
                'pengiriman_id' => $pengiriman->id,
                'status_dari' => $from,
                'status_ke' => $to,
                'catatan' => $request->catatan ?: ($request->alasan_batal ?: $request->alasan_retur),
                'user_id' => Auth::id(),
            ]);

            AuditLog::create([
                'user_id' => Auth::id(),
                'aksi' => 'Ubah Status',
                'tabel' => 'pengirimans',
                'keterangan' => "Ubah status pengiriman {$pengiriman->no_pengiriman} dari {$from} ke {$to}.",
                'ip_address' => $request->ip(),
            ]);

            DB::commit();
            return back()->with('success', "Status pengiriman {$pengiriman->no_pengiriman} berhasil diubah ke {$to}.");
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal mengubah status: ' . $e->getMessage());
        }
    }

        public function printPdf(Pengiriman $pengiriman)
    {
        $pengiriman->load(['produk', 'gudang', 'customer', 'ekspedisi', 'details.produk']);

        AuditLog::create([
            'user_id'    => Auth::id(),
            'aksi'       => 'Unduh Surat Jalan',
            'tabel'      => 'pengirimans',
            'keterangan' => 'User ' . (Auth::user()->nama ?? Auth::id()) . ' mengunduh Surat Jalan No: ' . $pengiriman->no_pengiriman,
            'ip_address' => request()->ip(),
        ]);

        $pdf = Pdf::loadView('pengiriman.pdf', [
            'title' => 'SURAT JALAN - ' . $pengiriman->no_pengiriman,
            'pengiriman' => $pengiriman,
            'tanggal' => now()->format('d/m/Y')
        ]);
        return $pdf->stream('Surat_Jalan_' . $pengiriman->no_pengiriman . '.pdf');
    }
    private function generateNoPengiriman(): string
    {
        $prefix = 'OUT-' . now()->format('Ymd') . '-';
        $last = Pengiriman::where('no_pengiriman', 'like', $prefix . '%')
            ->orderByDesc('no_pengiriman')
            ->value('no_pengiriman');
        $next = 1;
        if ($last) {
            $n = (int) substr($last, -3);
            $next = $n + 1;
        }
        return $prefix . str_pad((string)$next, 3, '0', STR_PAD_LEFT);
    }

    private function allowedTransitions(string $from): array
    {
        return match ($from) {
            'Draft' => ['Disiapkan', 'Dikirim', 'Dibatalkan'],
            'Disiapkan' => ['Dikirim', 'Dibatalkan'],
            'Dikirim' => ['Selesai', 'Dibatalkan', 'Diretur'],
            'Selesai' => ['Diretur'],
            default => [],
        };
    }
}
