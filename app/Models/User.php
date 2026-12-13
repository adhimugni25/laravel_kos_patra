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
    public $timestamps = true;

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

    /**
     * Field identitas yang wajib lengkap sebelum user boleh memesan kamar.
     *
     * @return array<string, string>
     */
    public static function requiredProfileFields(): array
    {
        return [
            'nama_lengkap'    => 'Nama Lengkap',
            'nik'             => 'NIK',
            'no_hp'           => 'No. WhatsApp / HP',
            'jenis_kelamin'   => 'Jenis Kelamin',
            'status_pengguna' => 'Status Pengguna',
            'universitas'     => 'Nama Universitas / Perusahaan',
            'alamat_asal'     => 'Alamat Asal',
            'foto_ktp'        => 'Foto KTP',
        ];
    }

    public function missingProfileFields(): array
    {
        $missing = [];

        foreach (self::requiredProfileFields() as $column => $label) {
            if (blank($this->{$column})) {
                $missing[] = $label;
            }
        }

        return $missing;
    }

    public function isProfileComplete(): bool
    {
        return $this->missingProfileFields() === [];
    }
}
