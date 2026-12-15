<?php

namespace App\Support\Auth;

use App\Enums\UserRole;
use App\Models\User;

final class UserProfileDisplay
{
    /**
     * @return list<array{label: string, value: string}>
     */
    public static function rows(User $user): array
    {
        if ($user->isPatient()) {
            return self::patientRows($user);
        }

        return self::staffRows($user);
    }

    /**
     * @return list<array{label: string, value: string}>
     */
    private static function staffRows(User $user): array
    {
        $roleLabel = $user->role instanceof UserRole
            ? $user->role->label()
            : ucfirst((string) $user->role);

        $employeeId = filled($user->license_number)
            ? $user->license_number
            : (filled($user->username) ? $user->username : (string) $user->id);

        $workUnit = filled($user->work_unit) ? $user->work_unit : $roleLabel;

        return [
            ['label' => 'NIP / ID Pegawai', 'value' => $employeeId],
            ['label' => 'Email', 'value' => $user->email],
            ['label' => 'Jabatan / Ruangan', 'value' => $workUnit],
        ];
    }

    /**
     * @return list<array{label: string, value: string}>
     */
    private static function patientRows(User $user): array
    {
        $user->loadMissing('patient');

        $medicalRecord = filled($user->username)
            ? $user->username
            : (string) ($user->patient?->medical_record_no ?? '—');

        $rows = [
            ['label' => 'No. RM', 'value' => $medicalRecord],
            ['label' => 'Email', 'value' => $user->email],
        ];

        $roomBed = $user->patient?->room_bed;

        if (filled($roomBed)) {
            $rows[] = ['label' => 'Kamar / Bed', 'value' => (string) $roomBed];
        }

        return $rows;
    }
}
