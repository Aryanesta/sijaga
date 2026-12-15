<?php

namespace App\Http\Controllers\Surgicare;

use App\Http\Controllers\Controller;
use App\Http\Requests\Surgicare\SaveFamilyQuestionNotesRequest;
use App\Support\Surgicare\Patient\GuideProgressRepository;
use App\Support\Surgicare\Patient\PatientPortalIdentity;
use Illuminate\Http\JsonResponse;

final class SavePatientFamilyQuestionNotesController extends Controller
{
    public function __invoke(
        SaveFamilyQuestionNotesRequest $request,
        GuideProgressRepository $progressRepository,
    ): JsonResponse {
        $patient = PatientPortalIdentity::patientForUser();

        $progress = $progressRepository->saveFamilyQuestionNotes(
            $patient,
            $request->validated('notes'),
        );

        return response()->json([
            'ok' => true,
            'notes' => $progress['family_question_notes'],
        ]);
    }
}
