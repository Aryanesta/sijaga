<?php

namespace App\Actions\Integration\Patient;

use App\Enums\PatientAdmissionStatus;
use App\Enums\PatientCarePhase;
use App\Enums\PatientStatus;
use App\Events\PatientDischarged;
use App\Exceptions\Integration\NoActivePatientAdmissionException;
use App\Models\Patient;
use App\Models\PatientAdmission;
use Illuminate\Support\Facades\DB;

final class DischargePatientAdmissionAction
{
    /**
     * Close the active admission, freeze snapshot, and mark the patient discharged.
     *
     * @throws NoActivePatientAdmissionException
     * @throws \Throwable
     */
    public function handle(Patient $patient): PatientAdmission
    {
        return DB::transaction(function () use ($patient): PatientAdmission {
            $admission = PatientAdmission::query()
                ->where('patient_id', $patient->id)
                ->where('status', PatientAdmissionStatus::Active)
                ->lockForUpdate()
                ->first();

            if ($admission === null) {
                throw new NoActivePatientAdmissionException($patient->id);
            }

            $patient->refresh();

            $admission->update([
                'status' => PatientAdmissionStatus::Closed,
                'closed_at' => now(),
                'room_bed' => $patient->room_bed,
                'diagnosis' => $patient->diagnosis,
                'procedure_type' => $patient->procedure_type,
            ]);

            $patient->update([
                'status' => PatientStatus::Discharged,
                'phase_status' => PatientCarePhase::Discharged,
            ]);

            PatientDischarged::dispatch($admission->id, $patient->id);

            return $admission->fresh();
        });
    }
}
