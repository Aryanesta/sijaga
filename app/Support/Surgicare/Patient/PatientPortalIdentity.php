<?php

namespace App\Support\Surgicare\Patient;

use App\Enums\UserRole;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

final class PatientPortalIdentity
{
    public static function patientForUser(?User $user = null): Patient
    {
        $user ??= Auth::user();

        if ($user === null || ! ($user->role instanceof UserRole) || $user->role !== UserRole::Patient) {
            abort(403);
        }

        $patient = $user->patient;

        if ($patient === null) {
            abort(403);
        }

        return $patient;
    }
}
