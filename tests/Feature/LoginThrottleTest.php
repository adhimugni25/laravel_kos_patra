<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class LoginThrottleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function attemptLogin(string $password)
    {
        return $this->post('/login', [
            'username' => 'admin',
            'password' => $password,
        ]);
    }

    public function test_account_locks_after_five_failed_attempts(): void
    {
        for ($i = 1; $i <= 4; $i++) {
            $this->attemptLogin('salah-' . $i);
            $this->assertGuest();
        }

        // Percobaan kelima memicu kunci sementara.
        $this->attemptLogin('salah-5')->assertSessionHas('error', function ($message) {
            return str_contains($message, 'Terlalu banyak percobaan login');
        });

        // Password benar pun ditolak selama masa kunci.
        $this->attemptLogin('admin123')->assertSessionHas('error', function ($message) {
            return str_contains($message, 'Terlalu banyak percobaan login');
        });

        $this->assertGuest();
    }

    public function test_successful_login_before_limit_is_allowed(): void
    {
        $this->attemptLogin('admin123')->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs(User::where('username', 'admin')->first());
    }

    public function test_failed_attempts_show_remaining_tries(): void
    {
        $this->attemptLogin('salah')->assertSessionHas('error', function ($message) {
            return str_contains($message, 'Sisa percobaan');
        });
    }

    public function test_lock_starts_at_ten_seconds_and_doubles_every_five_failures(): void
    {
        $key = 'login:admin|127.0.0.1';

        for ($i = 1; $i <= 5; $i++) {
            $this->attemptLogin('salah-' . $i);
        }

        $remaining = (int) Cache::get($key . ':lock') - time();
        $this->assertGreaterThanOrEqual(9, $remaining);
        $this->assertLessThanOrEqual(10, $remaining);

        $this->attemptLogin('admin123')->assertSessionHas('error', function ($message) {
            return str_contains($message, 'detik')
                && !str_contains($message, '1 menit');
        });

        // Lewati kunci pertama, lalu picu kunci kedua setelah 5 kegagalan berikutnya.
        Cache::forget($key . ':lock');
        for ($i = 6; $i <= 9; $i++) {
            $this->attemptLogin('salah-' . $i)->assertSessionHas('error', function ($message) {
                return str_contains($message, 'Sisa percobaan');
            });
        }

        $this->attemptLogin('salah-10')->assertSessionHas('error', function ($message) {
            return str_contains($message, 'Terlalu banyak percobaan login');
        });

        $remaining = (int) Cache::get($key . ':lock') - time();
        $this->assertGreaterThanOrEqual(19, $remaining);
        $this->assertLessThanOrEqual(20, $remaining);
    }
}
