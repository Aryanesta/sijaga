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

class PatientPasswordCredentialTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_can_force_password_reset_on_active_patient_portal_user(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        $patient = $this->createInpatientWithPortalUser(PasswordCredentialStatus::Active);

        $this->actingAs($superadmin)
            ->postJson(route('integration.patients.portal-user.force-password-reset', $patient))
            ->assertOk()
            ->assertJsonFragment(['password_credential_label' => 'Wajib ganti']);

        $this->assertSame(
            PasswordCredentialStatus::MustReset,
            $patient->portalUser->fresh()->password_credential_status,
        );
    }

    public function test_new_integration_patient_portal_user_has_pending_setup_status(): void
    {
        $nurse = User::factory()->nurse()->create();

        $this->actingAs($nurse)->postJson(route('integration.patients.store'), [
            'name' => 'Tn. Kredensial',
            'medical_record' => '880020',
            'room_bed' => 'G-01',
            'date_of_birth' => '1991-02-02',
            'gender' => 'F',
            'diagnosis' => 'Observasi',
            'procedure' => 'Tindakan',
        ])->assertCreated();

        $portalUser = User::query()->where('username', '880020')->firstOrFail();
        $this->assertSame(PasswordCredentialStatus::PendingSetup, $portalUser->password_credential_status);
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
