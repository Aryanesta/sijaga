<?php

namespace Tests\Feature\Angsmart;

use App\Enums\Angsmart\DbNursingCareStatus;
use App\Enums\Angsmart\DbShift;
use App\Models\NursingCare;
use App\Models\Patient;
use App\Models\User;
use Database\Seeders\AngsmartAnsafePatientSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AngsmartDashboardStatsTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_pending_patient_from_database(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $nurse = User::factory()->nurse()->create();
        $patient = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();
        $patient->load('activeAdmission');

        NursingCare::query()->create([
            'patient_id' => $patient->id,
            'patient_admission_id' => $patient->activeAdmission?->id,
            'nurse_id' => $nurse->id,
            'care_actions' => 'Handover pending uji',
            'shift' => DbShift::Morning,
            'care_status' => DbNursingCareStatus::AwaitingAction,
        ]);

        $this->actingAs($nurse)
            ->get('/apps/angsmart')
            ->assertOk()
            ->assertSee('Pasien Menunggu Tindakan', false)
            ->assertSee('Status Asuhan Keperawatan', false)
            ->assertSee('TEST_PASIEN_1', false)
            ->assertSee('123456789123456789', false)
            ->assertSee('Menunggu Tindakan', false)
            ->assertSee('Tindakan Selesai', false)
            ->assertSee('TEST_PASIEN_2', false);
    }
}
