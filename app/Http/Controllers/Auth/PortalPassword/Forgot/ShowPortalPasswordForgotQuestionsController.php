<?php

namespace App\Http\Controllers\Auth\PortalPassword\Forgot;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Auth\SecurityQuestionCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class ShowPortalPasswordForgotQuestionsController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        $user = $this->forgotUser($request);

        if ($user === null) {
            return redirect()->route('portal.password.forgot');
        }

        $questions = $user->securityAnswers()
            ->get()
            ->mapWithKeys(fn ($row) => [
                $row->question_key => SecurityQuestionCatalog::label($row->question_key) ?? $row->question_key,
            ])
            ->all();

        return view('auth.password.forgot.questions', [
            'securityQuestions' => $questions,
        ]);
    }

    private function forgotUser(Request $request): ?User
    {
        $id = $request->session()->get('portal_forgot_user_id');

        return is_numeric($id) ? User::query()->find((int) $id) : null;
    }
}
