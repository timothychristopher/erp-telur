<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductCompositionItem extends Model
{
    protected $fillable = [
        'product_composition_id',
        'tipe',
        'bahan_baku_id',
        'kemasan_id',
        'qty_per_batch',
        'satuan',
        'keterangan',
    ];

    protected $casts = [
        'qty_per_batch' => 'decimal:2',
    ];

    public function composition()
    {
        return $this->belongsTo(ProductComposition::class, 'product_composition_id');
    }

    public function bahanBaku()
    {
        return $this->belongsTo(BahanBaku::class);
    }

    public function kemasan()
    {
        return $this->belongsTo(Kemasan::class);
    }
}
