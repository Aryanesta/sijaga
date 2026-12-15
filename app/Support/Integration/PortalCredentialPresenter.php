<?php

namespace App\Support\Integration;

use App\Enums\PasswordCredentialStatus;
use App\Enums\PortalPasswordTicketStatus;
use App\Models\Patient;
use App\Models\PortalPasswordSupportTicket;
use App\Models\User;

final class PortalCredentialPresenter
{
    public static function forUser(User $user, ?User $viewer = null): array
    {
        $status = $user->password_credential_status;

        return [
            'portal_user_id' => $user->id,
            'username' => $user->username,
            'name' => $user->name,
            'password_credential_status' => $status?->value,
            'password_credential_label' => $status?->label() ?? '—',
            'password_credential_tone' => $status?->badgeTone() ?? 'warning',
            'password_credential_explanation' => $status?->explanation(),
            'open_ticket_reference' => self::openTicketReference($user),
            'open_ticket_id' => self::openTicket($user)?->id,
            'open_ticket_reason' => self::openTicketReasonLabel($user),
            'can_force_password_reset' => $viewer?->isSuperAdmin() === true
                && $status === PasswordCredentialStatus::Active,
            'highlight_key' => $user->username,
        ];
    }

    public static function attentionRow(User $user, int $no): array
    {
        $base = self::forUser($user);

        return array_merge($base, [
            'no' => $no,
            'name' => $user->name,
        ]);
    }

    public static function attentionRowForPatient(Patient $patient, int $no, ?User $viewer = null): array
    {
        $portalUser = $patient->portalUser;

        if ($portalUser === null) {
            return [];
        }

        $base = self::forUser($portalUser, $viewer);

        return array_merge($base, [
            'no' => $no,
            'name' => $patient->name,
            'patient_slug' => $patient->slug,
            'highlight_key' => $patient->slug,
        ]);
    }

    private static function openTicketReference(User $user): ?string
    {
        $ticket = self::openTicket($user);

        return $ticket?->public_reference;
    }

    private static function openTicketReasonLabel(User $user): ?string
    {
        $ticket = self::openTicket($user);

        return $ticket?->reason->label();
    }

    private static function openTicket(User $user): ?PortalPasswordSupportTicket
    {
        return PortalPasswordSupportTicket::query()
            ->where('subject_user_id', $user->id)
            ->whereIn('status', [
                PortalPasswordTicketStatus::Open,
                PortalPasswordTicketStatus::InProgress,
            ])
            ->latest('id')
            ->first();
    }
}
