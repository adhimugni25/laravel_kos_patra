<?php
namespace Tests\Feature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class AdminRoomTest extends TestCase
{
    use RefreshDatabase;
    protected function setUp(): void { parent::setUp(); $this->seed(); $this->actingAs(User::where('username', 'admin')->firstOrFail()); }
    public function test_admin_can_create_room_with_ditempati_status(): void
    {
        $idGedung = \DB::table('gedung')->value('id_gedung');
        $this->post('/admin/kamar', ['kode_kamar'=>'TES-1','id_gedung'=>$idGedung,'lantai'=>1,'nomor_urut'=>1,'harga_sewa'=>450000,'status'=>'ditempati'])->assertRedirect('/admin/kamar');
        $this->assertDatabaseHas('kamar', ['kode_kamar'=>'TES-1','status'=>'ditempati']);
    }
    public function test_invalid_status_is_rejected(): void
    {
        $idGedung = \DB::table('gedung')->value('id_gedung');
        $this->post('/admin/kamar', ['kode_kamar'=>'TES-2','id_gedung'=>$idGedung,'lantai'=>1,'nomor_urut'=>2,'harga_sewa'=>450000,'status'=>'terisi'])->assertSessionHasErrors('status');
        $this->assertDatabaseMissing('kamar', ['kode_kamar'=>'TES-2']);
    }
    public function test_occupied_room_cannot_be_deleted(): void
    {
        $kamar = \DB::table('kamar')->first();
        \DB::table('kamar')->where('id_kamar',$kamar->id_kamar)->update(['status'=>'ditempati']);
        $this->delete("/admin/kamar/{$kamar->id_kamar}/hapus")->assertSessionHas('error');
        $this->assertDatabaseHas('kamar', ['id_kamar'=>$kamar->id_kamar]);
    }
}
