<?php

namespace Tests\Feature\Integration;

use App\Enums\PatientAdmissionStatus;
use App\Enums\PatientCarePhase;
use App\Enums\PatientStatus;
use App\Models\Patient;
use App\Models\PatientAdmission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PatientManagementAdmissionFlowTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function nurse_can_create_discharge_and_readmit_patient_via_api(): void
    {
        $nurse = User::factory()->nurse()->create();

        $create = $this->actingAs($nurse)->postJson(route('integration.patients.store'), [
            'name' => 'Tn. Baru Test',
            'medical_record' => '555001',
            'room_bed' => 'A-01',
            'date_of_birth' => '1990-01-15',
            'gender' => 'M',
            'diagnosis' => 'Demam',
            'procedure' => 'Observasi',
        ]);

        $create->assertCreated();

        $patient = Patient::query()->where('medical_record_no', '555001')->firstOrFail();
        $this->assertSame(PatientStatus::InPatient, $patient->status);
        $this->assertDatabaseHas('patient_admissions', [
            'patient_id' => $patient->id,
            'status' => PatientAdmissionStatus::Active->value,
        ]);

        $this->actingAs($nurse)
            ->postJson(route('integration.patients.discharge', $patient))
            ->assertNoContent();

        $patient->refresh();
        $this->assertSame(PatientStatus::Discharged, $patient->status);

        $active = $this->actingAs($nurse)->getJson(route('integration.patients.data.active'));
        $active->assertOk();
        $this->assertCount(0, $active->json('data'));

        $history = $this->actingAs($nurse)->getJson(route('integration.patients.data.history'));
        $history->assertOk();
        $this->assertCount(1, $history->json());

        $this->actingAs($nurse)
            ->postJson(route('integration.patients.readmit', $patient))
            ->assertCreated();

        $patient->refresh();
        $this->assertSame(PatientStatus::InPatient, $patient->status);
        $this->assertSame(2, PatientAdmission::query()->where('patient_id', $patient->id)->count());
        $this->assertSame(
            1,
            PatientAdmission::query()
                ->where('patient_id', $patient->id)
                ->where('status', PatientAdmissionStatus::Active)
                ->count(),
        );
    }

    #[Test]
    public function active_and_closed_admission_lists_are_exclusive(): void
    {
        $nurse = User::factory()->nurse()->create();
        $activePatient = Patient::factory()->create(['created_by' => $nurse->id]);
        $dischargedPatient = Patient::factory()->create([
            'created_by' => $nurse->id,
            'status' => PatientStatus::Discharged,
            'phase_status' => PatientCarePhase::Discharged,
        ]);

        PatientAdmission::query()
            ->where('patient_id', $dischargedPatient->id)
            ->update([
                'status' => PatientAdmissionStatus::Closed,
                'closed_at' => now(),
            ]);

        $activeIds = collect(
            $this->actingAs($nurse)->getJson(route('integration.patients.data.active'))->json('data'),
        )->pluck('slug');

        $historySlugs = collect(
            $this->actingAs($nurse)->getJson(route('integration.patients.data.history'))->json(),
        )->pluck('patient_slug');

        $this->assertTrue($activeIds->contains($activePatient->slug));
        $this->assertFalse($activeIds->contains($dischargedPatient->slug));
        $this->assertTrue($historySlugs->contains($dischargedPatient->slug));
        $this->assertFalse($historySlugs->contains($activePatient->slug));
    }
}
