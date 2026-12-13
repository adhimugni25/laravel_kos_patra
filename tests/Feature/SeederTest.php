<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeders_create_clean_master_data(): void
    {
        $this->seed();

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('fasilitas', 6);
        $this->assertDatabaseCount('kamar', 100);
        $this->assertDatabaseCount('pemesanan', 0);
        $this->assertDatabaseCount('penghuni', 0);
        $this->assertDatabaseCount('pembayaran', 0);
        $this->assertDatabaseCount('jadwal_survei', 0);
        $this->assertFalse(Schema::hasTable('gedung'));

        $admin = User::where('username', 'admin')->firstOrFail();
        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check('admin123', $admin->password));
        $this->assertSame(0, DB::table('kamar')->where('status', '!=', 'tersedia')->count());
    }

    public function test_seeders_store_building_data_on_rooms(): void
    {
        $this->seed();

        $this->assertSame(4, DB::table('kamar')->distinct()->count('kode_gedung'));
        $this->assertDatabaseHas('kamar', ['kode_gedung' => 'A', 'nama_gedung' => 'Gedung A', 'jenis_kelamin_gedung' => 'L']);
        $this->assertDatabaseHas('kamar', ['kode_gedung' => 'B', 'nama_gedung' => 'Gedung B', 'jenis_kelamin_gedung' => 'L']);
        $this->assertDatabaseHas('kamar', ['kode_gedung' => 'C', 'nama_gedung' => 'Gedung C', 'jenis_kelamin_gedung' => 'P']);
        $this->assertDatabaseHas('kamar', ['kode_gedung' => 'D', 'nama_gedung' => 'Gedung D', 'jenis_kelamin_gedung' => 'Umum']);
    }

    public function test_seeders_can_run_twice_without_duplicates(): void
    {
        $this->seed();
        $this->seed();

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('fasilitas', 6);
        $this->assertDatabaseCount('kamar', 100);
    }
}
