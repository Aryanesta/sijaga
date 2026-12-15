<?php

namespace App\Http\Controllers\Integration\Patient;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Support\Integration\PatientAdmissionHistoryRepository;
use Illuminate\Http\JsonResponse;

final class ListPatientAdmissionsController extends Controller
{
    public function __invoke(
        Patient $patient,
        PatientAdmissionHistoryRepository $repository,
    ): JsonResponse {
        $this->authorize('update', $patient);

        return response()->json($repository->closedAdmissionsForPatient($patient));
    }
}
