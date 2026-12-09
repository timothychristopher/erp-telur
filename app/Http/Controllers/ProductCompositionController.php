<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\BahanBaku;
use App\Models\Kemasan;
use App\Models\ProductComposition;
use App\Models\ProductCompositionItem;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProductCompositionController extends Controller
{
    public function index()
    {
        $produks = Produk::orderBy('nama_produk')->get();
        $bahanBakus = BahanBaku::with('satuan')->orderBy('nama_bahan')->get();
        $kemasans = Kemasan::orderBy('nama_kemasan')->get();
        $compositions = ProductComposition::with([
            'produk',
            'items.bahanBaku.satuan',
            'items.kemasan',
            'creator',
        ])->latest()->get();

        return view('komposisi-produk.index', compact('produks', 'bahanBakus', 'kemasans', 'compositions'));
    }

    public function store(Request $request)
    {
        $validated = $this->validatePayload($request);
        $this->validateCompositionRules($validated);

        DB::beginTransaction();
        try {
            $composition = ProductComposition::create([
                'produk_id' => $validated['produk_id'],
                'kode_resep' => $validated['kode_resep'] ?? null,
                'basis_batch_kg' => $validated['basis_batch_kg'],
                'target_hasil_kg' => $validated['target_hasil_kg'] ?? null,
                'toleransi_persen' => $validated['toleransi_persen'] ?? 5,
                'catatan' => $validated['catatan'] ?? null,
                'is_active' => $request->boolean('is_active', true),
                'created_by' => Auth::id(),
            ]);

            $this->syncItems($composition, $validated);

            AuditLog::create([
                'user_id' => Auth::id(),
                'aksi' => 'Tambah',
                'tabel' => 'product_compositions',
                'keterangan' => 'Membuat komposisi produk ID #' . $composition->id . ' (Produk ID ' . $composition->produk_id . ')',
                'ip_address' => $request->ip(),
            ]);

            DB::commit();
            return back()->with('success', 'Komposisi produk berhasil disimpan.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menyimpan komposisi: ' . $e->getMessage());
        }
    }

    public function edit(ProductComposition $productComposition)
    {
        $productComposition->load(['items.bahanBaku.satuan', 'items.kemasan', 'produk']);
        $produks = Produk::orderBy('nama_produk')->get();
        $bahanBakus = BahanBaku::with('satuan')->orderBy('nama_bahan')->get();
        $kemasans = Kemasan::orderBy('nama_kemasan')->get();

        return view('komposisi-produk.edit', compact('productComposition', 'produks', 'bahanBakus', 'kemasans'));
    }

    public function update(Request $request, ProductComposition $productComposition)
    {
        $validated = $this->validatePayload($request, $productComposition->id);
        $this->validateCompositionRules($validated);

        DB::beginTransaction();
        try {
            $productComposition->update([
                'produk_id' => $validated['produk_id'],
                'kode_resep' => $validated['kode_resep'] ?? null,
                'basis_batch_kg' => $validated['basis_batch_kg'],
                'target_hasil_kg' => $validated['target_hasil_kg'] ?? null,
                'toleransi_persen' => $validated['toleransi_persen'] ?? 5,
                'catatan' => $validated['catatan'] ?? null,
                'is_active' => $request->boolean('is_active', true),
            ]);

            $productComposition->items()->delete();
            $this->syncItems($productComposition, $validated);

            AuditLog::create([
                'user_id' => Auth::id(),
                'aksi' => 'Ubah',
                'tabel' => 'product_compositions',
                'keterangan' => 'Mengubah komposisi produk ID #' . $productComposition->id . ' (Produk ID ' . $productComposition->produk_id . ')',
                'ip_address' => $request->ip(),
            ]);

            DB::commit();
            return redirect()->route('komposisi-produk.index')->with('success', 'Komposisi produk berhasil diperbarui.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memperbarui komposisi: ' . $e->getMessage());
        }
    }

    public function destroy(Request $request, ProductComposition $productComposition)
    {
        DB::beginTransaction();
        try {
            $id = $productComposition->id;
            $produkId = $productComposition->produk_id;
            $productComposition->delete();

            AuditLog::create([
                'user_id' => Auth::id(),
                'aksi' => 'Hapus',
                'tabel' => 'product_compositions',
                'keterangan' => 'Menghapus komposisi produk ID #' . $id . ' (Produk ID ' . $produkId . ')',
                'ip_address' => $request->ip(),
            ]);

            DB::commit();
            return back()->with('success', 'Komposisi produk berhasil dihapus.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus komposisi: ' . $e->getMessage());
        }
    }

    private function validatePayload(Request $request, ?int $ignoreId = null): array
    {
        $rules = [
            'produk_id' => 'required|exists:produks,id|unique:product_compositions,produk_id' . ($ignoreId ? ',' . $ignoreId : ''),
            'kode_resep' => 'nullable|string|max:100',
            'basis_batch_kg' => 'required|numeric|min:0.01',
            'target_hasil_kg' => 'nullable|numeric|min:0.01',
            'toleransi_persen' => 'nullable|numeric|min:0|max:100',
            'catatan' => 'nullable|string',
            'is_active' => 'nullable|boolean',

            'bahan_baku_id' => 'nullable|array',
            'bahan_baku_id.*' => 'nullable|exists:bahan_bakus,id',
            'bahan_qty' => 'nullable|array',
            'bahan_qty.*' => 'nullable|numeric|min:0.01',
            'bahan_satuan' => 'nullable|array',
            'bahan_satuan.*' => 'nullable|string|max:50',
            'bahan_keterangan' => 'nullable|array',
            'bahan_keterangan.*' => 'nullable|string|max:255',

            'kemasan_id' => 'nullable|array',
            'kemasan_id.*' => 'nullable|exists:kemasans,id',
            'kemasan_qty' => 'nullable|array',
            'kemasan_qty.*' => 'nullable|numeric|min:0.01',
            'kemasan_satuan' => 'nullable|array',
            'kemasan_satuan.*' => 'nullable|string|max:50',
            'kemasan_keterangan' => 'nullable|array',
            'kemasan_keterangan.*' => 'nullable|string|max:255',
        ];

        return $request->validate($rules);
    }

    private function validateCompositionRules(array $validated): void
    {
        $bahanIds = collect($validated['bahan_baku_id'] ?? [])->filter(fn ($v) => $v !== null && $v !== '')->values();
        $kemasanIds = collect($validated['kemasan_id'] ?? [])->filter(fn ($v) => $v !== null && $v !== '')->values();
        $bahanQtys = collect($validated['bahan_qty'] ?? []);
        $kemasanQtys = collect($validated['kemasan_qty'] ?? []);

        if ($bahanIds->count() === 0 && $kemasanIds->count() === 0) {
            throw ValidationException::withMessages([
                'bahan_baku_id' => 'Komposisi harus memiliki minimal 1 bahan baku atau 1 kemasan.',
            ]);
        }

        foreach ($bahanIds as $i => $id) {
            $qty = $bahanQtys[$i] ?? null;
            if ($qty === null || $qty === '' || (float) $qty <= 0) {
                throw ValidationException::withMessages(['bahan_qty.' . $i => 'Qty bahan baku wajib diisi dan > 0.']);
            }
        }

        foreach ($kemasanIds as $i => $id) {
            $qty = $kemasanQtys[$i] ?? null;
            if ($qty === null || $qty === '' || (float) $qty <= 0) {
                throw ValidationException::withMessages(['kemasan_qty.' . $i => 'Qty kemasan wajib diisi dan > 0.']);
            }
        }

        if ($bahanIds->duplicates()->isNotEmpty()) {
            throw ValidationException::withMessages(['bahan_baku_id' => 'Bahan baku tidak boleh duplikat dalam satu resep.']);
        }

        if ($kemasanIds->duplicates()->isNotEmpty()) {
            throw ValidationException::withMessages(['kemasan_id' => 'Kemasan tidak boleh duplikat dalam satu resep.']);
        }

        $basis = (float) ($validated['basis_batch_kg'] ?? 0);
        $target = isset($validated['target_hasil_kg']) && $validated['target_hasil_kg'] !== '' ? (float) $validated['target_hasil_kg'] : null;
        if ($target !== null && $target > ($basis * 1.5)) {
            throw ValidationException::withMessages([
                'target_hasil_kg' => 'Target hasil tidak make sense (terlalu besar dibanding basis batch).',
            ]);
        }
    }

    private function syncItems(ProductComposition $composition, array $validated): void
    {
        $bahanIds = $validated['bahan_baku_id'] ?? [];
        $bahanQtys = $validated['bahan_qty'] ?? [];
        $bahanSatuans = $validated['bahan_satuan'] ?? [];
        $bahanKets = $validated['bahan_keterangan'] ?? [];

        foreach ($bahanIds as $i => $bahanId) {
            if (empty($bahanId)) continue;
            $qty = $bahanQtys[$i] ?? null;
            if ($qty === null || $qty === '') continue;

            ProductCompositionItem::create([
                'product_composition_id' => $composition->id,
                'tipe' => 'bahan_baku',
                'bahan_baku_id' => $bahanId,
                'kemasan_id' => null,
                'qty_per_batch' => $qty,
                'satuan' => $bahanSatuans[$i] ?? null,
                'keterangan' => $bahanKets[$i] ?? null,
            ]);
        }

        $kemasanIds = $validated['kemasan_id'] ?? [];
        $kemasanQtys = $validated['kemasan_qty'] ?? [];
        $kemasanSatuans = $validated['kemasan_satuan'] ?? [];
        $kemasanKets = $validated['kemasan_keterangan'] ?? [];

        foreach ($kemasanIds as $i => $kemasanId) {
            if (empty($kemasanId)) continue;
            $qty = $kemasanQtys[$i] ?? null;
            if ($qty === null || $qty === '') continue;

            ProductCompositionItem::create([
                'product_composition_id' => $composition->id,
                'tipe' => 'kemasan',
                'bahan_baku_id' => null,
                'kemasan_id' => $kemasanId,
                'qty_per_batch' => $qty,
                'satuan' => $kemasanSatuans[$i] ?? 'pcs',
                'keterangan' => $kemasanKets[$i] ?? null,
            ]);
        }
    }
}
