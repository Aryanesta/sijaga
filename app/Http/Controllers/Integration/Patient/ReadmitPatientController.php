<?php

namespace App\Http\Controllers\Integration\Patient;

use App\Actions\Integration\Patient\ReadmitPatientAction;
use App\Exceptions\Integration\PatientAlreadyHasActiveAdmissionException;
use App\Http\Controllers\Controller;
use App\Http\Resources\Integration\PatientAdmissionResource;
use App\Models\Patient;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

final class ReadmitPatientController extends Controller
{
    public function __invoke(
        Patient $patient,
        ReadmitPatientAction $readmitPatient,
    ): JsonResponse {
        $this->authorize('readmit', $patient);

        try {
            $admission = $readmitPatient->handle($patient);
        } catch (PatientAlreadyHasActiveAdmissionException $exception) {
            throw ValidationException::withMessages([
                'patient' => [$exception->getMessage()],
            ]);
        }

        return (new PatientAdmissionResource($admission))
            ->response()
            ->setStatusCode(201);
    }
}
