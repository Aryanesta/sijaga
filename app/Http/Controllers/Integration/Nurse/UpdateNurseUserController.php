<?php

namespace App\Http\Controllers\Integration\Nurse;

use App\Actions\Integration\Nurse\UpdateNurseStaffUserAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Integration\Nurse\UpdateNurseUserRequest;
use App\Http\Resources\Integration\NurseManagementResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;

final class UpdateNurseUserController extends Controller
{
    public function __invoke(
        UpdateNurseUserRequest $request,
        User $user,
        UpdateNurseStaffUserAction $updateNurse,
    ): JsonResponse {
        $this->authorize('update', $user);

        $updated = $updateNurse->handle($user, $request->toDto());

        return (new NurseManagementResource($updated))->response();
    }
}
