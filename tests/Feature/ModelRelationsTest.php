<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Pemesanan;
use App\Models\Penghuni;
use App\Models\Pembayaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelRelationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_tenant_payment_relations(): void
    {
        $this->seed();
        $user = User::factory()->create();
        $admin = User::where('username', 'admin')->firstOrFail();
        $kamar = Kamar::firstOrFail();
        $pemesanan = Pemesanan::create([
            'id_user' => $user->id_user, 'id_kamar' => $kamar->id_kamar,
            'tanggal_pesan' => now()->toDateString(), 'tanggal_mulai' => now()->addDay()->toDateString(),
            'lama_sewa' => 1, 'status_pemesanan' => 'menunggu', 'pakai_wifi' => true,
        ]);
        $penghuni = Penghuni::create([
            'id_pemesanan' => $pemesanan->id_pemesanan, 'id_user' => $user->id_user,
            'id_kamar' => $kamar->id_kamar, 'tanggal_masuk' => now()->toDateString(),
            'status' => 'aktif', 'pakai_wifi' => true,
        ]);
        $pembayaran = Pembayaran::create([
            'id_penghuni' => $penghuni->id_penghuni, 'id_pemesanan' => $pemesanan->id_pemesanan,
            'periode_bulan' => 12, 'periode_tahun' => 2026, 'tagihan_sewa' => 450000,
            'tagihan_wifi' => 30000, 'total_tagihan' => 480000, 'status' => 'lunas',
            'diterbitkan_oleh' => $admin->id_user,
        ]);
        $this->assertTrue($pemesanan->penghuni->is($penghuni));
        $this->assertTrue($penghuni->pemesanan->is($pemesanan));
        $this->assertTrue($pembayaran->penghuni->is($penghuni));
        $this->assertTrue($pembayaran->penerbit->is($admin));
        $this->assertTrue($penghuni->pakai_wifi);
    }
}
