<?php

namespace App\Http\Controllers\Surgicare;

use App\Http\Controllers\Controller;
use App\Http\Requests\Surgicare\ResetPatientGuideContentRequest;
use App\Support\Http\JsonResponseMessage;
use App\Support\Surgicare\Patient\PatientGuideContentAdminRepository;
use Illuminate\Http\JsonResponse;

final class ResetPatientGuideContentController extends Controller
{
    public function __invoke(
        ResetPatientGuideContentRequest $request,
        PatientGuideContentAdminRepository $repository,
    ): JsonResponse {
        $track = $request->track();

        $result = $repository->resetToDefaults($track->guideType());

        return JsonResponseMessage::success([
            'ok' => true,
            'message' => 'Checklist dikembalikan ke default untuk tab ini.',
            'catalog' => $result['catalog'],
            'notices' => $result['notices'],
        ]);
    }
}
