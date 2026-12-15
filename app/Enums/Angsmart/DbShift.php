<?php

namespace App\Enums\Angsmart;

enum DbShift: string
{
    case Morning = 'MORNING';
    case Afternoon = 'AFTERNOON';
    case Night = 'NIGHT';

    public static function fromFrontend(string $shift): self
    {
        return match ($shift) {
            'pagi' => self::Morning,
            'siang' => self::Afternoon,
            'malam' => self::Night,
            default => self::Morning,
        };
    }

    public function toFrontend(): string
    {
        return match ($this) {
            self::Morning => 'pagi',
            self::Afternoon => 'siang',
            self::Night => 'malam',
        };
    }
}
