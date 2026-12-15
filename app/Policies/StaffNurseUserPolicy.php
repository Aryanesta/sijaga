<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Auth\Access\Response;

final class StaffNurseUserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    public function update(User $user, User $staffUser): Response|bool
    {
        if (! $user->isSuperAdmin()) {
            return false;
        }

        if (! $staffUser->hasRole(UserRole::Nurse)) {
            return Response::denyAsNotFound();
        }

        return true;
    }

    public function delete(User $user, User $staffUser): Response|bool
    {
        if (! $user->isSuperAdmin()) {
            return false;
        }

        if (! $staffUser->hasRole(UserRole::Nurse)) {
            return Response::denyAsNotFound();
        }

        return true;
    }

    public function forcePasswordReset(User $user, User $staffUser): Response|bool
    {
        if (! $user->isSuperAdmin()) {
            return false;
        }

        if (! $staffUser->hasRole(UserRole::Nurse)) {
            return Response::denyAsNotFound();
        }

        return true;
    }

    public function resolvePasswordTicket(User $user): bool
    {
        return $user->isSuperAdmin();
    }
}
