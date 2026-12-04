<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penghuni extends Model
{
    protected $table = 'penghuni';
    protected $primaryKey = 'id_penghuni';
    public $timestamps = false;

    protected $fillable = [
        'id_pemesanan',
        'id_user',
        'id_kamar',
        'tanggal_masuk',
        'tanggal_keluar',
        'status',
        'pakai_wifi'
    ];

    protected function casts(): array
    {
        return ['pakai_wifi' => 'boolean'];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function kamar()
    {
        return $this->belongsTo(Kamar::class, 'id_kamar', 'id_kamar');
    }

    public function pemesanan()
    {
        return $this->belongsTo(Pemesanan::class, 'id_pemesanan', 'id_pemesanan');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'id_penghuni', 'id_penghuni');
    }
}
