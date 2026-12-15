<?php

namespace App\Http\Controllers\Integration\Nurse;

use App\Actions\Auth\ResolvePortalPasswordSupportTicketAction;
use App\Http\Controllers\Controller;
use App\Models\PortalPasswordSupportTicket;
use App\Models\User;
use App\Support\Integration\PortalCredentialPresenter;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

final class ResolveNursePortalPasswordTicketController extends Controller
{
    public function __invoke(
        User $user,
        PortalPasswordSupportTicket $ticket,
        ResolvePortalPasswordSupportTicketAction $action,
    ): JsonResponse {
        $this->authorize('viewAny', User::class);
        Gate::authorize('resolvePortalPasswordTicket');
        abort_unless($ticket->subject_user_id === $user->id, 404);

        $action->handle($ticket, request()->user());

        return response()->json(PortalCredentialPresenter::forUser($user->fresh(), request()->user()));
    }
}
