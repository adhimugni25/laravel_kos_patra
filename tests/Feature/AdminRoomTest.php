<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminRoomTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->actingAs(User::where('username', 'admin')->firstOrFail());
    }

    public function test_admin_can_create_room_in_existing_building(): void
    {
        $this->post('/admin/kamar', [
            'building_mode' => 'existing',
            'kode_gedung' => 'a',
            'kode_kamar' => 'TES-1',
            'lantai' => 1,
            'nomor_urut' => 1,
            'harga_sewa' => 450000,
            'status' => 'ditempati',
        ])->assertRedirect('/admin/kamar');

        $this->assertDatabaseHas('kamar', [
            'kode_kamar' => 'TES-1',
            'kode_gedung' => 'A',
            'nama_gedung' => 'Gedung A',
            'jenis_kelamin_gedung' => 'L',
        ]);
    }

    public function test_admin_can_create_room_in_new_building(): void
    {
        $this->post('/admin/kamar', [
            'building_mode' => 'new',
            'kode_gedung' => 'e',
            'nama_gedung' => 'Gedung E',
            'jenis_kelamin_gedung' => 'P',
            'kode_kamar' => 'E1-1',
            'lantai' => 1,
            'nomor_urut' => 1,
            'harga_sewa' => 500000,
            'status' => 'tersedia',
        ])->assertRedirect('/admin/kamar');

        $this->assertDatabaseHas('kamar', [
            'kode_kamar' => 'E1-1',
            'kode_gedung' => 'E',
            'nama_gedung' => 'Gedung E',
            'jenis_kelamin_gedung' => 'P',
        ]);
    }

    public function test_duplicate_new_building_code_is_rejected(): void
    {
        $this->post('/admin/kamar', [
            'building_mode' => 'new',
            'kode_gedung' => 'A',
            'nama_gedung' => 'Gedung Palsu',
            'jenis_kelamin_gedung' => 'P',
            'kode_kamar' => 'TES-3',
            'lantai' => 1,
            'nomor_urut' => 1,
            'harga_sewa' => 450000,
            'status' => 'tersedia',
        ])->assertSessionHasErrors('kode_gedung');

        $this->assertDatabaseMissing('kamar', ['kode_kamar' => 'TES-3']);
    }

    public function test_occupied_room_cannot_move_building(): void
    {
        $kamar = DB::table('kamar')->where('kode_gedung', 'A')->first();
        DB::table('kamar')->where('id_kamar', $kamar->id_kamar)->update(['status' => 'ditempati']);

        $this->put("/admin/kamar/{$kamar->id_kamar}", [
            'kode_gedung' => 'B',
            'kode_kamar' => $kamar->kode_kamar,
            'lantai' => $kamar->lantai,
            'nomor_urut' => $kamar->nomor_urut,
            'harga_sewa' => $kamar->harga_sewa,
            'status' => 'ditempati',
        ])->assertSessionHas('error');

        $this->assertDatabaseHas('kamar', ['id_kamar' => $kamar->id_kamar, 'kode_gedung' => 'A']);
    }

    public function test_invalid_status_is_rejected(): void
    {
        $this->post('/admin/kamar', [
            'building_mode' => 'existing',
            'kode_gedung' => 'A',
            'kode_kamar' => 'TES-2',
            'lantai' => 1,
            'nomor_urut' => 2,
            'harga_sewa' => 450000,
            'status' => 'terisi',
        ])->assertSessionHasErrors('status');

        $this->assertDatabaseMissing('kamar', ['kode_kamar' => 'TES-2']);
    }

    public function test_occupied_room_cannot_be_deleted(): void
    {
        $kamar = DB::table('kamar')->first();
        DB::table('kamar')->where('id_kamar', $kamar->id_kamar)->update(['status' => 'ditempati']);

        $this->delete("/admin/kamar/{$kamar->id_kamar}/hapus")->assertSessionHas('error');

        $this->assertDatabaseHas('kamar', ['id_kamar' => $kamar->id_kamar]);
    }
}
