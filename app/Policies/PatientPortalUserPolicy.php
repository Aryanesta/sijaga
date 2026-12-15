<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Auth\Access\Response;

final class PatientPortalUserPolicy
{
    public function forcePasswordReset(User $user, User $portalUser): Response|bool
    {
        if (! $user->isSuperAdmin()) {
            return false;
        }

        if (! $portalUser->hasRole(UserRole::Patient)) {
            return Response::denyAsNotFound();
        }

        return true;
    }

    public function resolvePasswordTicket(User $user): bool
    {
        return $user->isSuperAdmin();
    }
}
