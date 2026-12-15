<?php

namespace App\Enums;

enum PasswordCredentialStatus: string
{
    case PendingSetup = 'pending_setup';
    case MustReset = 'must_reset';
    case Active = 'active';

    public function label(): string
    {
        return match ($this) {
            self::PendingSetup => 'Belum diatur',
            self::MustReset => 'Wajib ganti',
            self::Active => 'Aktif',
        };
    }

    public function badgeTone(): string
    {
        return match ($this) {
            self::PendingSetup => 'warning',
            self::MustReset => 'danger',
            self::Active => 'success',
        };
    }

    public function explanation(): string
    {
        return match ($this) {
            self::PendingSetup => 'Akun belum mengatur kata sandi dan pertanyaan keamanan sendiri.',
            self::MustReset => 'Akun diminta mengganti kata sandi pada login berikutnya.',
            self::Active => 'Kata sandi sudah diatur.',
        };
    }

    /**
     * @return list<self>
     */
    public static function attentionStatuses(): array
    {
        return [self::PendingSetup, self::MustReset];
    }
}
