<?php

namespace App\Http\Controllers\Auth\PortalPassword;

use App\Actions\Auth\CompleteInitialPasswordSetupAction;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

final class StorePortalPasswordSetupController extends Controller
{
    public function __invoke(Request $request, CompleteInitialPasswordSetupAction $action): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user?->requiresPasswordSetup() === true, 403);

        $validated = $request->validate([
            'password' => ['required', Password::defaults(), 'confirmed'],
            'questions' => ['required', 'array', 'size:3'],
            'questions.*.question_key' => ['required', 'string'],
            'questions.*.answer' => ['required', 'string', 'min:2', 'max:255'],
        ]);

        $action->handle($user, $validated['password'], $validated['questions']);

        return redirect()->route('dashboard')->with('status', 'Kata sandi berhasil diatur.');
    }
}
