<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengirimanDetail extends Model
{
    protected $fillable = ['pengiriman_id', 'produk_id', 'jumlah'];

    public function pengiriman()
    {
        return $this->belongsTo(Pengiriman::class, 'pengiriman_id');
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}
