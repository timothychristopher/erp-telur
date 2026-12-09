<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductComposition extends Model
{
    protected $fillable = [
        'produk_id',
        'kode_resep',
        'basis_batch_kg',
        'target_hasil_kg',
        'toleransi_persen',
        'catatan',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'basis_batch_kg' => 'decimal:2',
        'target_hasil_kg' => 'decimal:2',
        'toleransi_persen' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    public function items()
    {
        return $this->hasMany(ProductCompositionItem::class);
    }

    public function bahanItems()
    {
        return $this->hasMany(ProductCompositionItem::class)->where('tipe', 'bahan_baku');
    }

    public function kemasanItems()
    {
        return $this->hasMany(ProductCompositionItem::class)->where('tipe', 'kemasan');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
