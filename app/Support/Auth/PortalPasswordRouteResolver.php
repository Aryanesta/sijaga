<?php

namespace App\Support\Auth;

use App\Models\User;

final class PortalPasswordRouteResolver
{
    public static function intendedAfterLogin(User $user): string
    {
        if ($user->requiresPasswordSetup()) {
            return route('account.password.setup', absolute: false);
        }

        if ($user->requiresPasswordReset()) {
            return route('account.password.required', absolute: false);
        }

        return route('dashboard', absolute: false);
    }
}
