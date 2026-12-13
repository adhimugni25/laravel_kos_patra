<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminSurveyAndFilterTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->admin = User::where('username', 'admin')->firstOrFail();
    }

    private function makeSurvey(string $status = 'pending'): int
    {
        $user = User::factory()->create([
            'nama_lengkap' => 'Calon Penghuni',
            'no_hp' => '081200001111',
        ]);

        return DB::table('jadwal_survei')->insertGetId([
            'id_user' => $user->id_user,
            'tanggal_survei' => now()->addDay()->toDateString(),
            'jam_survei' => '10:00:00',
            'catatan' => 'Ingin melihat kamar.',
            'status' => $status,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_admin_can_mark_survey_completed(): void
    {
        $id = $this->makeSurvey('pending');

        $this->actingAs($this->admin)
            ->post("/admin/survei/{$id}/selesai")
            ->assertSessionHas('success');

        $this->assertDatabaseHas('jadwal_survei', ['id_jadwal_survei' => $id, 'status' => 'selesai']);

        // Menandai ulang tidak mengubah status dan memberi pesan error.
        $this->actingAs($this->admin)
            ->post("/admin/survei/{$id}/selesai")
            ->assertSessionHas('error');
    }

    public function test_survey_list_supports_search_and_pagination(): void
    {
        $this->makeSurvey('pending');

        $this->actingAs($this->admin)
            ->get('/admin/survei?q=Calon&status=pending')
            ->assertOk()
            ->assertSee('Calon Penghuni');
    }

    public function test_admin_data_pages_render_with_filters(): void
    {
        $this->actingAs($this->admin)->get('/admin/kamar?status=tersedia&q=A')->assertOk();
        $this->actingAs($this->admin)->get('/admin/penghuni?status=aktif')->assertOk();
        $this->actingAs($this->admin)->get('/admin/pemesanan?status=menunggu')->assertOk();
        $this->actingAs($this->admin)->get('/admin/pembayaran?status=lunas')->assertOk();
    }

    public function test_guest_cannot_open_admin_pages(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/admin/scan-qr')->assertRedirect('/login');
    }

    public function test_non_admin_is_redirected_away_from_admin_area(): void
    {
        $user = User::factory()->completeProfile()->create();

        $this->actingAs($user)->get('/admin/dashboard')->assertRedirect('/dashboard');
    }
}
