<?php

namespace Tests\Feature\Angsmart;

use App\Models\Patient;
use App\Models\User;
use Database\Seeders\AngsmartAnsafePatientSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AngsmartRoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_cannot_access_angsmart_dashboard(): void
    {
        $patient = User::factory()->patient()->create();

        $this->actingAs($patient)->get('/apps/angsmart')->assertForbidden();
    }

    public function test_nurse_can_access_angsmart_dashboard(): void
    {
        $nurse = User::factory()->nurse()->create();

        $this->actingAs($nurse)->get('/apps/angsmart')->assertOk();
    }

    public function test_patient_cannot_post_nursing_care_store(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $patientUser = User::factory()->patient()->create();
        $patient = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();

        $this->actingAs($patientUser)
            ->post(route('apps.angsmart.patients.nursing-care.store', $patient), [
                'care_actions' => 'Uji',
                'shift' => 'pagi',
                'status' => 'dalam_asuhan',
            ])
            ->assertForbidden();
    }

    public function test_patient_cannot_post_handover_store(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $patientUser = User::factory()->patient()->create();

        $this->actingAs($patientUser)
            ->post(route('apps.angsmart.handover.store'), [
                'patient_slug' => 'test-pasien-1',
                'shift' => 'pagi',
                'report_content' => 'Uji',
            ])
            ->assertForbidden();
    }
}
