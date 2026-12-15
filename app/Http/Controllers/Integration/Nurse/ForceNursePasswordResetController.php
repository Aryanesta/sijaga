<?php

namespace App\Http\Controllers\Integration\Nurse;

use App\Actions\Auth\FlagPortalUserMustResetPasswordAction;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Integration\PortalCredentialPresenter;
use Illuminate\Http\JsonResponse;

final class ForceNursePasswordResetController extends Controller
{
    public function __invoke(
        User $user,
        FlagPortalUserMustResetPasswordAction $action,
    ): JsonResponse {
        $this->authorize('forcePasswordReset', $user);

        $updated = $action->handle($user);

        return response()->json(PortalCredentialPresenter::forUser($updated, request()->user()));
    }
}
