<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class KuitansiTest extends TestCase
{
    use RefreshDatabase;

    private function createPaidPayment(): array
    {
        $this->seed();
        $user = User::factory()->create();
        $kamar = DB::table('kamar')->first();

        $pid = DB::table('pemesanan')->insertGetId([
            'id_user' => $user->id_user,
            'id_kamar' => $kamar->id_kamar,
            'tanggal_pesan' => now()->toDateString(),
            'tanggal_mulai' => now()->toDateString(),
            'lama_sewa' => 1,
            'status_pemesanan' => 'aktif',
        ]);
        $hid = DB::table('penghuni')->insertGetId([
            'id_pemesanan' => $pid,
            'id_user' => $user->id_user,
            'id_kamar' => $kamar->id_kamar,
            'tanggal_masuk' => now()->toDateString(),
            'status' => 'aktif',
        ]);
        $pay = DB::table('pembayaran')->insertGetId([
            'id_penghuni' => $hid,
            'id_pemesanan' => $pid,
            'periode_bulan' => 12,
            'periode_tahun' => 2026,
            'tagihan_sewa' => 450000,
            'tagihan_wifi' => 30000,
            'total_tagihan' => 480000,
            'status' => 'lunas',
            'no_kuitansi' => 'KP-20261204-1',
            'qr_token' => 'token-test-123',
            'tanggal_bayar' => now()->toDateString(),
            'tanggal_terbit' => now()->toDateString(),
            'diterbitkan_oleh' => User::where('username', 'admin')->value('id_user'),
        ]);

        return [$user, $pay, $hid, $pid];
    }

    public function test_user_sees_receipt_links_and_can_open_pdf(): void
    {
        [$user] = $this->createPaidPayment();

        $this->actingAs($user)->get('/tagihan')
            ->assertOk()
            ->assertSee('Lihat Kuitansi')
            ->assertSee('PDF');

        $this->get('/kuitansi/verify/token-test-123')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_user_can_view_html_receipt_and_download_pdf(): void
    {
        [$user, $pay] = $this->createPaidPayment();

        $this->actingAs($user)->get("/tagihan/{$pay}/kuitansi")
            ->assertOk()
            ->assertSee('KOS PATRA')
            ->assertSee('KP-20261204-1');

        $this->actingAs($user)->get("/tagihan/{$pay}/kuitansi/pdf")
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_user_cannot_view_another_users_receipt(): void
    {
        [, $pay] = $this->createPaidPayment();
        $other = User::factory()->create();

        $this->actingAs($other)->get("/tagihan/{$pay}/kuitansi")->assertNotFound();
        $this->actingAs($other)->get("/tagihan/{$pay}/kuitansi/pdf")->assertNotFound();
    }

    public function test_invalid_token_returns_404(): void
    {
        $this->get('/kuitansi/verify/token-palsu')->assertNotFound();
    }

    public function test_receipt_still_works_after_tenant_deleted(): void
    {
        [, , $hid] = $this->createPaidPayment();
        DB::table('penghuni')->where('id_penghuni', $hid)->delete();

        $this->get('/kuitansi/verify/token-test-123')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }
}
