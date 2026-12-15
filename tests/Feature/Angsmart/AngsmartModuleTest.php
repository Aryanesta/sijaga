<?php

namespace Tests\Feature\Angsmart;

use App\Models\User;
use Database\Seeders\AngsmartAnsafePatientSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AngsmartModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_angsmart_dashboard(): void
    {
        $this->get('/apps/angsmart')->assertRedirect('/login');
    }

    public function test_authenticated_user_can_access_angsmart_routes(): void
    {
        $user = User::factory()->nurse()->create();

        $this->seed(AngsmartAnsafePatientSeeder::class);

        $this->actingAs($user)->get('/apps/angsmart')->assertOk();
        $this->actingAs($user)
            ->get('/apps/angsmart/patients')
            ->assertOk()
            ->assertSee('M21 21l-6-6', false)
            ->assertSee('z-10', false);
        $this->actingAs($user)
            ->get('/apps/angsmart/nursing-care')
            ->assertOk()
            ->assertSee('A-12', false)
            ->assertDontSee('— Bed —', false);
        $this->actingAs($user)
            ->get(route('apps.angsmart.nursing-care.index', ['patient' => 'test-pasien-1']))
            ->assertOk();
        $this->actingAs($user)
            ->get('/apps/angsmart/patients/test-pasien-1/nursing-care')
            ->assertOk()
            ->assertSee('Pilih pasien', false);
        $this->actingAs($user)
            ->get(route('apps.angsmart.patients.nursing-care.panel', 'test-pasien-1'))
            ->assertOk()
            ->assertSee('Input Tindakan Keperawatan', false);
        $this->actingAs($user)->get('/apps/angsmart/handover')->assertOk();
    }

    public function test_unknown_patient_returns_not_found_on_nursing_care(): void
    {
        $user = User::factory()->nurse()->create();

        $this->actingAs($user)
            ->get('/apps/angsmart/patients/tidak-ada/nursing-care')
            ->assertNotFound();
    }
}
