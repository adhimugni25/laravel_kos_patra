<?php
namespace Tests\Feature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
class BookingFlowTest extends TestCase
{
    use RefreshDatabase;
    protected function setUp(): void { parent::setUp(); $this->seed(); Storage::fake('public'); }
    private function bookRoom(bool $wifi = true): array
    {
        $user = User::factory()->create(); $kamar = \DB::table('kamar')->where('status','tersedia')->first();
        $this->actingAs($user)->post('/pesan-kamar', [
            'id_kamar'=>$kamar->id_kamar,'nama_lengkap'=>'Penyewa Test','nik'=>'3278010101010001','no_hp'=>'081234567890','jenis_kelamin'=>'L','status_pengguna'=>'mahasiswa','universitas'=>'Universitas Test','alamat_asal'=>'Kuningan','tanggal_mulai'=>now()->addDay()->toDateString(),'lama_sewa'=>1,'tambah_wifi'=>$wifi?'1':'0','metode_bayar'=>'transfer','detail_bayar'=>'BCA 123','foto_ktp'=>UploadedFile::fake()->image('ktp.jpg'),'bukti_bayar'=>UploadedFile::fake()->create('bukti.pdf',100,'application/pdf'),
        ])->assertRedirect('/status-sewa');
        return [$user,$kamar,\DB::table('pemesanan')->latest('id_pemesanan')->first()];
    }
    public function test_booking_with_wifi_is_accepted_once(): void
    {
        [, $kamar, $pemesanan] = $this->bookRoom(true); $this->assertSame(1,(int)$pemesanan->pakai_wifi);
        $this->assertDatabaseHas('kamar',['id_kamar'=>$kamar->id_kamar,'status'=>'dipesan']); $admin=User::where('username','admin')->firstOrFail();
        $this->actingAs($admin)->post("/admin/pemesanan/{$pemesanan->id_pemesanan}/terima")->assertRedirect('/admin/pemesanan');
        $this->assertDatabaseHas('kamar',['id_kamar'=>$kamar->id_kamar,'status'=>'ditempati']); $this->assertDatabaseCount('penghuni',1); $this->assertDatabaseCount('pembayaran',1); $this->assertDatabaseHas('pembayaran',['tagihan_wifi'=>30000,'status'=>'lunas']);
        $this->assertNotNull(\DB::table('pembayaran')->first()->qr_token); $this->assertNotNull(\DB::table('pembayaran')->first()->no_kuitansi);
        $this->actingAs($admin)->post("/admin/pemesanan/{$pemesanan->id_pemesanan}/terima")->assertSessionHas('error'); $this->assertDatabaseCount('penghuni',1); $this->assertDatabaseCount('pembayaran',1);
    }
    public function test_booking_without_wifi_has_zero_wifi_bill(): void
    { [, , $pemesanan]=$this->bookRoom(false); $this->actingAs(User::where('username','admin')->firstOrFail())->post("/admin/pemesanan/{$pemesanan->id_pemesanan}/terima"); $this->assertDatabaseHas('penghuni',['pakai_wifi'=>0]); $this->assertDatabaseHas('pembayaran',['tagihan_wifi'=>0]); }
    public function test_invalid_ktp_upload_is_rejected(): void
    { $user=User::factory()->create(); $kamar=\DB::table('kamar')->first(); $this->actingAs($user)->post('/pesan-kamar',['id_kamar'=>$kamar->id_kamar,'nama_lengkap'=>'Penyewa Test','nik'=>'3278010101010001','no_hp'=>'081234567890','jenis_kelamin'=>'L','tanggal_mulai'=>now()->addDay()->toDateString(),'lama_sewa'=>1,'foto_ktp'=>UploadedFile::fake()->create('ktp.txt',10,'text/plain')])->assertSessionHasErrors('foto_ktp'); $this->assertCount(0,Storage::disk('public')->files('ktp')); }
    public function test_invalid_payment_proof_upload_is_rejected(): void
    { $user=User::factory()->create(); $kamar=\DB::table('kamar')->first(); $this->actingAs($user)->post('/pesan-kamar',['id_kamar'=>$kamar->id_kamar,'nama_lengkap'=>'Penyewa Test','nik'=>'3278010101010001','no_hp'=>'081234567890','jenis_kelamin'=>'L','tanggal_mulai'=>now()->addDay()->toDateString(),'lama_sewa'=>1,'bukti_bayar'=>UploadedFile::fake()->create('bukti.txt',10,'text/plain')])->assertSessionHasErrors('bukti_bayar'); $this->assertCount(0,Storage::disk('public')->files('bukti_bayar')); }
}
