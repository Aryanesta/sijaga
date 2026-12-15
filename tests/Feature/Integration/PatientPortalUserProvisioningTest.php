<?php

namespace Tests\Feature\Integration;

use App\Enums\UserRole;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PatientPortalUserProvisioningTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function storing_patient_with_duplicate_medical_record_is_rejected(): void
    {
        $nurse = User::factory()->nurse()->create();

        $payload = [
            'name' => 'Tn. Duplicate A',
            'medical_record' => '990001',
            'room_bed' => 'F-01',
            'date_of_birth' => '1985-04-04',
            'gender' => 'M',
            'diagnosis' => 'A',
            'procedure' => 'B',
        ];

        $this->actingAs($nurse)->postJson(route('integration.patients.store'), $payload)->assertCreated();

        $this->actingAs($nurse)
            ->postJson(route('integration.patients.store'), [
                ...$payload,
                'name' => 'Tn. Duplicate B',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['medical_record']);

        $this->assertSame(1, Patient::query()->where('medical_record_no', '990001')->count());
    }

    #[Test]
    public function storing_patient_creates_portal_user_with_medical_record_username(): void
    {
        $nurse = User::factory()->nurse()->create();

        $this->actingAs($nurse)->postJson(route('integration.patients.store'), [
            'name' => 'Tn. Portal Test',
            'medical_record' => '880001',
            'room_bed' => 'C-01',
            'date_of_birth' => '1992-06-10',
            'gender' => 'M',
            'diagnosis' => 'Observasi',
            'procedure' => 'Tindakan ringan',
        ])->assertCreated();

        $patient = Patient::query()->where('medical_record_no', '880001')->firstOrFail();

        $this->assertDatabaseHas('users', [
            'patient_id' => $patient->id,
            'username' => '880001',
            'name' => 'Tn. Portal Test',
        ]);

        $portalUser = User::query()->where('patient_id', $patient->id)->firstOrFail();
        $this->assertTrue($portalUser->isPatient());
    }

    #[Test]
    public function patient_can_login_with_medical_record_and_default_password(): void
    {
        $nurse = User::factory()->nurse()->create();

        $this->actingAs($nurse)->postJson(route('integration.patients.store'), [
            'name' => 'Tn. Login Test',
            'medical_record' => '880002',
            'room_bed' => 'C-02',
            'date_of_birth' => '1988-01-20',
            'gender' => 'F',
            'diagnosis' => 'Demam',
            'procedure' => 'Observasi',
        ])->assertCreated();

        $this->post('/logout');

        $response = $this->post('/login', [
            'email' => '880002',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('account.password.setup', absolute: false));
        $this->assertAuthenticated();
        $this->assertSame(UserRole::Patient, auth()->user()->role);
    }

    #[Test]
    public function updating_medical_record_syncs_portal_username(): void
    {
        $nurse = User::factory()->nurse()->create();

        $this->actingAs($nurse)->postJson(route('integration.patients.store'), [
            'name' => 'Tn. Sync MR',
            'medical_record' => '880003',
            'room_bed' => 'D-01',
            'date_of_birth' => '1990-03-03',
            'gender' => 'M',
            'diagnosis' => 'A',
            'procedure' => 'B',
        ])->assertCreated();

        $patient = Patient::query()->where('medical_record_no', '880003')->firstOrFail();

        $this->actingAs($nurse)->putJson(route('integration.patients.update', $patient), [
            'name' => 'Tn. Sync MR',
            'medical_record' => '880099',
            'room_bed' => 'D-01',
            'date_of_birth' => '1990-03-03',
            'gender' => 'M',
            'diagnosis' => 'A',
            'procedure' => 'B',
        ])->assertOk();

        $this->assertDatabaseHas('users', [
            'patient_id' => $patient->id,
            'username' => '880099',
            'email' => 'mr-880099@patient.local',
        ]);
    }
}
