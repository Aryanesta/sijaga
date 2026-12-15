<?php

namespace App\Http\Controllers\Integration\Patient;

use App\Http\Controllers\Controller;
use App\Support\Integration\IntegrationPatientListRepository;
use Illuminate\Http\JsonResponse;

final class PatientPasswordAttentionCountController extends Controller
{
    public function __invoke(IntegrationPatientListRepository $repository): JsonResponse
    {
        return response()->json(['count' => $repository->passwordAttentionCount()]);
    }
}
