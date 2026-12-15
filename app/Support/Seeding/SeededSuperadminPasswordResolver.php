<?php

namespace App\Support\Seeding;

final class SeededSuperadminPasswordResolver
{
    public static function resolve(?string $raw, bool $allowLocalFallback): ?string
    {
        $raw = $raw ?? '';

        if ($raw !== '') {
            return $raw;
        }

        if ($allowLocalFallback) {
            return 'password';
        }

        return null;
    }
}
