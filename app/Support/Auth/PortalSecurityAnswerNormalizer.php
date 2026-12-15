<?php

namespace App\Support\Auth;

use Illuminate\Support\Str;

final class PortalSecurityAnswerNormalizer
{
    public static function normalize(string $answer): string
    {
        return Str::lower(trim($answer));
    }
}
