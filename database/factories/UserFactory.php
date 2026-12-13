<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/** @extends Factory<User> */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'username' => fake()->unique()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => 'penyewa',
            'auth_provider' => 'local',
            'profil_lengkap' => 0,
        ];
    }

    public function admin(): static
    {
        return $this->state(fn () => ['role' => 'admin', 'profil_lengkap' => 1]);
    }

    /**
     * Akun penyewa dengan identitas lengkap agar lolos validasi pemesanan.
     */
    public function completeProfile(string $gender = 'L'): static
    {
        return $this->state(fn () => [
            'nama_lengkap'    => 'Penyewa Test',
            'nik'             => fake()->unique()->numerify('################'),
            'no_hp'           => '081234567890',
            'jenis_kelamin'   => $gender,
            'status_pengguna' => 'mahasiswa',
            'universitas'     => 'Universitas Test',
            'alamat_asal'     => 'Kuningan, Jawa Barat',
            'foto_ktp'        => 'ktp/foto-ktp.jpg',
            'profil_lengkap'  => 1,
        ]);
    }
}
