<?php

namespace App\Actions\Auth;

use App\Enums\PasswordCredentialStatus;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

final class CompleteRequiredPasswordResetAction
{
    /**
     * @param  array<string, string>|null  $answersByQuestionKey
     */
    public function handle(
        User $user,
        string $newPassword,
        ?string $currentPassword = null,
        ?array $answersByQuestionKey = null,
    ): void {
        if (! $user->requiresPasswordReset()) {
            throw ValidationException::withMessages([
                'password' => ['Akun ini tidak dalam status wajib ganti kata sandi.'],
            ]);
        }

        $verified = false;

        if ($currentPassword !== null && $currentPassword !== '') {
            $verified = Hash::check($currentPassword, $user->password);
        } elseif ($answersByQuestionKey !== null) {
            $verified = app(VerifyPortalSecurityAnswersAction::class)->handle($user, $answersByQuestionKey);
        }

        if (! $verified) {
            throw ValidationException::withMessages([
                'current_password' => ['Verifikasi gagal. Periksa kata sandi atau jawaban pertanyaan keamanan.'],
            ]);
        }

        $user->update([
            'password' => $newPassword,
            'password_credential_status' => PasswordCredentialStatus::Active,
        ]);
    }
}
