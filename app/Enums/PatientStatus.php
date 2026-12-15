<?php

namespace App\Enums;

enum PatientStatus: string
{
    case InPatient = 'in_patient';
    case Discharged = 'discharged';

    public function label(): string
    {
        return match ($this) {
            self::InPatient => 'Dalam perawatan',
            self::Discharged => 'Dipulangkan',
        };
    }
}
