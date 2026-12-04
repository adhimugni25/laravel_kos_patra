<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';
    public $timestamps = false;

    protected $fillable = [
        'id_pemesanan',
        'periode_bulan',
        'periode_tahun',
        'tagihan_sewa',
        'tagihan_wifi',
        'total_tagihan',
        'jumlah_bayar',
        'metode_bayar',
        'bukti_bayar',
        'status',
        'created_at'
    ];

    public function pemesanan()
    {
        return $this->belongsTo(Pemesanan::class, 'id_pemesanan', 'id_pemesanan');
    }
}
