<?php

namespace App\Support\Auth;

use App\Enums\UserRole;
use App\Models\User;

final class PortalUserResolver
{
    public static function findPortalUserByLogin(string $login): ?User
    {
        $login = trim($login);

        $user = User::query()
            ->where('username', $login)
            ->orWhere('email', $login)
            ->first();

        if ($user === null) {
            return null;
        }

        if (! $user->hasRole(UserRole::Patient) && ! $user->hasRole(UserRole::Nurse)) {
            return null;
        }

        return $user;
    }
}
