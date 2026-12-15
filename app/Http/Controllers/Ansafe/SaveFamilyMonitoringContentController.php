<?php

namespace App\Http\Controllers\Ansafe;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ansafe\SyncFamilyMonitoringContentRequest;
use App\Support\Ansafe\Patient\FamilyMonitoringContentAdminRepository;
use App\Support\Http\JsonResponseMessage;
use Illuminate\Http\JsonResponse;

final class SaveFamilyMonitoringContentController extends Controller
{
    /**
     * Persist the family monitoring content catalog.
     */
    public function __invoke(
        SyncFamilyMonitoringContentRequest $request,
        FamilyMonitoringContentAdminRepository $repository,
    ): JsonResponse {
        $result = $repository->sync(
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
