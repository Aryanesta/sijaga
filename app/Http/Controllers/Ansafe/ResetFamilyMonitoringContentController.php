<?php

namespace App\Http\Controllers\Ansafe;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ansafe\ResetFamilyMonitoringContentRequest;
use App\Support\Ansafe\Patient\FamilyMonitoringContentAdminRepository;
use App\Support\Http\JsonResponseMessage;
use Illuminate\Http\JsonResponse;

final class ResetFamilyMonitoringContentController extends Controller
{
    /**
     * Restore family monitoring page and materi catalog to seeded defaults.
     */
    public function __invoke(
        ResetFamilyMonitoringContentRequest $request,
        FamilyMonitoringContentAdminRepository $repository,
    ): JsonResponse {
        $result = $repository->resetToDefaults();

        return JsonResponseMessage::success([
            'ok' => true,
            'message' => 'Materi keluarga dikembalikan ke default.',
            'catalog' => $result['catalog'],
            'notices' => $result['notices'],
        ]);
    }
}
