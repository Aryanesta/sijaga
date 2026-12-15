<?php

namespace App\Actions\Auth;

use App\Enums\PortalPasswordTicketReason;
use App\Enums\PortalPasswordTicketStatus;
use App\Enums\UserRole;
use App\Models\PortalPasswordSupportTicket;
use App\Models\User;

final class CreatePortalPasswordSupportTicketAction
{
    public function handle(
        User $subjectUser,
        PortalPasswordTicketReason $reason,
        ?string $requesterNote = null,
    ): PortalPasswordSupportTicket {
        $role = $subjectUser->role instanceof UserRole ? $subjectUser->role->value : 'portal';

        return PortalPasswordSupportTicket::query()->create([
            'public_reference' => $this->generateReference(),
            'subject_user_id' => $subjectUser->id,
            'requested_username' => (string) $subjectUser->username,
            'portal_role' => $role,
            'reason' => $reason,
            'status' => PortalPasswordTicketStatus::Open,
            'requester_note' => $requesterNote,
        ]);
    }

    private function generateReference(): string
    {
        do {
            $reference = 'PWD-'.now()->format('Ymd').'-'.strtoupper(bin2hex(random_bytes(2)));
        } while (PortalPasswordSupportTicket::query()->where('public_reference', $reference)->exists());

        return $reference;
    }
}
