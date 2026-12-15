<?php

namespace App\Http\Controllers\Integration\Patient;

use App\Actions\Auth\FlagPortalUserMustResetPasswordAction;
use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Support\Integration\PortalCredentialPresenter;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

final class ForcePatientPortalPasswordResetController extends Controller
{
    public function __invoke(
        Patient $patient,
        FlagPortalUserMustResetPasswordAction $action,
    ): JsonResponse {
        $portalUser = $patient->portalUser;
        abort_if($portalUser === null, 404);

        Gate::authorize('forcePortalUserPasswordReset', $portalUser);

        $updated = $action->handle($portalUser);

        return response()->json(PortalCredentialPresenter::forUser($updated, request()->user()));
    }
}
