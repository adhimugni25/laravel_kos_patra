<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    protected $table = 'pemesanan';
    protected $primaryKey = 'id_pemesanan';
    public $timestamps = false; // We manage created_at manually if needed based on original logic, or enable it if we rename created_at/updated_at. Let's keep it false for safe mapping.

    protected $fillable = [
        'id_user',
        'id_kamar',
        'tanggal_pesan',
        'tanggal_mulai',
        'lama_sewa',
        'status_pemesanan',
        'catatan_penyewa',
        'catatan_admin',
        'dikonfirmasi_oleh',
        'pakai_wifi',
        'created_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function kamar()
    {
        return $this->belongsTo(Kamar::class, 'id_kamar', 'id_kamar');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'id_pemesanan', 'id_pemesanan');
    }

    public function penghuni()
    {
        return $this->hasOne(Penghuni::class, 'id_pemesanan', 'id_pemesanan');
    }
}
