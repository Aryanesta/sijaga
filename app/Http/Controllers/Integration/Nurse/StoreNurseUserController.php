<?php

namespace App\Http\Controllers\Integration\Nurse;

use App\Actions\Integration\Nurse\ProvisionNurseStaffUserAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Integration\Nurse\StoreNurseUserRequest;
use App\Http\Resources\Integration\NurseManagementResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;

final class StoreNurseUserController extends Controller
{
    public function __invoke(
        StoreNurseUserRequest $request,
        ProvisionNurseStaffUserAction $provision,
    ): JsonResponse {
        $this->authorize('create', User::class);

        $user = $provision->handle($request->toDto());
        $user->load('assignedRole');

        return (new NurseManagementResource($user))
            ->response()
            ->setStatusCode(201);
    }
}
