<?php

namespace App\Actions\Integration\Patient;

use App\Enums\PatientAdmissionStatus;
use App\Enums\PatientCarePhase;
use App\Enums\PatientStatus;
use App\Enums\Surgicare\GuideType;
use App\Exceptions\Integration\PatientAlreadyHasActiveAdmissionException;
use App\Models\Patient;
use App\Models\PatientAdmission;
use Illuminate\Support\Facades\DB;

final class ReadmitPatientAction
{
    /**
     * Open a new active admission for an existing patient (re-admission).
     *
     * @throws PatientAlreadyHasActiveAdmissionException when an active admission already exists
     * @throws \Throwable
     */
    public function handle(Patient $patient): PatientAdmission
    {
        return DB::transaction(function () use ($patient): PatientAdmission {
            $hasActive = PatientAdmission::query()
                ->where('patient_id', $patient->id)
                ->where('status', PatientAdmissionStatus::Active)
                ->lockForUpdate()
                ->exists();

            if ($hasActive) {
                throw new PatientAlreadyHasActiveAdmissionException($patient->id);
            }

            $patient->refresh();

            $patient->update([
                'status' => PatientStatus::InPatient,
                'phase_status' => PatientCarePhase::InpatientCare,
            ]);

            $admission = PatientAdmission::query()->create([
                'patient_id' => $patient->id,
                'status' => PatientAdmissionStatus::Active,
                'admitted_at' => now(),
                'room_bed' => $patient->room_bed,
                'diagnosis' => $patient->diagnosis,
                'procedure_type' => $patient->procedure_type,
            ]);

            foreach ([GuideType::PreOp, GuideType::PostOp, GuideType::Family] as $guideType) {
                $patient->guideLogs()->create([
                    'patient_admission_id' => $admission->id,
                    'guide_type' => $guideType->value,
                    'checklist_status' => 'NOT_STARTED',
                ]);
            }

            return $admission;
        });
    }
}
