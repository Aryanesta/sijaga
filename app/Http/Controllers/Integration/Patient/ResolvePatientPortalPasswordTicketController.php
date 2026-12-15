<?php

namespace App\Http\Controllers\Integration\Patient;

use App\Actions\Auth\ResolvePortalPasswordSupportTicketAction;
use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\PortalPasswordSupportTicket;
use App\Support\Integration\PortalCredentialPresenter;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

final class ResolvePatientPortalPasswordTicketController extends Controller
{
    public function __invoke(
        Patient $patient,
        PortalPasswordSupportTicket $ticket,
        ResolvePortalPasswordSupportTicketAction $action,
    ): JsonResponse {
        $portalUser = $patient->portalUser;
        abort_if($portalUser === null, 404);
        Gate::authorize('resolvePortalPasswordTicket');
        abort_unless($ticket->subject_user_id === $portalUser->id, 404);

        $action->handle($ticket, request()->user());

        return response()->json(PortalCredentialPresenter::forUser($portalUser->fresh(), request()->user()));
    }
}
