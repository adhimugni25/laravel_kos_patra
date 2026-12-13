<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        Storage::fake('public');
    }

    /**
     * Ambil kamar tersedia beserta aturan gender gedungnya.
     */
    private function availableRoom(): object
    {
        return DB::table('kamar as k')
            ->join('gedung as g', 'k.id_gedung', '=', 'g.id_gedung')
            ->where('k.status', 'tersedia')
            ->whereIn(DB::raw('LOWER(g.jenis_kelamin)'), ['l', 'p'])
            ->select('k.*', 'g.jenis_kelamin as gender_gedung')
            ->firstOrFail();
    }

    private function userForRoom(object $kamar): User
    {
        $gender = strtolower((string) $kamar->gender_gedung) === 'putri' ? 'P' : 'L';

        return User::factory()->completeProfile($gender)->create();
    }

    private function bookRoom(User $user, object $kamar, bool $wifi = true, bool $withProof = true): void
    {
        $payload = [
            'id_kamar'        => $kamar->id_kamar,
            'tanggal_mulai'   => now()->addDay()->toDateString(),
            'lama_sewa'       => 1,
            'catatan_penyewa' => 'Mohon konfirmasi.',
            'tambah_wifi'     => $wifi ? '1' : '0',
            'metode_bayar'    => 'transfer',
            'detail_bayar'    => 'BCA 123',
        ];

        if ($withProof) {
            $payload['bukti_bayar'] = UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf');
        }

        $this->actingAs($user)->post('/pesan-kamar', $payload)->assertRedirect('/status-sewa');
    }

    private function acceptBooking(int $idPemesanan): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $this->actingAs($admin)->post("/admin/pemesanan/{$idPemesanan}/terima")->assertRedirect('/admin/pemesanan');
    }

    public function test_booking_with_wifi_is_accepted_once(): void
    {
        $kamar = $this->availableRoom();
        $user  = $this->userForRoom($kamar);

        $this->bookRoom($user, $kamar, true);
        $pemesanan = DB::table('pemesanan')->latest('id_pemesanan')->first();

        $this->assertSame(1, (int) $pemesanan->pakai_wifi);
        $this->assertDatabaseHas('kamar', ['id_kamar' => $kamar->id_kamar, 'status' => 'dipesan']);

        $this->acceptBooking($pemesanan->id_pemesanan);

        $this->assertDatabaseHas('kamar', ['id_kamar' => $kamar->id_kamar, 'status' => 'ditempati']);
        $this->assertDatabaseCount('penghuni', 1);
        $this->assertDatabaseCount('pembayaran', 1);
        $this->assertDatabaseHas('pembayaran', ['tagihan_wifi' => 30000, 'status' => 'lunas']);

        $pembayaran = DB::table('pembayaran')->first();
        $this->assertNotNull($pembayaran->qr_token);
        $this->assertNotNull($pembayaran->no_kuitansi);
        $this->assertSame('aktif', DB::table('pemesanan')->where('id_pemesanan', $pemesanan->id_pemesanan)->value('status_pemesanan'));

        // Menerima ulang tidak boleh menggandakan data.
        $this->acceptBooking($pemesanan->id_pemesanan);
        $this->assertDatabaseCount('penghuni', 1);
        $this->assertDatabaseCount('pembayaran', 1);
    }

    public function test_booking_without_wifi_has_zero_wifi_bill(): void
    {
        $kamar = $this->availableRoom();
        $user  = $this->userForRoom($kamar);

        $this->bookRoom($user, $kamar, false);
        $pemesanan = DB::table('pemesanan')->latest('id_pemesanan')->first();

        $this->acceptBooking($pemesanan->id_pemesanan);

        $this->assertDatabaseHas('penghuni', ['pakai_wifi' => 0]);
        $this->assertDatabaseHas('pembayaran', ['tagihan_wifi' => 0]);
    }

    public function test_booking_blocked_when_profile_incomplete(): void
    {
        $kamar = $this->availableRoom();
        $user  = User::factory()->create(); // tanpa identitas

        $this->actingAs($user)
            ->get("/pesan-kamar/{$kamar->id_kamar}")
            ->assertRedirect('/profil')
            ->assertSessionHas('error');

        $this->actingAs($user)
            ->post('/pesan-kamar', [
                'id_kamar'      => $kamar->id_kamar,
                'tanggal_mulai' => now()->addDay()->toDateString(),
                'lama_sewa'     => 1,
            ])
            ->assertRedirect('/profil');

        $this->assertDatabaseCount('pemesanan', 0);
    }

    public function test_booking_rejects_gender_mismatch(): void
    {
        $kamar = $this->availableRoom();
        // Paksa gender user berlawanan dengan aturan gedung.
        $gender = strtolower((string) $kamar->gender_gedung) === 'putri' ? 'L' : 'P';
        $user   = User::factory()->completeProfile($gender)->create();

        $this->actingAs($user)->post('/pesan-kamar', [
            'id_kamar'      => $kamar->id_kamar,
            'tanggal_mulai' => now()->addDay()->toDateString(),
            'lama_sewa'     => 1,
        ])->assertRedirect('/pilihan-kamar');

        $this->assertDatabaseCount('pemesanan', 0);
    }

    public function test_invalid_payment_proof_upload_is_rejected(): void
    {
        $kamar = $this->availableRoom();
        $user  = $this->userForRoom($kamar);

        $this->actingAs($user)->post('/pesan-kamar', [
            'id_kamar'      => $kamar->id_kamar,
            'tanggal_mulai' => now()->addDay()->toDateString(),
            'lama_sewa'     => 1,
            'bukti_bayar'   => UploadedFile::fake()->create('bukti.txt', 10, 'text/plain'),
        ])->assertSessionHasErrors('bukti_bayar');

        $this->assertCount(0, Storage::disk('public')->files('bukti_bayar'));
        $this->assertDatabaseCount('pemesanan', 0);
    }

    public function test_invalid_ktp_upload_on_profile_is_rejected(): void
    {
        $user = User::factory()->completeProfile()->create();

        $this->actingAs($user)->post('/profil', [
            'nama_lengkap'    => 'Penyewa Test',
            'nik'             => $user->nik,
            'no_hp'           => '081234567890',
            'jenis_kelamin'   => 'L',
            'status_pengguna' => 'mahasiswa',
            'universitas'     => 'Universitas Test',
            'alamat_asal'     => 'Kuningan',
            'foto_ktp'        => UploadedFile::fake()->create('ktp.txt', 10, 'text/plain'),
        ])->assertSessionHasErrors('foto_ktp');

        $this->assertCount(0, Storage::disk('public')->files('ktp'));
    }
}
