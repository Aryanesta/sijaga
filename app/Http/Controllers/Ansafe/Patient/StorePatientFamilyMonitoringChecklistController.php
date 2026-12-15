<?php

namespace App\Http\Controllers\Ansafe\Patient;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ansafe\StorePatientFamilyMonitoringChecklistRequest;
use App\Models\Patient;
use App\Support\Ansafe\Patient\FamilyMonitoringChecklistRepository;
use Illuminate\Http\JsonResponse;

final class StorePatientFamilyMonitoringChecklistController extends Controller
{
    /**
     * Toggle one family monitoring checklist item for the logged-in patient.
     */
    public function __invoke(
        StorePatientFamilyMonitoringChecklistRequest $request,
        FamilyMonitoringChecklistRepository $checklists,
    ): JsonResponse {
        $patientId = $request->user()?->patient_id;

        if ($patientId === null) {
            abort(403);
        }

        $patient = Patient::query()->with('activeAdmission')->findOrFail($patientId);

        $progress = $checklists->setItem(
            $patient,
            $request->validated('item_id'),
            $request->boolean('checked'),
        );

        return response()->json([
            'ok' => true,
            'progress' => $progress,
        ]);
    }
}
