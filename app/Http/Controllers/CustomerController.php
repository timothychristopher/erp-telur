<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::latest()->get();
        return view('customers.index', compact('customers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'telepon' => 'nullable|string|max:30',
            'alamat' => 'nullable|string',
        ]);
        $customer = Customer::create($data);
        AuditLog::create([
            'user_id' => Auth::id(), 'aksi' => 'Tambah', 'tabel' => 'customers',
            'keterangan' => 'Menambah customer: ' . $customer->nama, 'ip_address' => $request->ip(),
        ]);
        return back()->with('success', 'Customer berhasil ditambahkan.');
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'telepon' => 'nullable|string|max:30',
            'alamat' => 'nullable|string',
        ]);
        $customer->update($data);
        AuditLog::create([
            'user_id' => Auth::id(), 'aksi' => 'Ubah', 'tabel' => 'customers',
            'keterangan' => 'Mengubah customer: ' . $customer->nama, 'ip_address' => $request->ip(),
        ]);
        return back()->with('success', 'Customer berhasil diperbarui.');
    }

    public function destroy(Request $request, Customer $customer)
    {
        $nama = $customer->nama;
        $customer->delete();
        AuditLog::create([
            'user_id' => Auth::id(), 'aksi' => 'Hapus', 'tabel' => 'customers',
            'keterangan' => 'Menghapus customer: ' . $nama, 'ip_address' => $request->ip(),
        ]);
        return back()->with('success', 'Customer berhasil dihapus.');
    }
}
