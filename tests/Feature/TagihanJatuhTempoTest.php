<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\TagihanService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TagihanJatuhTempoTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        Storage::fake('public');
        $this->admin = User::where('username', 'admin')->firstOrFail();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    /**
     * Buat user + baris penghuni untuk pengujian.
     *
     * @return array{0: User, 1: object, 2: object}
     */
    private function buatPenghuni(
        string $nama,
        string $masuk,
        ?string $keluar = null,
        bool $wifi = false
    ): array {
        $user  = User::factory()->completeProfile()->create(['nama_lengkap' => $nama]);
        $kamar = DB::table('kamar')->orderBy('id_kamar')->firstOrFail();

        $id = DB::table('penghuni')->insertGetId([
            'id_user'        => $user->id_user,
            'id_kamar'       => $kamar->id_kamar,
            'tanggal_masuk'  => $masuk,
            'tanggal_keluar' => $keluar,
            'status'         => 'aktif',
            'pakai_wifi'     => $wifi,
        ]);

        $penghuni = DB::table('penghuni')->where('id_penghuni', $id)->first();

        return [$user, $penghuni, $kamar];
    }

    /**
     * Buat baris pembayaran satu periode.
     */
    private function buatPembayaran(
        object $penghuni,
        object $kamar,
        string $periode,
        string $jatuhTempo,
        string $status = 'belum_lunas',
        array $extra = []
    ): int {
        $tanggal = Carbon::parse($periode);

        return DB::table('pembayaran')->insertGetId(array_merge([
            'id_penghuni'         => $penghuni->id_penghuni,
            'periode_bulan'       => (int) $tanggal->month,
            'periode_tahun'       => (int) $tanggal->year,
            'tagihan_sewa'        => (float) $kamar->harga_sewa,
            'tagihan_wifi'        => 0,
            'total_tagihan'       => (float) $kamar->harga_sewa,
            'tanggal_jatuh_tempo' => $jatuhTempo,
            'status'              => $status,
            'created_at'          => now(),
        ], $extra));
    }

    private function pembayaranPeriode(object $penghuni, int $bulan, int $tahun): ?object
    {
        return DB::table('pembayaran')
            ->where('id_penghuni', $penghuni->id_penghuni)
            ->where('periode_bulan', $bulan)
            ->where('periode_tahun', $tahun)
            ->first();
    }

    public function test_jatuh_tempo_mengikuti_tanggal_masuk(): void
    {
        $service  = app(TagihanService::class);
        $penghuni = (object) ['tanggal_masuk' => '2026-06-03'];

        $this->assertSame('2026-06-03', $service->tanggalJatuhTempo($penghuni, 6, 2026)->toDateString());
        $this->assertSame('2026-07-03', $service->tanggalJatuhTempo($penghuni, 7, 2026)->toDateString());
        $this->assertSame('2026-08-03', $service->tanggalJatuhTempo($penghuni, 8, 2026)->toDateString());
    }

    public function test_tanggal_31_memakai_hari_terakhir_bulan_pendek(): void
    {
        $service  = app(TagihanService::class);
        $penghuni = (object) ['tanggal_masuk' => '2026-01-31'];

        $this->assertSame('2026-01-31', $service->tanggalJatuhTempo($penghuni, 1, 2026)->toDateString());
        $this->assertSame('2026-02-28', $service->tanggalJatuhTempo($penghuni, 2, 2026)->toDateString());
        $this->assertSame('2026-03-31', $service->tanggalJatuhTempo($penghuni, 3, 2026)->toDateString());
        // Tahun kabisat: Februari memakai 29.
        $this->assertSame('2028-02-29', $service->tanggalJatuhTempo($penghuni, 2, 2028)->toDateString());
    }

    public function test_tagihan_berikutnya_dibuat_setelah_lunas(): void
    {
        [, $penghuni, $kamar] = $this->buatPenghuni('Tenan Satu', '2026-06-03', '2026-09-03');
        $this->buatPembayaran($penghuni, $kamar, '2026-06-03', '2026-06-03', 'lunas');

        $service = app(TagihanService::class);
        $service->pastikanTagihanBerikutnya($penghuni);

        $this->assertDatabaseCount('pembayaran', 2);

        $juli = $this->pembayaranPeriode($penghuni, 7, 2026);
        $this->assertNotNull($juli);
        $this->assertSame('belum_lunas', $juli->status);
        $this->assertSame('2026-07-03', $juli->tanggal_jatuh_tempo);
        $this->assertSame((float) $kamar->harga_sewa, (float) $juli->total_tagihan);

        // Membuka halaman berulang kali tidak boleh menggandakan tagihan.
        $service->pastikanTagihanBerikutnya($penghuni);
        $this->assertDatabaseCount('pembayaran', 2);
    }

    public function test_belum_lunas_tidak_membuat_tagihan_berikutnya(): void
    {
        [, $penghuni, $kamar] = $this->buatPenghuni('Tenan Dua', '2026-06-03', '2026-09-03');
        $this->buatPembayaran($penghuni, $kamar, '2026-06-03', '2026-06-03', 'belum_lunas');

        app(TagihanService::class)->pastikanTagihanBerikutnya($penghuni);

        $this->assertDatabaseCount('pembayaran', 1);
        $this->assertNull($this->pembayaranPeriode($penghuni, 7, 2026));
    }

    public function test_status_terlambat_dan_jatuh_tempo_hari_ini(): void
    {
        $service   = app(TagihanService::class);
        $pembayaran = (object) [
            'status'              => 'belum_lunas',
            'bukti_bayar'         => null,
            'tanggal_jatuh_tempo' => '2026-07-03',
            'periode_bulan'       => 7,
            'periode_tahun'       => 2026,
        ];

        Carbon::setTestNow(Carbon::parse('2026-07-03 10:00:00', 'Asia/Jakarta'));
        $status = $service->statusTagihan($pembayaran);
        $this->assertSame('jatuh_tempo', $status['key']);

        Carbon::setTestNow(Carbon::parse('2026-07-07 10:00:00', 'Asia/Jakarta'));
        $status = $service->statusTagihan($pembayaran);
        $this->assertSame('terlambat', $status['key']);
        $this->assertSame('Terlambat 4 hari', $status['label']);
    }

    public function test_halaman_tagihan_menampilkan_pembayaran_berikutnya_dan_terkunci(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-06-01 09:00:00', 'Asia/Jakarta'));

        [$user, $penghuni, $kamar] = $this->buatPenghuni('Tenan Halaman', '2026-06-03', '2026-09-03');
        $this->buatPembayaran($penghuni, $kamar, '2026-06-03', '2026-06-03', 'belum_lunas');

        $this->actingAs($user)
            ->get('/tagihan')
            ->assertOk()
            ->assertSee('Pembayaran Berikutnya')
            ->assertSee('Juni 2026')
            ->assertSee('Juli 2026')
            ->assertSee('Terkunci');
    }

    public function test_data_lama_tanpa_tanggal_jatuh_tempo_tetap_tampil(): void
    {
        [$user, $penghuni, $kamar] = $this->buatPenghuni('Tenan Lama', '2026-06-03', '2026-09-03');
        $this->buatPembayaran($penghuni, $kamar, '2026-06-03', '2026-06-03', 'belum_lunas', [
            'tanggal_jatuh_tempo' => null,
        ]);

        $this->actingAs($user)->get('/tagihan')->assertOk();
    }

    public function test_pilihan_wifi_mengubah_nominal_dan_terkunci_setelah_bukti(): void
    {
        [$user, $penghuni, $kamar] = $this->buatPenghuni('Tenan Wifi', '2026-06-03', '2026-09-03');
        $id = $this->buatPembayaran($penghuni, $kamar, '2026-06-03', '2026-06-03', 'belum_lunas');

        $this->actingAs($user)
            ->post("/tagihan/{$id}/wifi", ['pakai_wifi' => '1'])
            ->assertSessionHas('success');

        $baris = DB::table('pembayaran')->where('id_pembayaran', $id)->first();
        $this->assertSame(30000.0, (float) $baris->tagihan_wifi);
        $this->assertSame((float) $kamar->harga_sewa + 30000.0, (float) $baris->total_tagihan);
        $this->assertSame(1, (int) DB::table('penghuni')->where('id_penghuni', $penghuni->id_penghuni)->value('pakai_wifi'));

        // Setelah bukti diunggah, nominal dikunci.
        DB::table('pembayaran')->where('id_pembayaran', $id)->update(['bukti_bayar' => 'bukti/bayar.pdf']);

        $this->actingAs($user)
            ->post("/tagihan/{$id}/wifi", ['pakai_wifi' => '0'])
            ->assertSessionHas('error');

        $baris = DB::table('pembayaran')->where('id_pembayaran', $id)->first();
        $this->assertSame(30000.0, (float) $baris->tagihan_wifi);
    }

    public function test_wifi_pada_tagihan_terkunci_ditolak(): void
    {
        [$user, $penghuni, $kamar] = $this->buatPenghuni('Tenan Wifi Kunci', '2026-06-03', '2026-09-03');
        $this->buatPembayaran($penghuni, $kamar, '2026-06-03', '2026-06-03', 'belum_lunas');
        $juli = $this->buatPembayaran($penghuni, $kamar, '2026-07-03', '2026-07-03', 'belum_lunas');

        $this->actingAs($user)
            ->post("/tagihan/{$juli}/wifi", ['pakai_wifi' => '1'])
            ->assertSessionHas('error');

        $this->assertSame(0.0, (float) DB::table('pembayaran')->where('id_pembayaran', $juli)->value('tagihan_wifi'));
    }

    public function test_penyewa_tidak_bisa_membayar_tagihan_terkunci_atau_milik_orang_lain(): void
    {
        [$user, $penghuni, $kamar] = $this->buatPenghuni('Tenan Bayar', '2026-06-03', '2026-09-03');
        $juni = $this->buatPembayaran($penghuni, $kamar, '2026-06-03', '2026-06-03', 'belum_lunas');
        $juli = $this->buatPembayaran($penghuni, $kamar, '2026-07-03', '2026-07-03', 'belum_lunas');

        // Tagihan Juli belum boleh dibayar karena Juni masih terbuka.
        $this->actingAs($user)
            ->post("/tagihan/{$juli}/bayar", [
                'bukti_bayar' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHas('error');

        $this->assertNull(DB::table('pembayaran')->where('id_pembayaran', $juli)->value('bukti_bayar'));

        // Tagihan milik penghuni lain tidak bisa diakses.
        [, , $kamarLain] = $this->buatPenghuni('Tenan Lain', '2026-06-03', '2026-09-03');
        $lain = $this->buatPembayaran(
            DB::table('penghuni')->where('id_user', '!=', $user->id_user)->latest('id_penghuni')->first(),
            $kamarLain,
            '2026-06-03',
            '2026-06-03',
            'belum_lunas'
        );

        $this->actingAs($user)
            ->post("/tagihan/{$lain}/bayar", [
                'bukti_bayar' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
            ])
            ->assertNotFound();

        $this->assertSame('belum_lunas', DB::table('pembayaran')->where('id_pembayaran', $juni)->value('status'));
    }

    public function test_admin_menandai_lunas_tunai_dan_membuat_tagihan_berikutnya(): void
    {
        [, $penghuni, $kamar] = $this->buatPenghuni('Tenan Tunai', '2026-06-03', '2026-09-03');
        $juni = $this->buatPembayaran($penghuni, $kamar, '2026-06-03', '2026-06-03', 'belum_lunas');

        $this->actingAs($this->admin)
            ->post("/admin/pembayaran/{$juni}/lunas")
            ->assertRedirect();

        $baris = DB::table('pembayaran')->where('id_pembayaran', $juni)->first();
        $this->assertSame('lunas', $baris->status);
        $this->assertSame('tunai', $baris->metode_bayar);
        $this->assertNotNull($baris->no_kuitansi);

        $juli = $this->pembayaranPeriode($penghuni, 7, 2026);
        $this->assertNotNull($juli);
        $this->assertSame('belum_lunas', $juli->status);
        $this->assertSame('2026-07-03', $juli->tanggal_jatuh_tempo);
    }

    public function test_admin_filter_tagihan_terlambat(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-07-10 09:00:00', 'Asia/Jakarta'));

        [$userTelat, $penghuniTelat, $kamar] = $this->buatPenghuni('Penyewa Telat', '2026-06-03', '2026-09-03');
        $this->buatPembayaran($penghuniTelat, $kamar, '2026-06-03', '2026-06-03', 'belum_lunas');

        [$userAman, $penghuniAman, $kamarAman] = $this->buatPenghuni('Penyewa Aman', '2026-07-20', '2026-10-20');
        $this->buatPembayaran($penghuniAman, $kamarAman, '2026-07-20', '2026-07-20', 'belum_lunas');

        $this->actingAs($this->admin)
            ->get('/admin/tagihan?status=terlambat')
            ->assertOk()
            ->assertSee('Penyewa Telat')
            ->assertDontSee('Penyewa Aman');

        // Tamu diarahkan ke login.
        auth()->logout();
        $this->get('/admin/tagihan')->assertRedirect('/login');
    }

    public function test_admin_menambah_penghuni_membuat_tagihan_pertama_berjatuh_tempo(): void
    {
        $user  = User::factory()->completeProfile()->create(['nama_lengkap' => 'Penghuni Baru']);
        $kamar = DB::table('kamar')->where('status', 'tersedia')->firstOrFail();

        $this->actingAs($this->admin)->post('/admin/penghuni', [
            'id_user'        => $user->id_user,
            'id_kamar'       => $kamar->id_kamar,
            'tanggal_masuk'  => '2026-04-15',
            'tanggal_keluar' => '2026-08-15',
            'wifi'           => '1',
        ])->assertRedirect('/admin/penghuni');

        $this->assertDatabaseCount('penghuni', 1);
        $this->assertDatabaseCount('pembayaran', 1);

        $tagihan = DB::table('pembayaran')->first();
        $this->assertSame(4, (int) $tagihan->periode_bulan);
        $this->assertSame(2026, (int) $tagihan->periode_tahun);
        $this->assertSame('2026-04-15', $tagihan->tanggal_jatuh_tempo);
        $this->assertSame('belum_lunas', $tagihan->status);
        $this->assertSame(30000.0, (float) $tagihan->tagihan_wifi);
    }

    public function test_accept_pemesanan_membuat_tagihan_berikutnya_untuk_sewa_multi_bulan(): void
    {
        $user  = User::factory()->completeProfile()->create(['nama_lengkap' => 'Penyewa Multi']);
        $kamar = DB::table('kamar')->where('status', 'tersedia')->firstOrFail();

        $idPemesanan = DB::table('pemesanan')->insertGetId([
            'id_user'          => $user->id_user,
            'id_kamar'         => $kamar->id_kamar,
            'tanggal_pesan'    => '2026-05-20',
            'tanggal_mulai'    => '2026-06-03',
            'lama_sewa'        => 3,
            'status_pemesanan' => 'menunggu',
            'pakai_wifi'       => 1,
            'catatan_penyewa'  => 'Mohon dikonfirmasi.',
            'created_at'       => now(),
        ]);

        DB::table('kamar')->where('id_kamar', $kamar->id_kamar)->update(['status' => 'dipesan']);

        $this->actingAs($this->admin)
            ->post("/admin/pemesanan/{$idPemesanan}/terima")
            ->assertRedirect('/admin/pemesanan');

        $this->assertDatabaseCount('penghuni', 1);
        $this->assertDatabaseCount('pembayaran', 2);

        $penghuni = DB::table('penghuni')->first();

        $juni = $this->pembayaranPeriode($penghuni, 6, 2026);
        $this->assertSame('lunas', $juni->status);
        $this->assertSame('2026-06-03', $juni->tanggal_jatuh_tempo);

        $juli = $this->pembayaranPeriode($penghuni, 7, 2026);
        $this->assertNotNull($juli);
        $this->assertSame('belum_lunas', $juli->status);
        $this->assertSame('2026-07-03', $juli->tanggal_jatuh_tempo);
        $this->assertSame(30000.0, (float) $juli->tagihan_wifi);
    }
}
