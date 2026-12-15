<?php

namespace App\Http\Controllers\Integration\Patient;

use App\Http\Controllers\Controller;
use App\Support\Integration\IntegrationPatientListRepository;
use Illuminate\Http\JsonResponse;

final class ListPatientPasswordAttentionController extends Controller
{
    public function __invoke(IntegrationPatientListRepository $repository): JsonResponse
    {
        return response()->json($repository->passwordAttentionForFrontend(request()->user()));
    }
}
