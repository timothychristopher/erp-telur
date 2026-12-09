<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $fillable = ['kode_produk', 'nama_produk', 'jenis_produk_id', 'stok', 'stok_direservasi', 'stok_minimal'];

    public function jenisProduk()
    {
        return $this->belongsTo(JenisProduk::class);
    }

    public function getStokTersediaAttribute()
    {
        return max(0, (int)$this->stok - (int)($this->stok_direservasi ?? 0));
    }
}
