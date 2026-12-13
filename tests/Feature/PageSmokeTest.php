<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PageSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_render(): void
    {
        $kamar = DB::table('kamar')->firstOrFail();

        $this->get('/')->assertOk();
        $this->get('/pilihan-kamar')->assertOk();
        $this->get('/detail-kamar/' . $kamar->id_kamar)->assertOk();
        $this->get('/bantuan')->assertOk();
        $this->get('/about')->assertOk();
        $this->get('/survei')->assertOk();
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }

    public function test_user_pages_render(): void
    {
        $user = User::factory()->completeProfile()->create();
        $kamar = DB::table('kamar')
            ->join('gedung', 'kamar.id_gedung', '=', 'gedung.id_gedung')
            ->where('kamar.status', 'tersedia')
            ->whereIn(DB::raw('LOWER(gedung.jenis_kelamin)'), ['l', 'p'])
            ->select('kamar.*', 'gedung.jenis_kelamin as gender_gedung')
            ->firstOrFail();

        // Sesuaikan gender agar lolos aturan gedung.
        $expected = strtolower((string) $kamar->gender_gedung) === 'p' ? 'P' : 'L';
        if ($user->jenis_kelamin !== $expected) {
            $user->update(['jenis_kelamin' => $expected]);
        }

        $this->actingAs($user);

        $this->get('/dashboard')->assertOk();
        $this->get('/profil')->assertOk();
        $this->get('/jadwal-survei')->assertOk();
        $this->get('/verifikasi-identitas')->assertOk();
        $this->get('/status-sewa')->assertOk();
        $this->get('/tagihan')->assertOk();
        $this->get('/pesan-kamar/' . $kamar->id_kamar)->assertOk();
    }

    public function test_admin_pages_render(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();

        // Buat satu pemesanan agar halaman detail dapat dirender.
        $penyewa = User::factory()->completeProfile()->create();
        $kamar = DB::table('kamar')->firstOrFail();
        $idPemesanan = DB::table('pemesanan')->insertGetId([
            'id_user' => $penyewa->id_user,
            'id_kamar' => $kamar->id_kamar,
            'tanggal_pesan' => now()->toDateString(),
            'tanggal_mulai' => now()->addDay()->toDateString(),
            'lama_sewa' => 1,
            'status_pemesanan' => 'menunggu',
            'pakai_wifi' => 0,
            'catatan_penyewa' => 'Test.',
            'created_at' => now(),
        ]);

        $this->actingAs($admin);

        $this->get('/admin/dashboard')->assertOk();
        $this->get('/admin/kamar')->assertOk();
        $this->get('/admin/kamar/tambah')->assertOk();
        $this->get('/admin/penghuni')->assertOk();
        $this->get('/admin/penghuni/tambah')->assertOk();
        $this->get('/admin/pemesanan')->assertOk();
        $this->get('/admin/pemesanan/' . $idPemesanan)->assertOk();
        $this->get('/admin/pembayaran')->assertOk();
        $this->get('/admin/tagihan')->assertOk();
        $this->get('/admin/survei')->assertOk();
        $this->get('/admin/scan-qr')->assertOk();
        $this->get('/admin/pengaturan')->assertOk();
    }
}
