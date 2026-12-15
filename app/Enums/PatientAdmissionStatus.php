<?php

namespace App\Enums;

enum PatientAdmissionStatus: string
{
    case Active = 'active';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Aktif',
            self::Closed => 'Episode ditutup',
        };
    }
}
