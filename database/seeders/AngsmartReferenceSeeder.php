<?php

namespace Database\Seeders;

use App\Enums\Angsmart\DbNursingCareStatus;
use App\Enums\Angsmart\DbShift;
use App\Models\NursingCare;
use App\Models\Patient;
use App\Models\ShiftReport;
use App\Models\User;
use Illuminate\Database\Seeder;

class AngsmartReferenceSeeder extends Seeder
{
    public function run(): void
    {
        $nurseId = User::query()->where('email', 'nurse@rumahsakit.com')->value('id');

        if ($nurseId === null) {
            return;
        }

        $demoPatient = Patient::query()->where('slug', DemoPatientRegistry::SLUG_PASIEN_1)->first();

        if ($demoPatient !== null) {
            NursingCare::query()->firstOrCreate(
                [
                    'patient_id' => $demoPatient->id,
                    'care_actions' => 'Mobilisasi dini, observasi tanda vital',
                ],
                [
                    'nurse_id' => $nurseId,
                    'shift' => DbShift::Morning,
                    'care_status' => DbNursingCareStatus::InCare,
                    'notes' => 'Pasien kooperatif',
                ],
            );

            ShiftReport::query()->firstOrCreate(
                [
                    'patient_id' => $demoPatient->id,
                    'report_content' => 'Kondisi stabil, lanjut observasi.',
                ],
                [
                    'nurse_id' => $nurseId,
                    'shift' => DbShift::Morning,
                    'previous_report_id' => null,
                    'is_locked' => true,
                    'recorded_at' => now()->subHours(4),
                ],
            );
        }
    }
}
