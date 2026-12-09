<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengiriman extends Model
{
    protected $table = 'pengirimans';

    protected $fillable = [
        'no_pengiriman', 'tanggal', 'customer_id', 'ekspedisi_id',
        'produk_id', 'jumlah', 'gudang_id',
        'penerima', 'kurir_nama', 'kurir_hp', 'no_kendaraan', 'no_resi',
        'alamat_tujuan', 'jadwal_kirim', 'tanggal_dikirim', 'tanggal_diterima',
        'status', 'catatan', 'bukti_serah_terima', 'alasan_batal', 'alasan_retur'
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jadwal_kirim' => 'datetime',
        'tanggal_dikirim' => 'datetime',
        'tanggal_diterima' => 'datetime',
    ];

    public function produk() { return $this->belongsTo(Produk::class); }
    public function gudang() { return $this->belongsTo(Gudang::class); }
    public function customer() { return $this->belongsTo(Customer::class); }
    public function ekspedisi() { return $this->belongsTo(Ekspedisi::class); }
    public function details() { return $this->hasMany(PengirimanDetail::class, 'pengiriman_id'); }
    public function statusLogs() { return $this->hasMany(PengirimanStatusLog::class, 'pengiriman_id')->latest(); }

    public function getTotalQtyAttribute()
    {
        $detailsSum = $this->relationLoaded('details') ? $this->details->sum('jumlah') : null;
        if ($detailsSum !== null && $this->details->count() > 0) return $detailsSum;
        return (int) ($this->jumlah ?? 0);
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'Draft' => 'secondary',
            'Disiapkan' => 'info',
            'Dikirim' => 'primary',
            'Selesai' => 'success',
            'Dibatalkan' => 'danger',
            'Diretur' => 'warning',
            default => 'secondary',
        };
    }
}
