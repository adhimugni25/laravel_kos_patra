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
}
