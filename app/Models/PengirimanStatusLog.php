<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengirimanStatusLog extends Model
{
    protected $fillable = ['pengiriman_id', 'status_dari', 'status_ke', 'catatan', 'user_id'];

    public function pengiriman()
    {
        return $this->belongsTo(Pengiriman::class, 'pengiriman_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
