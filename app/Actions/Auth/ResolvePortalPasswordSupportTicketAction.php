<?php

namespace App\Actions\Auth;

use App\Enums\PortalPasswordTicketStatus;
use App\Models\PortalPasswordSupportTicket;
use App\Models\User;

final class ResolvePortalPasswordSupportTicketAction
{
    public function handle(PortalPasswordSupportTicket $ticket, User $resolvedBy): PortalPasswordSupportTicket
    {
        $ticket->update([
            'status' => PortalPasswordTicketStatus::Resolved,
            'resolved_by_user_id' => $resolvedBy->id,
            'resolved_at' => now(),
        ]);

        return $ticket->refresh();
    }
}
