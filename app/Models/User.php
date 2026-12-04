<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id_user';
    public $timestamps = false; // Assuming no standard created_at/updated_at unless specified

    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
        'auth_provider',
        'profil_lengkap',
        'nama_lengkap',
        'nik',
        'no_hp',
        'jenis_kelamin',
        'status_pengguna',
        'universitas',
        'alamat_asal',
        'foto_ktp',
        'foto_profil',
        'google_id'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}
