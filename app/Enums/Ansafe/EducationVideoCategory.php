<?php

namespace App\Enums\Ansafe;

enum EducationVideoCategory: string
{
    case Patient = 'PATIENT';
    case Family = 'FAMILY';
    case SafetyTips = 'SAFETY_TIPS';

    public function frontendId(): string
    {
        return match ($this) {
            self::Patient => 'pasien',
            self::Family => 'keluarga',
            self::SafetyTips => 'tips',
        };
    }

    public static function fromFrontendId(string $id): self
    {
        return match ($id) {
            'pasien' => self::Patient,
            'keluarga' => self::Family,
            'tips' => self::SafetyTips,
            default => self::Patient,
        };
    }
}
