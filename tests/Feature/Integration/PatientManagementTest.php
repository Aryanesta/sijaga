<?php

namespace Tests\Feature\Integration;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_patient_management(): void
    {
        $this->get('/integration/patients')->assertRedirect('/login');
    }

    public function test_nurse_can_access_patient_management(): void
    {
        $nurse = User::factory()->nurse()->create();

        $this->actingAs($nurse)
            ->get('/integration/patients')
            ->assertOk()
            ->assertSee('integrationPatientCrud', false)
            ->assertSee('x-init="init()"', false)
            ->assertSee('Memuat data pasien', false)
            ->assertSee('Rawat ulang', false)
            ->assertSee('M21 21l-6-6', false)
            ->assertSee('z-10', false);
    }

    public function test_nurse_can_access_admission_history_page(): void
    {
        $nurse = User::factory()->nurse()->create();

        $this->actingAs($nurse)
            ->get('/integration/patients/history')
            ->assertOk()
            ->assertSee('integrationPatientCrud', false)
            ->assertSee('Memuat riwayat rawat', false)
            ->assertDontSee('Rawat ulang', false)
            ->assertSee('M21 21l-6-6', false)
            ->assertSee('z-10', false);
    }

    public function test_patient_cannot_access_patient_management(): void
    {
        $patient = User::factory()->patient()->create();

        $this->actingAs($patient)->get('/integration/patients')->assertForbidden();
    }
}
