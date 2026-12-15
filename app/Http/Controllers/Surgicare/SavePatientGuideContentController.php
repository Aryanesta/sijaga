<?php

namespace App\Http\Controllers\Surgicare;

use App\Http\Controllers\Controller;
use App\Http\Requests\Surgicare\SyncPatientGuideContentRequest;
use App\Support\Http\JsonResponseMessage;
use App\Support\Surgicare\Patient\PatientGuideContentAdminRepository;
use Illuminate\Http\JsonResponse;

final class SavePatientGuideContentController extends Controller
{
    /**
     * Persist guide content catalog for one patient-education track.
     */
    public function __invoke(
        SyncPatientGuideContentRequest $request,
        PatientGuideContentAdminRepository $repository,
    ): JsonResponse {
        $track = $request->track();

        $result = $repository->sync(
            $track->guideType(),
            $request->pagePayload(),
            $request->sectionsPayload(),
        );

        return JsonResponseMessage::success([
            'ok' => true,
            'message' => 'Perubahan disimpan.',
            'catalog' => $result['catalog'],
            'notices' => $result['notices'],
        ]);
    }
}
