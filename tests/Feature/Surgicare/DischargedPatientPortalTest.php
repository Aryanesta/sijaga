<?php

namespace Tests\Feature\Surgicare;

use App\Models\Patient;
use App\Models\User;
use Database\Seeders\SurgicarePatientPortalContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class DischargedPatientPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SurgicarePatientPortalContentSeeder::class);
    }

    #[Test]
    public function discharged_patient_cannot_post_checklist_updates(): void
    {
        $nurse = User::factory()->nurse()->create();
        $patient = Patient::factory()->discharged()->create(['created_by' => $nurse->id]);
        $patientUser = User::factory()->patient()->forPatient($patient)->create();

        $this->actingAs($patientUser)
            ->postJson('/apps/surgicare/patient/checklist', [
                'track' => 'pre_op',
                'item_id' => 'demo-item',
                'checked' => true,
            ])
            ->assertForbidden();
    }

    #[Test]
    public function discharged_patient_can_view_portal_home(): void
    {
        $nurse = User::factory()->nurse()->create();
        $patient = Patient::factory()->discharged()->create(['created_by' => $nurse->id]);
        $patientUser = User::factory()->patient()->forPatient($patient)->create();

        $this->actingAs($patientUser)
            ->get(route('apps.surgicare.patient.index'))
            ->assertOk();
    }

    #[Test]
    public function discharged_patient_sees_read_only_checklist_on_pre_operative_page(): void
    {
        $nurse = User::factory()->nurse()->create();
        $patient = Patient::factory()->discharged()->create(['created_by' => $nurse->id]);
        $patientUser = User::factory()->patient()->forPatient($patient)->create();

        $this->actingAs($patientUser)
            ->get(route('apps.surgicare.patient.pre-operative'))
            ->assertOk()
            ->assertSee('\u0022checklistReadOnly\u0022:true', false)
            ->assertSee('\u0022checklistLocked\u0022:false', false);
    }

    #[Test]
    public function discharged_patient_sees_read_only_checklist_on_family_support_page(): void
    {
        $nurse = User::factory()->nurse()->create();
        $patient = Patient::factory()->discharged()->create(['created_by' => $nurse->id]);
        $patientUser = User::factory()->patient()->forPatient($patient)->create();

        $this->actingAs($patientUser)
            ->get(route('apps.surgicare.patient.family-support'))
            ->assertOk()
            ->assertSee('\u0022checklistReadOnly\u0022:true', false);
    }

    #[Test]
    public function discharged_patient_understanding_check_is_locked(): void
    {
        $nurse = User::factory()->nurse()->create();
        $patient = Patient::factory()->discharged()->create(['created_by' => $nurse->id]);
        $patientUser = User::factory()->patient()->forPatient($patient)->create();

        $response = $this->actingAs($patientUser)
            ->get(route('apps.surgicare.patient.understanding-check.pre-operative'));

        $response->assertOk();
        $response->assertSee('\u0022locked\u0022:true', false);
        $response->assertSee('sudah dipulangkan', false);
    }
}
