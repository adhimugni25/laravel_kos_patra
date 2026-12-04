<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    protected $table = 'kamar';
    protected $primaryKey = 'id_kamar';
    public $timestamps = false;

    protected $fillable = [
        'kode_kamar',
        'id_gedung',
        'lantai',
        'nomor_urut',
        'status',
        'harga_sewa',
        'foto_khusus',
        'catatan_kondisi'
    ];

    public function gedung()
    {
        return $this->belongsTo(Gedung::class, 'id_gedung', 'id_gedung');
    }

    public function penghuni()
    {
        return $this->hasMany(Penghuni::class, 'id_kamar', 'id_kamar');
    }
}
