<?php

namespace App\Http\Controllers\Auth\PortalPassword\Forgot;

use App\Enums\PasswordCredentialStatus;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

final class StorePortalPasswordForgotResetController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $userId = $request->session()->get('portal_forgot_verified_user_id');

        if (! is_numeric($userId)) {
            return redirect()->route('portal.password.forgot');
        }

        $user = User::query()->find((int) $userId);

        if ($user === null) {
            return redirect()->route('portal.password.forgot');
        }

        $validated = $request->validate([
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $user->update([
            'password' => $validated['password'],
            'password_credential_status' => PasswordCredentialStatus::Active,
        ]);

        $request->session()->forget(['portal_forgot_user_id', 'portal_forgot_verified_user_id']);

        return redirect()->route('login')->with('status', 'Kata sandi berhasil diperbarui. Silakan masuk.');
    }
}
