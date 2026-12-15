<?php

namespace Tests\Feature\Surgicare;

use App\Enums\PatientCarePhase;
use App\Models\Patient;
use App\Models\User;
use App\Support\Surgicare\SurgicarePatientListRepository;
use Database\Seeders\SurgicarePatientPortalContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SurgicarePatientListTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SurgicarePatientPortalContentSeeder::class);
    }

    public function test_repository_returns_patient_rows_from_database(): void
    {
        $nurse = User::factory()->nurse()->create();
        Patient::factory()->create([
            'created_by' => $nurse->id,
            'name' => 'Pasien List Test',
            'medical_record_no' => '999888',
        ]);

        $rows = app(SurgicarePatientListRepository::class)->forFrontend();

        $this->assertCount(1, $rows);
        $this->assertSame('Pasien List Test', $rows[0]['name']);
        $this->assertSame('999888', $rows[0]['medical_record']);
    }

    public function test_repository_includes_room_bed_label_for_slash_format(): void
    {
        $nurse = User::factory()->nurse()->create();
        Patient::factory()->create([
            'created_by' => $nurse->id,
            'room_bed' => '104/2',
        ]);

        $rows = app(SurgicarePatientListRepository::class)->forFrontend();

        $this->assertSame('104', $rows[0]['room']);
        $this->assertSame('2', $rows[0]['bed']);
        $this->assertSame('104 / 2', $rows[0]['room_bed']);
    }

    public function test_inpatient_care_patient_exposes_care_phase_labels(): void
    {
        $nurse = User::factory()->nurse()->create();
        Patient::factory()->create([
            'created_by' => $nurse->id,
            'phase_status' => PatientCarePhase::InpatientCare,
        ]);

        $rows = app(SurgicarePatientListRepository::class)->forFrontend();

        $this->assertSame('INPATIENT_CARE', $rows[0]['care_phase']);
        $this->assertSame('Dalam Keperawatan', $rows[0]['care_phase_label']);
        $this->assertArrayNotHasKey('phase', $rows[0]);
        $this->assertArrayNotHasKey('checklist_segment', $rows[0]);
    }

    public function test_discharged_patients_are_excluded_from_repository_list(): void
    {
        $nurse = User::factory()->nurse()->create();
        Patient::factory()->create([
            'created_by' => $nurse->id,
            'name' => 'Pasien Aktif',
            'phase_status' => PatientCarePhase::InpatientCare,
        ]);
        Patient::factory()->discharged()->create([
            'created_by' => $nurse->id,
            'name' => 'Pasien Pulang',
        ]);

        $rows = app(SurgicarePatientListRepository::class)->forFrontend();

        $this->assertCount(1, $rows);
        $this->assertSame('Pasien Aktif', $rows[0]['name']);
    }

    public function test_nurse_sees_patients_from_database_on_list(): void
    {
        $nurse = User::factory()->nurse()->create();
        Patient::factory()->create([
            'created_by' => $nurse->id,
            'name' => 'Pasien List Test',
            'medical_record_no' => '999888',
        ]);

        $this->actingAs($nurse)
            ->get(route('apps.surgicare.patients.index'))
            ->assertOk()
            ->assertSee('Pasien List Test')
            ->assertSee('999888');
    }

    public function test_patient_cannot_access_surgicare_patient_list(): void
    {
        $nurse = User::factory()->nurse()->create();
        $patient = Patient::factory()->create(['created_by' => $nurse->id]);
        $patientUser = User::factory()->patient()->forPatient($patient)->create();

        $this->actingAs($patientUser)
            ->get(route('apps.surgicare.patients.index'))
            ->assertForbidden();
    }
}
