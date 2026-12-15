<?php

namespace App\Support;

use App\Enums\UserRole;
use App\Models\User;

final class ApplicationLauncher
{
    /**
     * @return list<array{key: string, label: string, route: string, icon: string, variant: 'primary'|'surface'|'muted'}>
     */
    public static function applicationsForUser(?User $user): array
    {
        if ($user !== null && $user->role instanceof UserRole && $user->role === UserRole::Patient) {
            return [
                [
                    'key' => 'surgicare',
                    'label' => 'Surgicare',
                    'route' => 'apps.surgicare.patient.index',
                    'icon' => 'surgicare',
                    'variant' => 'primary',
                ],
                [
                    'key' => 'ansafe',
                    'label' => 'ANSafe',
                    'route' => 'apps.ansafe.patient.index',
                    'icon' => 'ansafe',
                    'variant' => 'surface',
                ],
            ];
        }

        return self::filterApplicationsForUser(self::applications(), $user);
    }

    /**
     * Registered hospital applications shown on the post-login launcher.
     *
     * @return list<array{key: string, label: string, route: string, icon: string, variant: 'primary'|'surface'|'muted'}>
     */
    public static function applications(): array
    {
        return [
            [
                'key' => 'surgicare',
                'label' => 'Surgicare',
                'route' => 'apps.surgicare.index',
                'icon' => 'surgicare',
                'variant' => 'primary',
            ],
            [
                'key' => 'angsmart',
                'label' => 'Angsmart',
                'route' => 'apps.angsmart.index',
                'icon' => 'angsmart',
                'variant' => 'muted',
            ],
            [
                'key' => 'ansafe',
                'label' => 'ANSafe',
                'route' => 'apps.ansafe.index',
                'icon' => 'ansafe',
                'variant' => 'surface',
            ],
            [
                'key' => 'patient-management',
                'label' => 'Manajemen Data Pasien',
                'route' => 'integration.patients.index',
                'icon' => 'patients',
                'variant' => 'surface',
            ],
            [
                'key' => 'nurse-management',
                'label' => 'Manajemen Data Perawat',
                'route' => 'integration.nurses.index',
                'icon' => 'nurses',
                'variant' => 'surface',
            ],
        ];
    }

    /**
     * @param  list<array{key: string, label: string, route: string, icon: string, variant: 'primary'|'surface'|'muted'}>  $applications
     * @return list<array{key: string, label: string, route: string, icon: string, variant: 'primary'|'surface'|'muted'}>
     */
    private static function filterApplicationsForUser(array $applications, ?User $user): array
    {
        if ($user !== null && $user->isSuperAdmin()) {
            return $applications;
        }

        return array_values(array_filter(
            $applications,
            static fn (array $application): bool => $application['key'] !== 'nurse-management',
        ));
    }
}
