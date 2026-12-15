<?php

namespace App\Actions\Auth;

use App\Models\User;
use App\Models\UserSecurityAnswer;
use App\Support\Auth\PortalSecurityAnswerNormalizer;
use Illuminate\Support\Facades\Hash;

final class VerifyPortalSecurityAnswersAction
{
    /**
     * @param  array<string, string>  $answersByQuestionKey  question_key => raw answer
     */
    public function handle(User $user, array $answersByQuestionKey): bool
    {
        $stored = $user->securityAnswers()->get()->keyBy('question_key');

        if ($stored->isEmpty()) {
            return false;
        }

        foreach ($stored as $questionKey => $row) {
            /** @var UserSecurityAnswer $row */
            $provided = $answersByQuestionKey[$questionKey] ?? null;

            if ($provided === null || $provided === '') {
                return false;
            }

            $normalized = PortalSecurityAnswerNormalizer::normalize($provided);

            if (! Hash::check($normalized, $row->answer_hash)) {
                return false;
            }
        }

        return true;
    }
}
