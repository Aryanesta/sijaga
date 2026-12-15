<?php

namespace App\Actions\Auth;

use App\Enums\PasswordCredentialStatus;
use App\Models\User;
use Illuminate\Validation\ValidationException;

final class FlagPortalUserMustResetPasswordAction
{
    public function handle(User $user): User
    {
        if ($user->password_credential_status !== PasswordCredentialStatus::Active) {
            throw ValidationException::withMessages([
                'user' => ['Reset kata sandi hanya dapat diminta untuk akun dengan status Aktif.'],
            ]);
        }

        $user->update([
            'password_credential_status' => PasswordCredentialStatus::MustReset,
        ]);

        return $user->refresh();
    }
}
