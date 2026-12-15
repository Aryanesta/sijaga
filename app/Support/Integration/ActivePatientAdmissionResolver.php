<?php

namespace App\Support\Integration;

use App\Enums\PatientAdmissionStatus;
use App\Exceptions\Integration\ClosedPatientAdmissionException;
use App\Exceptions\Integration\NoActivePatientAdmissionException;
use App\Models\Patient;
use App\Models\PatientAdmission;

final class ActivePatientAdmissionResolver
{
    /**
     * Resolve the active admission row for a patient.
     *
     * @throws NoActivePatientAdmissionException
     */
    public function resolveForPatient(Patient $patient): PatientAdmission
    {
        $admission = PatientAdmission::query()
            ->where('patient_id', $patient->id)
            ->where('status', PatientAdmissionStatus::Active)
            ->first();

        if ($admission === null) {
            throw new NoActivePatientAdmissionException($patient->id);
        }

        return $admission;
    }

    /**
     * Resolve the active admission primary key for a patient.
     *
     * @throws NoActivePatientAdmissionException
     */
    public function resolveIdForPatient(int $patientId): int
    {
        $admissionId = PatientAdmission::query()
            ->where('patient_id', $patientId)
            ->where('status', PatientAdmissionStatus::Active)
            ->value('id');

        if ($admissionId === null) {
            throw new NoActivePatientAdmissionException($patientId);
        }

        return (int) $admissionId;
    }

    /**
     * Ensure the given admission is active before a write operation.
     *
     * @throws ClosedPatientAdmissionException
     */
    public function ensureAdmissionAcceptsWrites(PatientAdmission $admission): void
    {
        if ($admission->status !== PatientAdmissionStatus::Active) {
            throw new ClosedPatientAdmissionException($admission->id);
        }
    }
}
