<?php

namespace App\Actions\Auth;

use App\Enums\PasswordCredentialStatus;
use App\Models\User;
use App\Models\UserSecurityAnswer;
use App\Support\Auth\PortalSecurityAnswerNormalizer;
use App\Support\Auth\SecurityQuestionCatalog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

final class CompleteInitialPasswordSetupAction
{
    /**
     * @param  array<int, array{question_key: string, answer: string}>  $questions
     */
    public function handle(User $user, string $password, array $questions): void
    {
        if (! $user->requiresPasswordSetup()) {
            throw ValidationException::withMessages([
                'password' => ['Akun ini tidak memerlukan pengaturan awal kata sandi.'],
            ]);
        }

        $keys = array_column($questions, 'question_key');

        if (count($keys) !== 3 || count(array_unique($keys)) !== 3) {
            throw ValidationException::withMessages([
                'questions' => ['Pilih tiga pertanyaan keamanan yang berbeda.'],
            ]);
        }

        foreach ($keys as $key) {
            if (! SecurityQuestionCatalog::isValidKey($key)) {
                throw ValidationException::withMessages([
                    'questions' => ['Pertanyaan keamanan tidak valid.'],
                ]);
            }
        }

        DB::transaction(function () use ($user, $password, $questions): void {
            $user->update([
                'password' => $password,
                'password_credential_status' => PasswordCredentialStatus::Active,
            ]);

            foreach ($questions as $item) {
                UserSecurityAnswer::query()->create([
                    'user_id' => $user->id,
                    'question_key' => $item['question_key'],
                    'answer_hash' => Hash::make(PortalSecurityAnswerNormalizer::normalize($item['answer'])),
                ]);
            }
        });
    }
}
