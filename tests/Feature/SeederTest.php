<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeders_create_clean_master_data(): void
    {
        $this->seed();

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('gedung', 4);
        $this->assertDatabaseCount('fasilitas', 6);
        $this->assertDatabaseCount('kamar', 100);
        $this->assertDatabaseCount('pemesanan', 0);
        $this->assertDatabaseCount('penghuni', 0);
        $this->assertDatabaseCount('pembayaran', 0);
        $this->assertDatabaseCount('survei', 0);

        $admin = User::where('username', 'admin')->firstOrFail();
        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check('admin123', $admin->password));
        $this->assertSame(0, \DB::table('kamar')->where('status', '!=', 'tersedia')->count());
    }

    public function test_seeders_can_run_twice_without_duplicates(): void
    {
        $this->seed();
        $this->seed();

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('gedung', 4);
        $this->assertDatabaseCount('fasilitas', 6);
        $this->assertDatabaseCount('kamar', 100);
    }
}
