<?php

namespace App\Http\Controllers\Integration\Nurse;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Integration\PortalCredentialPresenter;
use Illuminate\Http\JsonResponse;

final class ShowNursePasswordCredentialController extends Controller
{
    public function __invoke(User $user): JsonResponse
    {
        $this->authorize('viewAny', User::class);
        abort_unless($user->isNurse(), 404);

        return response()->json(PortalCredentialPresenter::forUser($user, request()->user()));
    }
}
