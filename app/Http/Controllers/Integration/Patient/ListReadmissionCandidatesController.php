<?php

namespace App\Http\Controllers\Integration\Patient;

use App\Http\Controllers\Controller;
use App\Support\Integration\PatientAdmissionHistoryRepository;
use Illuminate\Http\JsonResponse;

final class ListReadmissionCandidatesController extends Controller
{
    public function __invoke(PatientAdmissionHistoryRepository $repository): JsonResponse
    {
        return response()->json($repository->readmissionCandidatesForFrontend());
    }
}
