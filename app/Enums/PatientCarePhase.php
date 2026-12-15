<?php

namespace App\Enums;

enum PatientCarePhase: string
{
    case InpatientCare = 'INPATIENT_CARE';
    case Discharged = 'DISCHARGED';

    public function label(): string
    {
        return match ($this) {
            self::InpatientCare => 'Dalam Keperawatan',
            self::Discharged => 'Dipulangkan',
        };
    }
}
