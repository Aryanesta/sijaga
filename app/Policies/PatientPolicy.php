<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Patient;
use App\Models\User;

final class PatientPolicy
{
    public function create(User $user): bool
    {
        return $this->isStaff($user);
    }

    public function update(User $user, Patient $patient): bool
    {
        return $this->isStaff($user);
    }

    public function discharge(User $user, Patient $patient): bool
    {
        return $this->isStaff($user);
    }

    public function readmit(User $user, Patient $patient): bool
    {
        return $this->isStaff($user);
    }

    private function isStaff(User $user): bool
    {
        return $user->hasRole(UserRole::Nurse)
            || $user->hasRole(UserRole::Doctor)
            || $user->hasRole(UserRole::Admin)
            || $user->isSuperAdmin();
    }
}
