<?php

namespace Tests\Feature\Angsmart;

use App\Enums\Angsmart\DbNursingCareStatus;
use App\Enums\Angsmart\DbShift;
use App\Enums\Angsmart\NursingCareStatus;
use App\Models\NursingCare;
use App\Models\Patient;
use App\Models\User;
use App\Support\Angsmart\AngsmartPatientRepository;
use App\Support\Angsmart\NursingCareRepository;
use Database\Seeders\AngsmartAnsafePatientSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AngsmartPatientCareStatusFromActionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_with_all_completed_actions_has_tindakan_selesai_status(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $nurse = User::factory()->nurse()->create();
        $patient = $this->preparePatient('test-pasien-1', $nurse);

        foreach (['Observasi TTV', 'Mobilisasi dini'] as $action) {
            NursingCare::query()->create([
                'patient_id' => $patient->id,
                'patient_admission_id' => $patient->activeAdmission?->id,
                'nurse_id' => $nurse->id,
                'care_actions' => $action,
                'shift' => DbShift::Morning,
                'care_status' => DbNursingCareStatus::Completed,
            ]);
        }

        $status = app(NursingCareRepository::class)->patientCareStatus($patient->fresh(['activeAdmission', 'nursingCares']));

        $this->assertSame(NursingCareStatus::TindakanSelesai, $status);
        $this->assertSame('selesai', $this->patientRow('test-pasien-1')['care_status']);
    }

    public function test_patient_with_all_belum_actions_has_menunggu_tindakan_status(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $nurse = User::factory()->nurse()->create();
        $patient = $this->preparePatient('test-pasien-1', $nurse);

        NursingCare::query()->create([
            'patient_id' => $patient->id,
            'patient_admission_id' => $patient->activeAdmission?->id,
            'nurse_id' => $nurse->id,
            'care_actions' => 'Edukasi diet',
            'shift' => DbShift::Morning,
            'care_status' => DbNursingCareStatus::AwaitingAction,
        ]);

        $status = app(NursingCareRepository::class)->patientCareStatus($patient->fresh(['activeAdmission', 'nursingCares']));

        $this->assertSame(NursingCareStatus::MenungguTindakan, $status);
    }

    public function test_patient_without_actions_has_menunggu_tindakan_status(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $nurse = User::factory()->nurse()->create();
        $patient = $this->preparePatient('test-pasien-1', $nurse);

        $status = app(NursingCareRepository::class)->patientCareStatus($patient->fresh(['activeAdmission', 'nursingCares']));

        $this->assertSame(NursingCareStatus::MenungguTindakan, $status);
        $this->assertSame('menunggu_tindakan', $this->patientRow('test-pasien-1')['care_status']);
    }

    public function test_mixed_action_progress_yields_dalam_asuhan_status(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $nurse = User::factory()->nurse()->create();
        $patient = $this->preparePatient('test-pasien-1', $nurse);

        NursingCare::query()->create([
            'patient_id' => $patient->id,
            'patient_admission_id' => $patient->activeAdmission?->id,
            'nurse_id' => $nurse->id,
            'care_actions' => 'Observasi TTV',
            'shift' => DbShift::Morning,
            'care_status' => DbNursingCareStatus::Completed,
        ]);

        NursingCare::query()->create([
            'patient_id' => $patient->id,
            'patient_admission_id' => $patient->activeAdmission?->id,
            'nurse_id' => $nurse->id,
            'care_actions' => 'Mobilisasi dini',
            'shift' => DbShift::Morning,
            'care_status' => DbNursingCareStatus::AwaitingAction,
        ]);

        $status = app(NursingCareRepository::class)->patientCareStatus($patient->fresh(['activeAdmission', 'nursingCares']));

        $this->assertSame(NursingCareStatus::DalamAsuhan, $status);
        $this->assertSame('dalam_asuhan', $this->patientRow('test-pasien-1')['care_status']);
    }

    public function test_in_care_action_maps_to_dalam_asuhan_patient_status_when_mixed_with_completed(): void
    {
        $this->seed(AngsmartAnsafePatientSeeder::class);

        $nurse = User::factory()->nurse()->create();
        $patient = $this->preparePatient('test-pasien-1', $nurse);

        NursingCare::query()->create([
            'patient_id' => $patient->id,
            'patient_admission_id' => $patient->activeAdmission?->id,
            'nurse_id' => $nurse->id,
            'care_actions' => 'Observasi TTV',
            'shift' => DbShift::Morning,
            'care_status' => DbNursingCareStatus::Completed,
        ]);

        NursingCare::query()->create([
            'patient_id' => $patient->id,
            'patient_admission_id' => $patient->activeAdmission?->id,
            'nurse_id' => $nurse->id,
            'care_actions' => 'Kebersihan diri',
            'shift' => DbShift::Morning,
            'care_status' => DbNursingCareStatus::InCare,
        ]);

        $status = app(NursingCareRepository::class)->patientCareStatus($patient->fresh(['activeAdmission', 'nursingCares']));

        $this->assertSame(NursingCareStatus::DalamAsuhan, $status);
    }

    /**
     * @return array<string, mixed>
     */
    private function patientRow(string $slug): array
    {
        $row = collect(app(AngsmartPatientRepository::class)->patientsForFrontend())
            ->firstWhere('slug', $slug);

        $this->assertNotNull($row);

        return $row;
    }

    private function preparePatient(string $slug, User $nurse): Patient
    {
        $patient = Patient::query()->where('slug', $slug)->firstOrFail();
        $patient->load('activeAdmission');

        NursingCare::query()->where('patient_id', $patient->id)->delete();

        return $patient;
    }
}
