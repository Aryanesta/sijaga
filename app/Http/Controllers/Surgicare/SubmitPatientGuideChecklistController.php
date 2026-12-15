<?php

namespace App\Http\Controllers\Surgicare;

use App\Http\Controllers\Controller;
use App\Http\Requests\Surgicare\SubmitPatientGuideChecklistRequest;
use App\Support\Surgicare\Patient\GuideProgressRepository;
use App\Support\Surgicare\Patient\PatientPortalIdentity;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

final class SubmitPatientGuideChecklistController extends Controller
{
    public function __invoke(
        SubmitPatientGuideChecklistRequest $request,
        GuideProgressRepository $progressRepository,
    ): JsonResponse {
        $patient = PatientPortalIdentity::patientForUser();

        try {
            $progress = $progressRepository->finalizeChecklist($patient, $request->track());
        } catch (\InvalidArgumentException $exception) {
            throw ValidationException::withMessages([
                'track' => [$exception->getMessage()],
            ]);
        }

        return response()->json([
            'ok' => true,
            'summary' => $progressRepository->completionSummary($patient),
            'pre_op_completed_at' => $progress['pre_op_completed_at'],
            'post_op_completed_at' => $progress['post_op_completed_at'],
            'family_completed_at' => $progress['family_completed_at'],
            'checklist_locked' => true,
        ]);
    }
}
