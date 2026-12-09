<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengirimans', function (Blueprint $table) {
            $table->foreignId('customer_id')->nullable()->after('tanggal')->constrained('customers')->nullOnDelete();
            $table->foreignId('ekspedisi_id')->nullable()->after('customer_id')->constrained('ekspedisis')->nullOnDelete();
            $table->string('kurir_nama')->nullable()->after('penerima');
            $table->string('kurir_hp', 30)->nullable()->after('kurir_nama');
            $table->string('no_kendaraan', 50)->nullable()->after('kurir_hp');
            $table->string('no_resi', 100)->nullable()->after('no_kendaraan');
            $table->dateTime('jadwal_kirim')->nullable()->after('alamat_tujuan');
            $table->dateTime('tanggal_dikirim')->nullable()->after('jadwal_kirim');
            $table->dateTime('tanggal_diterima')->nullable()->after('tanggal_dikirim');
            $table->text('catatan')->nullable()->after('tanggal_diterima');
            $table->string('bukti_serah_terima')->nullable()->after('catatan');
            $table->text('alasan_batal')->nullable()->after('bukti_serah_terima');
            $table->text('alasan_retur')->nullable()->after('alasan_batal');
        });

        // Make legacy columns nullable & default status Draft without requiring doctrine/dbal
        try {
            DB::statement("ALTER TABLE pengirimans MODIFY produk_id BIGINT UNSIGNED NULL");
            DB::statement("ALTER TABLE pengirimans MODIFY jumlah INT NULL");
            DB::statement("ALTER TABLE pengirimans MODIFY status VARCHAR(255) NOT NULL DEFAULT 'Draft'");
        } catch (\Throwable $e) {
            // SQLite / other drivers: skip (dev/test may use sqlite)
        }
    }

    public function down(): void
    {
        Schema::table('pengirimans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('customer_id');
            $table->dropConstrainedForeignId('ekspedisi_id');
            $table->dropColumn([
                'kurir_nama','kurir_hp','no_kendaraan','no_resi','jadwal_kirim',
                'tanggal_dikirim','tanggal_diterima','catatan','bukti_serah_terima','alasan_batal','alasan_retur'
            ]);
        });
    }
};
