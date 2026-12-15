<?php

namespace App\Http\Controllers\Auth\PortalPassword\Forgot;

use App\Actions\Auth\CreatePortalPasswordSupportTicketAction;
use App\Enums\PasswordCredentialStatus;
use App\Enums\PortalPasswordTicketReason;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class StorePortalPasswordForgotTicketController extends Controller
{
    public function __invoke(
        Request $request,
        CreatePortalPasswordSupportTicketAction $createTicket,
    ): RedirectResponse {
        $userId = $request->session()->get('portal_forgot_user_id');

        if (! is_numeric($userId)) {
            return redirect()->route('portal.password.forgot');
        }

        $user = User::query()->find((int) $userId);

        if ($user === null) {
            return redirect()->route('portal.password.forgot');
        }

        $validated = $request->validate([
            'requester_note' => ['nullable', 'string', 'max:1000'],
            'reason' => ['nullable', 'string'],
        ]);

        $reason = $user->password_credential_status === PasswordCredentialStatus::PendingSetup
            ? PortalPasswordTicketReason::AccountNotSetup
            : PortalPasswordTicketReason::ForgotPassword;

        $ticket = $createTicket->handle($user, $reason, $validated['requester_note'] ?? null);

        $request->session()->forget(['portal_forgot_user_id', 'portal_forgot_verified_user_id']);

        return redirect()
            ->route('portal.password.forgot')
            ->with('ticket_reference', $ticket->public_reference);
    }
}
