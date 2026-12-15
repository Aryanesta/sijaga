<?php

namespace App\Http\Controllers\Auth\PortalPassword;

use App\Actions\Auth\CompleteRequiredPasswordResetAction;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

final class StoreRequiredPortalPasswordResetController extends Controller
{
    public function __invoke(Request $request, CompleteRequiredPasswordResetAction $action): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user?->requiresPasswordReset() === true, 403);

        $validated = $request->validate([
            'verification_mode' => ['required', 'in:password,questions'],
            'current_password' => ['required_if:verification_mode,password', 'nullable', 'string'],
            'answers' => ['required_if:verification_mode,questions', 'nullable', 'array'],
            'answers.*' => ['nullable', 'string'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $answers = $validated['verification_mode'] === 'questions'
            ? ($validated['answers'] ?? [])
            : null;

        $action->handle(
            $user,
            $validated['password'],
            $validated['verification_mode'] === 'password' ? ($validated['current_password'] ?? null) : null,
            $answers,
        );

        return redirect()->route('dashboard')->with('status', 'Kata sandi berhasil diperbarui.');
    }
}
