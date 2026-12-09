<?php

namespace App\Http\Controllers;

use App\Models\Ekspedisi;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EkspedisiController extends Controller
{
    public function index()
    {
        $ekspedisis = Ekspedisi::latest()->get();
        return view('ekspedisi.index', compact('ekspedisis'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'telepon' => 'nullable|string|max:30',
        ]);
        $item = Ekspedisi::create($data);
        AuditLog::create([
            'user_id' => Auth::id(), 'aksi' => 'Tambah', 'tabel' => 'ekspedisis',
            'keterangan' => 'Menambah ekspedisi: ' . $item->nama, 'ip_address' => $request->ip(),
        ]);
        return back()->with('success', 'Ekspedisi berhasil ditambahkan.');
    }

    public function update(Request $request, Ekspedisi $ekspedisi)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'telepon' => 'nullable|string|max:30',
        ]);
        $ekspedisi->update($data);
        AuditLog::create([
            'user_id' => Auth::id(), 'aksi' => 'Ubah', 'tabel' => 'ekspedisis',
            'keterangan' => 'Mengubah ekspedisi: ' . $ekspedisi->nama, 'ip_address' => $request->ip(),
        ]);
        return back()->with('success', 'Ekspedisi berhasil diperbarui.');
    }

    public function destroy(Request $request, Ekspedisi $ekspedisi)
    {
        $nama = $ekspedisi->nama;
        $ekspedisi->delete();
        AuditLog::create([
            'user_id' => Auth::id(), 'aksi' => 'Hapus', 'tabel' => 'ekspedisis',
            'keterangan' => 'Menghapus ekspedisi: ' . $nama, 'ip_address' => $request->ip(),
        ]);
        return back()->with('success', 'Ekspedisi berhasil dihapus.');
    }
}
