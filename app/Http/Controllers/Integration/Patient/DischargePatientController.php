<?php

namespace App\Http\Controllers\Integration\Patient;

use App\Actions\Integration\Patient\DischargePatientAdmissionAction;
use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Response;

final class DischargePatientController extends Controller
{
    public function __invoke(
        Patient $patient,
        DischargePatientAdmissionAction $dischargePatient,
    ): Response {
        $this->authorize('discharge', $patient);

        $dischargePatient->handle($patient);

        return response()->noContent();
    }
}
