<?php

namespace App\Http\Controllers\Surgicare;

use App\Http\Controllers\Controller;
use App\Http\Requests\Surgicare\SyncPatientGuideQuizRequest;
use App\Support\Http\JsonResponseMessage;
use App\Support\Surgicare\Patient\PatientGuideQuizAdminRepository;
use Illuminate\Http\JsonResponse;

final class SavePatientGuideQuizController extends Controller
{
    /**
     * Persist understanding-check quiz questions for a pre/post-operative track.
     */
    public function __invoke(
        SyncPatientGuideQuizRequest $request,
        PatientGuideQuizAdminRepository $repository,
    ): JsonResponse {
        $track = $request->track();

        $result = $repository->sync(
            $track->guideType(),
            $request->questionsPayload(),
        );

        return JsonResponseMessage::success([
            'ok' => true,
            'catalog' => $result['catalog'],
            'notices' => $result['notices'],
        ]);
    }
}
