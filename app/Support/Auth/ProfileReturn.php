<?php

namespace App\Support\Auth;

use Illuminate\Http\Request;

final class ProfileReturn
{
    private const string SESSION_URL = 'profile_return.url';

    private const string SESSION_LABEL = 'profile_return.label';

    private static bool $rememberedThisRequest = false;

    public static function beginRequest(): void
    {
        self::$rememberedThisRequest = false;
    }

    public static function rememberedThisRequest(): bool
    {
        return self::$rememberedThisRequest;
    }

    /**
     * @return array{url: string, label: string}
     */
    public static function resolve(): array
    {
        $url = session(self::SESSION_URL);
        $label = session(self::SESSION_LABEL);

        if (is_string($url) && $url !== '' && is_string($label) && $label !== '') {
            return [
                'url' => $url,
                'label' => $label,
            ];
        }

        return [
            'url' => route('dashboard'),
            'label' => 'Dashboard',
        ];
    }

    public static function remember(string $url, string $label): void
    {
        session([
            self::SESSION_URL => $url,
            self::SESSION_LABEL => $label,
        ]);

        self::$rememberedThisRequest = true;
    }

    public static function isRememberable(Request $request): bool
    {
        if (! $request->isMethod('GET')) {
            return false;
        }

        if ($request->user() === null) {
            return false;
        }

        if ($request->routeIs('profile.*')) {
            return false;
        }

        if ($request->routeIs('logout')) {
            return false;
        }

        if ($request->is('livewire/*')) {
            return false;
        }

        if ($request->expectsJson()) {
            return false;
        }

        return true;
    }

    public static function labelForRoute(?string $routeName): string
    {
        if ($routeName === null || $routeName === '') {
            return 'Dashboard';
        }

        return match (true) {
            $routeName === 'dashboard' => 'Dashboard',
            str_starts_with($routeName, 'apps.surgicare.patient.') => 'Surgicare',
            str_starts_with($routeName, 'apps.surgicare.') => 'Surgicare',
            str_starts_with($routeName, 'apps.angsmart.') => 'Angsmart',
            str_starts_with($routeName, 'apps.ansafe.patient.') => 'ANSafe',
            str_starts_with($routeName, 'apps.ansafe.') => 'ANSafe',
            str_starts_with($routeName, 'integration.patients.') => 'Manajemen Data Pasien',
            str_starts_with($routeName, 'integration.nurses.') => 'Manajemen Data Perawat',
            default => 'Dashboard',
        };
    }
}
