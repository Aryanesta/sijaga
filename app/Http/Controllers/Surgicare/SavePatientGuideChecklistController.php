<?php

namespace App\Http\Controllers\Surgicare;

use App\Enums\PatientStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Surgicare\SaveGuideChecklistRequest;
use App\Support\Integration\ActivePatientAdmissionResolver;
use App\Support\Surgicare\Patient\GuideProgressRepository;
use App\Support\Surgicare\Patient\PatientPortalIdentity;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

final class SavePatientGuideChecklistController extends Controller
{
    public function __invoke(
        SaveGuideChecklistRequest $request,
        GuideProgressRepository $progressRepository,
    ): JsonResponse {
        $patient = PatientPortalIdentity::patientForUser();

        if ($patient->status === PatientStatus::Discharged) {
            throw ValidationException::withMessages([
                'patient' => ['Pasien sudah dipulangkan.'],
            ]);
        }

        app(ActivePatientAdmissionResolver::class)->resolveForPatient($patient);

        try {
            $progress = $progressRepository->setChecklistItem(
                $patient,
                $request->track(),
                $request->validated('item_id'),
                $request->boolean('checked'),
            );
        } catch (\InvalidArgumentException $exception) {
            throw ValidationException::withMessages([
                'item_id' => [$exception->getMessage()],
            ]);
        }

        return response()->json([
            'ok' => true,
            'summary' => $progressRepository->completionSummary($patient),
            'pre_op_completed_at' => $progress['pre_op_completed_at'],
            'post_op_completed_at' => $progress['post_op_completed_at'],
            'family_completed_at' => $progress['family_completed_at'],
        ]);
    }
}
