<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppLauncherTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_app_launcher(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_nurse_dashboard_shows_all_module_cards(): void
    {
        $nurse = User::factory()->nurse()->create();

        $this->actingAs($nurse)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Manajemen Data Pasien')
            ->assertDontSee('Manajemen Data Perawat');
    }

    public function test_superadmin_dashboard_shows_nurse_management_card(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        $this->actingAs($superadmin)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Manajemen Data Perawat');
    }

    public function test_authenticated_user_can_open_each_application_route(): void
    {
        $nurse = User::factory()->nurse()->create();

        $this->actingAs($nurse)->get('/apps/surgicare')->assertOk();
        $this->actingAs($nurse)->get('/apps/angsmart')->assertOk();
        $this->actingAs($nurse)->get('/apps/ansafe')->assertOk();
    }

    public function test_guest_cannot_access_application_modules(): void
    {
        $this->get('/apps/surgicare')->assertRedirect('/login');
    }
}
