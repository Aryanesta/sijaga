<?php

namespace App\Http\Controllers\Integration\Patient;

use App\Actions\Integration\Patient\UpdatePatientIdentityAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Integration\Patient\UpdatePatientRequest;
use App\Http\Resources\Integration\PatientManagementResource;
use App\Models\Patient;
use Illuminate\Http\JsonResponse;

final class UpdatePatientController extends Controller
{
    public function __invoke(
        UpdatePatientRequest $request,
        Patient $patient,
        UpdatePatientIdentityAction $updatePatient,
    ): JsonResponse {
        $this->authorize('update', $patient);

        $updated = $updatePatient->handle($patient, $request->toDto());

        return (new PatientManagementResource($updated))->response();
    }
}
