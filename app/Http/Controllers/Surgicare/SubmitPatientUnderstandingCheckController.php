<?php

namespace App\Http\Controllers\Surgicare;

use App\Http\Controllers\Controller;
use App\Http\Requests\Surgicare\SubmitPatientUnderstandingCheckRequest;
use App\Support\Surgicare\Patient\GuideProgressRepository;
use App\Support\Surgicare\Patient\PatientPortalIdentity;
use App\Support\Surgicare\Patient\PatientQuizRepository;
use Illuminate\Http\JsonResponse;

final class SubmitPatientUnderstandingCheckController extends Controller
{
    public function __invoke(
        SubmitPatientUnderstandingCheckRequest $request,
        GuideProgressRepository $progressRepository,
        PatientQuizRepository $quizRepository,
    ): JsonResponse {
        $patient = PatientPortalIdentity::patientForUser();
        $phase = $request->phase();

        $attempt = $quizRepository->submitAttempt($patient, $phase, $request->answers());
        $total = count($quizRepository->questionsForPhase($phase));
        $score = $attempt->total_score;

        return response()->json([
            'ok' => true,
            'score' => $score,
            'total' => $total,
            'phase' => $phase->value,
            'understanding_good' => $total > 0 && $score === $total,
            'summary' => $progressRepository->completionSummary($patient),
        ]);
    }
}
