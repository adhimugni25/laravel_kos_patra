<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_about_page_is_public_and_shows_system_info(): void
    {
        $this->get('/about')
            ->assertOk()
            ->assertSee('Tentang Kosan Patra')
            ->assertSee('Informasi Sistem')
            ->assertSee('Kos Patra');
    }

    public function test_security_headers_are_sent(): void
    {
        $this->get('/about')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_logout_only_accepts_post(): void
    {
        $user = User::factory()->completeProfile()->create();

        $this->actingAs($user)->get('/logout')->assertStatus(405);
    }

    public function test_logout_post_clears_session(): void
    {
        $user = User::factory()->completeProfile()->create();

        $this->actingAs($user)->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_google_login_is_hidden_when_not_configured(): void
    {
        config(['services.google.client_id' => null, 'services.google.client_secret' => null]);

        $this->get('/login')
            ->assertOk()
            ->assertDontSee('firebase', false)
            ->assertDontSee('apiKey', false);
    }
}
