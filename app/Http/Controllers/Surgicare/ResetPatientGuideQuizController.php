<?php

namespace App\Http\Controllers\Surgicare;

use App\Enums\Surgicare\GuideType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Surgicare\ResetPatientGuideQuizRequest;
use App\Support\Http\JsonResponseMessage;
use App\Support\Surgicare\Patient\PatientGuideQuizAdminRepository;
use Illuminate\Http\JsonResponse;

final class ResetPatientGuideQuizController extends Controller
{
    public function __invoke(
        ResetPatientGuideQuizRequest $request,
        PatientGuideQuizAdminRepository $repository,
    ): JsonResponse {
        $track = $request->track();
        $guideType = $track->guideType();

        $defaultReviewRoute = $guideType === GuideType::PreOp
            ? 'apps.surgicare.patient.pre-operative'
            : 'apps.surgicare.patient.post-operative';

        $result = $repository->resetToDefaults($guideType, $defaultReviewRoute);

        return JsonResponseMessage::success([
            'ok' => true,
            'message' => 'Kuis dikembalikan ke default untuk tab ini.',
            'catalog' => $result['catalog'],
            'notices' => $result['notices'],
        ]);
    }
}
