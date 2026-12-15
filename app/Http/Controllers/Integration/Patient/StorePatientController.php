<?php

namespace App\Http\Controllers\Integration\Patient;

use App\Actions\Integration\Patient\StorePatientWithAdmissionAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Integration\Patient\StorePatientRequest;
use App\Http\Resources\Integration\PatientManagementResource;
use App\Models\Patient;
use Illuminate\Http\JsonResponse;

final class StorePatientController extends Controller
{
    public function __invoke(
        StorePatientRequest $request,
        StorePatientWithAdmissionAction $storePatient,
    ): JsonResponse {
        $this->authorize('create', Patient::class);

        $patient = $storePatient->handle($request->toDto(), $request->user());

        return (new PatientManagementResource($patient))
            ->response()
            ->setStatusCode(201);
    }
}
