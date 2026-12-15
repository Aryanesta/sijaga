<?php

namespace App\Support\Auth;

final class SecurityQuestionCatalog
{
    /**
     * @return array<string, string>
     */
    public static function labels(): array
    {
        return [
            'maternal_grandfather' => 'Siapa nama kakek dari ibu Anda?',
            'first_meet_partner' => 'Di mana Anda pertama kali bertemu pasangan?',
            'elementary_school' => 'Apa nama sekolah dasar Anda?',
            'childhood_friend' => 'Siapa nama teman masa kecil terbaik Anda?',
            'first_pet' => 'Apa nama hewan peliharaan pertama Anda?',
            'mother_birth_city' => 'Di kota mana ibu Anda dilahirkan?',
            'favorite_teacher' => 'Siapa nama guru favorit Anda di sekolah?',
            'wedding_city' => 'Di kota mana Anda menikah (atau ingin menikah)?',
        ];
    }

    public static function label(string $key): ?string
    {
        return self::labels()[$key] ?? null;
    }

    /**
     * @return list<string>
     */
    public static function keys(): array
    {
        return array_keys(self::labels());
    }

    public static function isValidKey(string $key): bool
    {
        return array_key_exists($key, self::labels());
    }
}
