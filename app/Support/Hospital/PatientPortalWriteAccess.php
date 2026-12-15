<?php

namespace App\Support\Hospital;

use App\Enums\PatientAdmissionStatus;
use App\Enums\PatientStatus;
use App\Models\Patient;
use App\Models\PatientAdmission;

final class PatientPortalWriteAccess
{
    public static function canWrite(Patient $patient): bool
    {
        if ($patient->status === PatientStatus::Discharged) {
            return false;
        }

        return PatientAdmission::query()
            ->where('patient_id', $patient->id)
            ->where('status', PatientAdmissionStatus::Active)
            ->exists();
    }

    public static function readOnlyMessage(): string
    {
        return 'Checklist tidak dapat diubah saat ini (misalnya periode rawat sudah ditutup atau Anda sudah dipulangkan). Anda tetap dapat membaca materi.';
    }
}
