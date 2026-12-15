<?php

namespace Tests\Feature\Integration;

use App\Enums\PasswordCredentialStatus;
use App\Enums\PatientAdmissionStatus;
use App\Enums\PatientStatus;
use App\Models\Patient;
use App\Models\PatientAdmission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientPasswordAttentionTest extends TestCase
{
    use RefreshDatabase;

    public function test_nurse_can_access_patient_password_attention_json(): void
    {
        $nurse = User::factory()->nurse()->create();
        $patient = $this->createInpatientWithPortalUser(PasswordCredentialStatus::PendingSetup);

        $response = $this->actingAs($nurse)
            ->getJson(route('integration.patients.data.password-attention'))
            ->assertOk();

        $this->assertCount(1, $response->json());
        $this->assertSame($patient->name, $response->json('0.name'));
    }

    private function createInpatientWithPortalUser(PasswordCredentialStatus $status): Patient
    {
        $patient = Patient::factory()->create([
            'status' => PatientStatus::InPatient,
        ]);

        PatientAdmission::factory()->create([
            'patient_id' => $patient->id,
            'status' => PatientAdmissionStatus::Active,
        ]);

        User::factory()->patient()->forPatient($patient)->create([
            'username' => $patient->medical_record_no,
            'password_credential_status' => $status,
        ]);

        return $patient->fresh(['portalUser']);
    }
}
