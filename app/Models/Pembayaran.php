<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';
    public $timestamps = false;

    protected $fillable = [
        'id_penghuni',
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
        'tanggal_bayar',
        'no_kuitansi',
        'qr_token',
        'tanggal_terbit',
        'diterbitkan_oleh',
        'created_at'
    ];

    public function pemesanan()
    {
        return $this->belongsTo(Pemesanan::class, 'id_pemesanan', 'id_pemesanan');
    }

    public function penghuni()
    {
        return $this->belongsTo(Penghuni::class, 'id_penghuni', 'id_penghuni');
    }

    public function penerbit()
    {
        return $this->belongsTo(User::class, 'diterbitkan_oleh', 'id_user');
    }
}
