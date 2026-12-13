<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SurveyFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_guest_cannot_open_or_submit_survey(): void
    {
        $this->get('/survei')->assertRedirect('/login');
        $this->post('/survei', [])->assertRedirect('/login');
    }

    public function test_user_with_name_and_phone_can_submit_survey(): void
    {
        $user = User::factory()->create([
            'nama_lengkap' => 'Budi',
            'no_hp' => '081234567890',
        ]);

        $this->actingAs($user)->post('/survei', [
            'tanggal' => now()->addDay()->toDateString(),
            'jam' => '10:00',
            'catatan' => 'Mau lihat kamar',
        ])->assertRedirect(route('survei.create'));

        $this->assertDatabaseHas('jadwal_survei', [
            'id_user' => $user->id_user,
            'status' => 'pending',
            'catatan' => 'Mau lihat kamar',
        ]);
    }

    public function test_user_without_name_or_phone_can_fill_them_on_survey_form(): void
    {
        $user = User::factory()->create([
            'nama_lengkap' => null,
            'no_hp' => null,
        ]);

        $this->actingAs($user)->post('/survei', [
            'nama' => 'Siti',
            'no_hp' => '081200001111',
            'tanggal' => now()->addDay()->toDateString(),
            'jam' => '10:00',
        ])->assertRedirect(route('survei.create'));

        $this->assertDatabaseHas('users', [
            'id_user' => $user->id_user,
            'nama_lengkap' => 'Siti',
            'no_hp' => '081200001111',
        ]);
        $this->assertDatabaseHas('jadwal_survei', ['id_user' => $user->id_user]);
    }

    public function test_user_can_submit_more_than_one_survey(): void
    {
        $user = User::factory()->create([
            'nama_lengkap' => 'Budi',
            'no_hp' => '081234567890',
        ]);

        foreach (['10:00', '14:00'] as $jam) {
            $this->actingAs($user)->post('/survei', [
                'tanggal' => now()->addDay()->toDateString(),
                'jam' => $jam,
            ])->assertRedirect(route('survei.create'));
        }

        $this->assertDatabaseCount('jadwal_survei', 2);
    }

    public function test_user_only_sees_own_survey_history(): void
    {
        $user = User::factory()->create(['nama_lengkap' => 'Budi', 'no_hp' => '081234567890']);
        $other = User::factory()->create(['nama_lengkap' => 'Andi', 'no_hp' => '081200002222']);

        DB::table('jadwal_survei')->insert([
            'id_user' => $other->id_user,
            'tanggal_survei' => now()->addDay()->toDateString(),
            'jam_survei' => '14:00',
            'catatan' => 'Catatan orang lain',
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($user)->get('/jadwal-survei')
            ->assertOk()
            ->assertDontSee('Catatan orang lain');
    }
}