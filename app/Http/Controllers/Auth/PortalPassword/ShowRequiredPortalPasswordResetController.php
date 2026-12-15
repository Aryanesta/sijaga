<?php

namespace App\Http\Controllers\Auth\PortalPassword;

use App\Http\Controllers\Controller;
use App\Support\Auth\SecurityQuestionCatalog;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class ShowRequiredPortalPasswordResetController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        abort_unless($user?->requiresPasswordReset() === true, 403);

        $questions = $user->securityAnswers()
            ->get()
            ->mapWithKeys(fn ($row) => [
                $row->question_key => SecurityQuestionCatalog::label($row->question_key) ?? $row->question_key,
            ])
            ->all();

        return view('auth.password.required-reset', [
            'securityQuestions' => $questions,
        ]);
    }
}
