<?php
namespace Tests\Feature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class TenantManagementTest extends TestCase
{
    use RefreshDatabase;
    protected function setUp(): void { parent::setUp(); $this->seed(); $this->actingAs(User::where('username','admin')->firstOrFail()); }
    public function test_admin_can_add_tenant_without_booking(): void
    { $user=User::factory()->create(); $kamar=\DB::table('kamar')->where('status','tersedia')->first(); $this->post('/admin/penghuni',['id_user'=>$user->id_user,'id_kamar'=>$kamar->id_kamar,'tanggal_masuk'=>now()->toDateString(),'tanggal_keluar'=>now()->addMonth()->toDateString(),'wifi'=>'1'])->assertRedirect('/admin/penghuni'); $this->assertDatabaseHas('penghuni',['id_user'=>$user->id_user,'id_pemesanan'=>null,'pakai_wifi'=>1]); $this->assertDatabaseHas('kamar',['id_kamar'=>$kamar->id_kamar,'status'=>'ditempati']); }
    public function test_edit_tenant_toggles_wifi(): void
    { $user=User::factory()->create(); $kamar=\DB::table('kamar')->first(); $id=\DB::table('penghuni')->insertGetId(['id_user'=>$user->id_user,'id_kamar'=>$kamar->id_kamar,'tanggal_masuk'=>now()->toDateString(),'status'=>'aktif','pakai_wifi'=>1]); $this->put("/admin/penghuni/{$id}",['id_kamar'=>$kamar->id_kamar,'tanggal_masuk'=>now()->toDateString(),'tanggal_keluar'=>now()->addMonth()->toDateString(),'status'=>'aktif'])->assertRedirect('/admin/penghuni'); $this->assertDatabaseHas('penghuni',['id_penghuni'=>$id,'pakai_wifi'=>0]); }
    public function test_deleting_tenant_keeps_payment_history(): void
    { $user=User::factory()->create(); $kamar=\DB::table('kamar')->first(); $pid=\DB::table('pemesanan')->insertGetId(['id_user'=>$user->id_user,'id_kamar'=>$kamar->id_kamar,'tanggal_pesan'=>now()->toDateString(),'tanggal_mulai'=>now()->toDateString(),'lama_sewa'=>1,'status_pemesanan'=>'dikonfirmasi']); $id=\DB::table('penghuni')->insertGetId(['id_pemesanan'=>$pid,'id_user'=>$user->id_user,'id_kamar'=>$kamar->id_kamar,'tanggal_masuk'=>now()->toDateString(),'status'=>'aktif']); $pay=\DB::table('pembayaran')->insertGetId(['id_penghuni'=>$id,'id_pemesanan'=>$pid,'periode_bulan'=>12,'periode_tahun'=>2026,'tagihan_sewa'=>450000,'tagihan_wifi'=>0,'total_tagihan'=>450000,'status'=>'lunas']); $this->delete("/admin/penghuni/{$id}/hapus")->assertRedirect('/admin/penghuni'); $this->assertDatabaseMissing('penghuni',['id_penghuni'=>$id]); $this->assertDatabaseHas('pembayaran',['id_pembayaran'=>$pay,'id_penghuni'=>null,'id_pemesanan'=>$pid]); }
}
