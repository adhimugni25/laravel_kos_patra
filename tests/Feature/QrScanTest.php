<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class QrScanTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->admin = User::where('username', 'admin')->firstOrFail();
        $this->createPayment();
    }

    private function createPayment(): void
    {
        $user  = User::factory()->create();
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

        DB::table('pembayaran')->insert([
            'id_penghuni' => $hid,
            'id_pemesanan' => $pid,
            'periode_bulan' => 12,
            'periode_tahun' => 2026,
            'tagihan_sewa' => 450000,
            'tagihan_wifi' => 30000,
            'total_tagihan' => 480000,
            'status' => 'lunas',
            'no_kuitansi' => 'KP-20261204-99',
            'qr_token' => 'qr-valid-token',
            'tanggal_bayar' => now()->toDateString(),
            'tanggal_terbit' => now()->toDateString(),
            'diterbitkan_oleh' => $this->admin->id_user,
        ]);
    }

    public function test_admin_can_validate_valid_qr_token(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/scan-qr', ['token' => 'qr-valid-token'])
            ->assertOk()
            ->assertSee('KP-20261204-99')
            ->assertSee('Data Pembayaran Ditemukan');
    }

    public function test_admin_can_validate_qr_url(): void
    {
        $url = url('/kuitansi/verify/qr-valid-token');

        $this->actingAs($this->admin)
            ->post('/admin/scan-qr', ['token' => $url])
            ->assertOk()
            ->assertSee('KP-20261204-99');
    }

    public function test_unknown_token_shows_not_found_message(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/scan-qr', ['token' => 'token-palsu'])
            ->assertOk()
            ->assertSee('tidak ditemukan');
    }

    public function test_token_is_required(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/scan-qr', ['token' => ''])
            ->assertSessionHasErrors('token');
    }
}
