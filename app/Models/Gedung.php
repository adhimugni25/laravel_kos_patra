<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gedung extends Model
{
    protected $table = 'gedung';
    protected $primaryKey = 'id_gedung';
    public $timestamps = false;

    protected $fillable = [
        'nama_gedung',
        'kode_gedung',
        'jenis_kelamin'
    ];

    public function kamar()
    {
        return $this->hasMany(Kamar::class, 'id_gedung', 'id_gedung');
    }
}
