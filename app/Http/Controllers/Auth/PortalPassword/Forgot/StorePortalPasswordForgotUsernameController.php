<?php

namespace App\Http\Controllers\Auth\PortalPassword\Forgot;

use App\Enums\PasswordCredentialStatus;
use App\Http\Controllers\Controller;
use App\Support\Auth\PortalUserResolver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

final class StorePortalPasswordForgotUsernameController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:191'],
        ]);

        $key = 'portal-forgot:'.sha1($request->ip().'|'.$validated['username']);

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'username' => ['Terlalu banyak percobaan. Coba lagi nanti.'],
            ]);
        }

        RateLimiter::hit($key, 60);

        $user = PortalUserResolver::findPortalUserByLogin($validated['username']);

        if ($user === null) {
            throw ValidationException::withMessages([
                'username' => ['Data tidak ditemukan atau tidak valid.'],
            ]);
        }

        $request->session()->put('portal_forgot_user_id', $user->id);

        if ($user->password_credential_status === PasswordCredentialStatus::PendingSetup
            || $user->securityAnswers()->count() < 3) {
            return redirect()->route('portal.password.forgot.support');
        }

        return redirect()->route('portal.password.forgot.questions');
    }
}
