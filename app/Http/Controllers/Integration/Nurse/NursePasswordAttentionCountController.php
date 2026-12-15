<?php

namespace App\Http\Controllers\Integration\Nurse;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Integration\IntegrationNurseListRepository;
use Illuminate\Http\JsonResponse;

final class NursePasswordAttentionCountController extends Controller
{
    public function __invoke(IntegrationNurseListRepository $repository): JsonResponse
    {
        $this->authorize('viewAny', User::class);

        return response()->json(['count' => $repository->passwordAttentionCount()]);
    }
}
