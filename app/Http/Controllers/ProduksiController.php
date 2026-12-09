<?php

namespace App\Http\Controllers;

use App\Models\Produksi;
use App\Models\ProduksiBahan;
use App\Models\BahanBaku;
use App\Models\Kemasan;
use App\Models\Produk;
use App\Models\Gudang;
use App\Models\AuditLog;
use App\Models\ProductComposition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ProduksiController extends Controller
{
    public function index()
    {
        $produksis = Produksi::with(['detailBahan.bahanBaku', 'kemasan', 'produk', 'gudang', 'gudangKemasan'])->latest()->get();
        $bahanBakus = BahanBaku::all();
        $kemasans = Kemasan::all();
        $produks = Produk::all();
        $gudangs = Gudang::all();

        return view('produksi.index', compact('produksis', 'bahanBakus', 'kemasans', 'produks', 'gudangs'));
    }

    public function store(Request $request)
{
    $request->validate([
        'tanggal' => 'required|date',
        'bahan_baku_id' => 'required|array',
        'bahan_baku_id.*' => 'required|exists:bahan_bakus,id',
        'jumlah_bahan' => 'required|array',
        'jumlah_bahan.*' => 'required|numeric|min:1',
        'gudang_bahan_id' => 'required|array',
        'kemasan_id' => 'required', 
        'jumlah_kemasan' => 'required|numeric|min:1', 
        'gudang_kemasan_id' => 'required',
        'produk_id' => 'required', 
        'hasil_produksi' => 'required|numeric|min:1', 
        'gudang_id' => 'required',
    ]);

    // 1. VALIDASI STOK BAHAN BAKU BERDASARKAN GUDANG MASING-MASING
    foreach ($request->bahan_baku_id as $key => $bb_id) {
        $jmlInput = $request->jumlah_bahan[$key];
        $gId = $request->gudang_bahan_id[$key];

        $bahanMasuk = \App\Models\PenerimaanBahan::where('bahan_baku_id', $bb_id)->where('gudang_id', $gId)->sum('jumlah');
        $bahanKeluar = \App\Models\ProduksiBahan::where('bahan_baku_id', $bb_id)
                                                ->where('gudang_bahan_id', $gId)
                                                ->sum('jumlah_pakai');
        
        $stokGudang = $bahanMasuk - $bahanKeluar;
        $bahanMaster = BahanBaku::find($bb_id);

        if ($jmlInput > $stokGudang) {
            return back()->with('error', "Gagal! Stok {$bahanMaster->nama_bahan} di gudang tidak cukup. Sisa stok riil: {$stokGudang}");
        }
    }

    // 2. KUNCI BARU: VALIDASI STOK KEMASAN (Mencegah Bypass Kemasan)
    $kemasanMaster = Kemasan::findOrFail($request->kemasan_id);
    if ($request->jumlah_kemasan > $kemasanMaster->stok) {
        return back()->with('error', "Gagal! Stok kemasan {$kemasanMaster->nama_kemasan} tidak mencukupi. Sisa stok saat ini: {$kemasanMaster->stok}");
    }

    // 3. VALIDASI KAPASITAS GUDANG TUJUAN PRODUK JADI
    $gudangTujuan = Gudang::findOrFail($request->gudang_id);
    if ($request->hasil_produksi > ($gudangTujuan->kapasitas - $gudangTujuan->terpakai)) {
        return back()->with('error', 'Kapasitas gudang tujuan penuh!');
    }

    // JIKA SEMUA VALIDASI LOLOS, BARU PROSES DATABASENYA
    // Warning-only: cek kesesuaian dengan resep/komposisi produk (tidak memblokir simpan)
    $compositionWarnings = [];
    try {
        $composition = ProductComposition::with(['items.bahanBaku', 'items.kemasan'])
            ->where('produk_id', $request->produk_id)
            ->where('is_active', true)
            ->first();

        if ($composition) {
            $basis = (float) ($composition->basis_batch_kg ?: 0);
            $target = (float) ($composition->target_hasil_kg ?: 0);
            $hasil = (float) $request->hasil_produksi;
            $totalBahanInput = collect($request->jumlah_bahan ?? [])->sum(fn($n) => (float) $n);

            if ($basis > 0 && $target > 0 && $totalBahanInput > 0) {
                $scaledTarget = ((float) $target / $basis) * $totalBahanInput;
                $tol = (float) ($composition->toleransi_persen ?? 0);
                $min = $scaledTarget * (1 - ($tol / 100));
                $max = $scaledTarget * (1 + ($tol / 100));
                if ($hasil < $min || $hasil > $max) {
                    $compositionWarnings[] = 'Hasil produksi (' . rtrim(rtrim(number_format($hasil,2,'.',''), '0'), '.') . ' kg) di luar target resep (' . rtrim(rtrim(number_format($min,2,'.',''), '0'), '.') . ' - ' . rtrim(rtrim(number_format($max,2,'.',''), '0'), '.') . ' kg, toleransi ' . rtrim(rtrim(number_format($tol,2,'.',''), '0'), '.') . '%).';
                }
            }

            $inputBahan = [];
            foreach ($request->bahan_baku_id as $i => $bahanId) {
                $inputBahan[(int)$bahanId] = ($inputBahan[(int)$bahanId] ?? 0) + (float) ($request->jumlah_bahan[$i] ?? 0);
            }

            foreach ($composition->items->where('tipe', 'bahan_baku') as $item) {
                if (!$item->bahan_baku_id) continue;
                $expected = (float) $item->qty_per_batch;
                if ($basis > 0 && $totalBahanInput > 0) {
                    $expected = ((float) $item->qty_per_batch / $basis) * $totalBahanInput;
                }
                $actual = (float) ($inputBahan[(int)$item->bahan_baku_id] ?? 0);
                if ($actual <= 0) {
                    $compositionWarnings[] = 'Bahan "' . ($item->bahanBaku->nama_bahan ?? ('ID ' . $item->bahan_baku_id)) . '" ada di resep tapi belum dipakai.';
                    continue;
                }
                $tol = (float) ($composition->toleransi_persen ?? 0);
                $min = $expected * (1 - ($tol / 100));
                $max = $expected * (1 + ($tol / 100));
                if ($actual < $min || $actual > $max) {
                    $compositionWarnings[] = 'Pemakaian bahan "' . ($item->bahanBaku->nama_bahan ?? ('ID ' . $item->bahan_baku_id)) . '" (' . rtrim(rtrim(number_format($actual,2,'.',''), '0'), '.') . ') di luar kisaran resep (' . rtrim(rtrim(number_format($min,2,'.',''), '0'), '.') . ' - ' . rtrim(rtrim(number_format($max,2,'.',''), '0'), '.') . ').';
                }
            }

            $resepBahanIds = $composition->items->where('tipe','bahan_baku')->pluck('bahan_baku_id')->filter()->map(fn($v)=>(int)$v)->all();
            $namaBahanInput = BahanBaku::whereIn('id', array_keys($inputBahan))->pluck('nama_bahan', 'id');
            foreach (array_keys($inputBahan) as $bahanIdInput) {
                if (!in_array((int)$bahanIdInput, $resepBahanIds, true)) {
                    $compositionWarnings[] = 'Bahan tambahan "' . ($namaBahanInput[$bahanIdInput] ?? ('ID ' . $bahanIdInput)) . '" tidak terdaftar di resep.';
                }
            }

            $kemasanItem = $composition->items->where('tipe', 'kemasan')->firstWhere('kemasan_id', (int) $request->kemasan_id);
            if (!$kemasanItem && $composition->items->where('tipe','kemasan')->count() > 0) {
                $compositionWarnings[] = 'Kemasan yang dipilih berbeda dari resep produk.';
            } elseif ($kemasanItem && $basis > 0 && $totalBahanInput > 0) {
                $expectedKemasan = ((float) $kemasanItem->qty_per_batch / $basis) * $totalBahanInput;
                $actualKemasan = (float) $request->jumlah_kemasan;
                $tol = (float) ($composition->toleransi_persen ?? 0);
                $minK = $expectedKemasan * (1 - ($tol / 100));
                $maxK = $expectedKemasan * (1 + ($tol / 100));
                if ($actualKemasan < $minK || $actualKemasan > $maxK) {
                    $compositionWarnings[] = 'Jumlah kemasan (' . rtrim(rtrim(number_format($actualKemasan,2,'.',''), '0'), '.') . ') di luar kisaran resep (' . rtrim(rtrim(number_format($minK,2,'.',''), '0'), '.') . ' - ' . rtrim(rtrim(number_format($maxK,2,'.',''), '0'), '.') . ').';
                }
            }
        }
    } catch (\Throwable $e) {
        $compositionWarnings[] = 'Pengecekan resep gagal dijalankan: ' . $e->getMessage();
    }
    DB::beginTransaction();
    try {
        $tanggalString = str_replace('-', '', $request->tanggal);
        $count = Produksi::whereDate('tanggal', $request->tanggal)->count() + 1;
        $noProduksi = 'PROD-' . $tanggalString . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);

        // Simpan induk produksi
        $produksi = Produksi::create([
            'no_produksi' => $noProduksi,
            'tanggal' => $request->tanggal,
            'kemasan_id' => $request->kemasan_id,
            'jumlah_kemasan' => $request->jumlah_kemasan,
            'gudang_kemasan_id' => $request->gudang_kemasan_id,
            'produk_id' => $request->produk_id,
            'hasil_produksi' => $request->hasil_produksi,
            'gudang_id' => $request->gudang_id,
            'status' => 'Selesai'
        ]);

        $logBahan = [];
        foreach ($request->bahan_baku_id as $key => $bb_id) {
            $jml = $request->jumlah_bahan[$key];
            $gId = $request->gudang_bahan_id[$key];
            
            ProduksiBahan::create([
                'produksi_id' => $produksi->id,
                'bahan_baku_id' => $bb_id,
                'gudang_bahan_id' => $gId, 
                'jumlah_pakai' => $jml
            ]);

            $bModel = BahanBaku::find($bb_id);
            $bModel->decrement('stok', $jml);
            
            $gBahan = Gudang::find($gId);
            $gBahan->terpakai = max(0, $gBahan->terpakai - $jml);
            $gBahan->save();
            
            $logBahan[] = "{$jml} {$bModel->nama_satuan} {$bModel->nama_bahan}"; 
        }

        // Potong stok kemasan global & update kapasitas gudang kemasan asal
        $kemasanMaster->decrement('stok', $request->jumlah_kemasan);
        
        $gKemasan = Gudang::findOrFail($request->gudang_kemasan_id);
        $gKemasan->terpakai = max(0, $gKemasan->terpakai - $request->jumlah_kemasan);
        $gKemasan->save();

        // Tambah stok produk jadi & update kapasitas gudang produk jadi tujuan
        $produk = Produk::findOrFail($request->produk_id);
        $produk->increment('stok', $request->hasil_produksi);
        $gudangTujuan->increment('terpakai', $request->hasil_produksi);

        // Catat ke Audit Log Keamanan
        AuditLog::create([
            'user_id'    => Auth::id(),
            'aksi'       => 'Tambah',
            'tabel'      => 'produksis',
            'keterangan' => "Mencatat Produksi: {$noProduksi} yang menggunakan bahan: " . implode(', ', $logBahan),
            'ip_address' => $request->ip(),
        ]);

        DB::commit();
        $successMsg = 'Produksi Berhasil dengan Banyak Bahan!';
        if (!empty($compositionWarnings)) {
            return back()
                ->with('success', $successMsg)
                ->with('warning', 'Produksi tersimpan, tetapi ada peringatan komposisi: ' . implode(' | ', $compositionWarnings));
        }
        return back()->with('success', $successMsg);

    } catch (\Exception $e) {
        DB::rollback();
        return back()->with('error', 'Error: ' . $e->getMessage());
    }
}
}
