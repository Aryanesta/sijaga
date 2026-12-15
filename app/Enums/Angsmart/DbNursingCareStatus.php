<?php

namespace App\Enums\Angsmart;

enum DbNursingCareStatus: string
{
    case InCare = 'IN_CARE';
    case AwaitingAction = 'AWAITING_ACTION';
    case NeedsHandover = 'NEEDS_HANDOVER';
    case Completed = 'COMPLETED';

    public function toFrontendCareStatus(): string
    {
        return match ($this) {
            self::InCare => 'dalam_asuhan',
            self::AwaitingAction => 'menunggu_tindakan',
            self::NeedsHandover => 'perlu_handover',
            self::Completed => 'selesai',
        };
    }

    public static function fromFrontendStatus(string $status): self
    {
        return match ($status) {
            'dalam_asuhan', 'dalam_proses' => self::InCare,
            'menunggu_tindakan', 'belum' => self::AwaitingAction,
            'perlu_handover' => self::NeedsHandover,
            'selesai' => self::Completed,
            default => self::InCare,
        };
    }
}
