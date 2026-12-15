<?php

namespace App\Http\Controllers\Integration\Nurse;

use App\Actions\Integration\Nurse\DeleteNurseStaffUserAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Integration\Nurse\DestroyNurseUserRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;

final class DestroyNurseUserController extends Controller
{
    public function __invoke(
        DestroyNurseUserRequest $request,
        User $user,
        DeleteNurseStaffUserAction $deleteNurse,
    ): JsonResponse {
        $this->authorize('delete', $user);

        $deleteNurse->handle($user);

        return response()->json([
            'ok' => true,
            'message' => 'Data perawat berhasil dihapus.',
        ]);
    }
}
