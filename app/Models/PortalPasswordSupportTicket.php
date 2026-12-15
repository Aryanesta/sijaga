<?php

namespace App\Models;

use App\Enums\PortalPasswordTicketReason;
use App\Enums\PortalPasswordTicketStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class PortalPasswordSupportTicket extends Model
{
    protected $fillable = [
        'public_reference',
        'subject_user_id',
        'requested_username',
        'portal_role',
        'reason',
        'status',
        'requester_note',
        'resolved_by_user_id',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'reason' => PortalPasswordTicketReason::class,
            'status' => PortalPasswordTicketStatus::class,
            'resolved_at' => 'datetime',
        ];
    }

    public function subjectUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'subject_user_id');
    }

    public function resolvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by_user_id');
    }
}
