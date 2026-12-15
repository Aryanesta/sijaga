<?php

namespace App\Enums\Surgicare;

enum GuideType: string
{
    case PreOp = 'PRE_OP';
    case PostOp = 'POST_OP';
    case Family = 'FAMILY';
    case PortalMeta = 'PORTAL_META';

    public function quizType(): self
    {
        return match ($this) {
            self::Family, self::PortalMeta => self::PreOp,
            default => $this,
        };
    }
}
