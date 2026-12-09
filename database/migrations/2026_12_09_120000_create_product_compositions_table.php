<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_compositions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produk_id')->constrained('produks')->cascadeOnDelete();
            $table->string('kode_resep')->nullable();
            $table->decimal('basis_batch_kg', 12, 2)->default(100);
            $table->decimal('target_hasil_kg', 12, 2)->nullable();
            $table->decimal('toleransi_persen', 5, 2)->default(5.00);
            $table->text('catatan')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique('produk_id'); // 1 resep utama per produk (MVP)
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_compositions');
    }
};
