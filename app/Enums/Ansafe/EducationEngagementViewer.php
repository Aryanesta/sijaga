<?php

namespace App\Enums\Ansafe;

enum EducationEngagementViewer: string
{
    case Patient = 'PATIENT';
    case Family = 'FAMILY';

    public static function fromFrontend(string $value): self
    {
        return match ($value) {
            'pasien' => self::Patient,
            'keluarga' => self::Family,
            default => self::Patient,
        };
    }

    public function toFrontendId(): string
    {
        return match ($this) {
            self::Patient => 'pasien',
            self::Family => 'keluarga',
        };
    }

    public function displayLabel(): string
    {
        return match ($this) {
            self::Patient => 'Pasien',
            self::Family => 'Keluarga',
        };
    }
}
