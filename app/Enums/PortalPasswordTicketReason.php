<?php

namespace App\Enums;

enum PortalPasswordTicketReason: string
{
    case ForgotPassword = 'forgot_password';
    case CannotAnswerQuestions = 'cannot_answer_questions';
    case AccountNotSetup = 'account_not_setup';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::ForgotPassword => 'Lupa kata sandi',
            self::CannotAnswerQuestions => 'Tidak dapat menjawab pertanyaan',
            self::AccountNotSetup => 'Akun belum diatur',
            self::Other => 'Lainnya',
        };
    }
}
