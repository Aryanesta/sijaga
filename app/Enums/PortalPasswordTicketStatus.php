<?php

namespace App\Enums;

enum PortalPasswordTicketStatus: string
{
    case Open = 'open';
    case InProgress = 'in_progress';
    case Resolved = 'resolved';
    case Cancelled = 'cancelled';

    public function isOpen(): bool
    {
        return $this === self::Open || $this === self::InProgress;
    }
}
