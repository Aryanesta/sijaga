<?php

namespace App\Http\Controllers\Auth\PortalPassword\Forgot;

use App\Actions\Auth\VerifyPortalSecurityAnswersAction;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

final class StorePortalPasswordForgotQuestionsController extends Controller
{
    public function __invoke(Request $request, VerifyPortalSecurityAnswersAction $verify): RedirectResponse
    {
        $user = $this->forgotUser($request);

        if ($user === null) {
            return redirect()->route('portal.password.forgot');
        }

        $validated = $request->validate([
            'answers' => ['required', 'array'],
            'answers.*' => ['required', 'string'],
        ]);

        $key = 'portal-forgot-verify:'.$user->id;

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'answers' => ['Terlalu banyak percobaan. Gunakan Buat permintaan bantuan.'],
            ]);
        }

        if (! $verify->handle($user, $validated['answers'])) {
            RateLimiter::hit($key, 300);

            throw ValidationException::withMessages([
                'answers' => ['Jawaban tidak sesuai.'],
            ]);
        }

        RateLimiter::clear($key);
        $request->session()->put('portal_forgot_verified_user_id', $user->id);

        return redirect()->route('portal.password.forgot.reset');
    }

    private function forgotUser(Request $request): ?User
    {
        $id = $request->session()->get('portal_forgot_user_id');

        return is_numeric($id) ? User::query()->find((int) $id) : null;
    }
}
