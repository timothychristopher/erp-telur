<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pengiriman_details') || !Schema::hasTable('pengirimans')) return;

        $rows = DB::table('pengirimans')->whereNotNull('produk_id')->whereNotNull('jumlah')->get();
        foreach ($rows as $row) {
            $exists = DB::table('pengiriman_details')->where('pengiriman_id', $row->id)->exists();
            if (!$exists) {
                DB::table('pengiriman_details')->insert([
                    'pengiriman_id' => $row->id,
                    'produk_id' => $row->produk_id,
                    'jumlah' => $row->jumlah,
                    'created_at' => $row->created_at ?? now(),
                    'updated_at' => $row->updated_at ?? now(),
                ]);
            }
            // Normalize old status to new workflow
            $status = $row->status;
            $newStatus = $status;
            if (!$status || $status === 'Dikirim') $newStatus = ($row->tanggal_diterima ?? null) ? 'Selesai' : 'Dikirim';
            if ($status === 'Selesai') $newStatus = 'Selesai';
            if ($status === 'Draft') $newStatus = 'Draft';
            if ($newStatus !== $status) {
                DB::table('pengirimans')->where('id', $row->id)->update(['status' => $newStatus]);
            }
        }
    }

    public function down(): void
    {
        // no-op (data backfill)
    }
};
