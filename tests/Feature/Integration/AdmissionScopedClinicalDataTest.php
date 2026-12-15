<?php

namespace Tests\Feature\Integration;

use App\Actions\Integration\Patient\DischargePatientAdmissionAction;
use App\Actions\Integration\Patient\ReadmitPatientAction;
use App\Enums\Angsmart\DbShift;
use App\Models\Patient;
use App\Models\ShiftReport;
use App\Models\User;
use App\Support\Angsmart\NursingCareRepository;
use App\Support\Angsmart\ShiftReportRepository;
use Database\Seeders\AngsmartAnsafePatientSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AdmissionScopedClinicalDataTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function clinical_writes_attach_to_active_admission(): void
    {
        $this->seed([AngsmartAnsafePatientSeeder::class]);

        $nurse = User::factory()->nurse()->create();
        $patient = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();
        $patient->load('activeAdmission');
        $admissionId = $patient->activeAdmission?->id;
        $this->assertNotNull($admissionId);

        app(NursingCareRepository::class)->store($patient, $nurse, [
            'care_actions' => 'Observasi TTV',
            'shift' => 'pagi',
            'status' => 'dalam_asuhan',
            'notes' => null,
        ]);

        app(ShiftReportRepository::class)->storeLocked(
            $patient,
            $nurse,
            'Laporan shift uji.',
            'pagi',
            'Ns. A',
            'Ns. B',
        );

        $this->assertDatabaseHas('nursing_cares', [
            'patient_id' => $patient->id,
            'patient_admission_id' => $admissionId,
        ]);
        $this->assertDatabaseHas('shift_reports', [
            'patient_id' => $patient->id,
            'patient_admission_id' => $admissionId,
        ]);
    }

    #[Test]
    public function readmission_isolates_shift_reports_for_current_episode_queries(): void
    {
        $this->seed([AngsmartAnsafePatientSeeder::class]);

        $nurse = User::factory()->nurse()->create();
        $patient = Patient::query()->where('slug', 'test-pasien-1')->firstOrFail();
        $firstAdmissionId = $patient->activeAdmission?->id;
        $this->assertNotNull($firstAdmissionId);

        ShiftReport::query()->create([
            'patient_id' => $patient->id,
            'patient_admission_id' => $firstAdmissionId,
            'nurse_id' => $nurse->id,
            'shift' => DbShift::Morning,
            'report_content' => 'Episode lama',
            'is_locked' => true,
            'recorded_at' => now()->subDay(),
        ]);

        app(DischargePatientAdmissionAction::class)->handle($patient);
        app(ReadmitPatientAction::class)->handle($patient);
        $patient->refresh()->load('activeAdmission');

        $secondAdmissionId = $patient->activeAdmission?->id;
        $this->assertNotNull($secondAdmissionId);
        $this->assertNotSame($firstAdmissionId, $secondAdmissionId);

        $history = app(ShiftReportRepository::class)->handoverHistory();
        $contents = array_column($history, 'report_full');
        $this->assertNotContains('Episode lama', $contents);
    }
}
