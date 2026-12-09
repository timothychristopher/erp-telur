<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_composition_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_composition_id')->constrained('product_compositions')->cascadeOnDelete();
            $table->enum('tipe', ['bahan_baku', 'kemasan']);
            $table->foreignId('bahan_baku_id')->nullable()->constrained('bahan_bakus')->nullOnDelete();
            $table->foreignId('kemasan_id')->nullable()->constrained('kemasans')->nullOnDelete();
            $table->decimal('qty_per_batch', 12, 2);
            $table->string('satuan', 50)->nullable();
            $table->string('keterangan')->nullable();
            $table->timestamps();

            $table->index(['product_composition_id', 'tipe']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_composition_items');
    }
};
