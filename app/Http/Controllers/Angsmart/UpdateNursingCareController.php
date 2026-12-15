<?php

namespace App\Http\Controllers\Angsmart;

use App\Http\Controllers\Controller;
use App\Http\Requests\Angsmart\UpdateNursingCareRequest;
use App\Models\NursingCare;
use App\Models\Patient;
use App\Support\Angsmart\NursingCareRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

final class UpdateNursingCareController extends Controller
{
    public function __invoke(
        UpdateNursingCareRequest $request,
        Patient $patient,
        NursingCare $nursingCare,
        NursingCareRepository $repository,
    ): JsonResponse|RedirectResponse {
        $care = $repository->updateStatusForPatient(
            $patient,
            $nursingCare,
            $request->user(),
            $request->validated('status'),
        );

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Status tindakan diperbarui.',
                'action' => $repository->toFrontendAction($care),
            ]);
        }

        return redirect()
            ->route('apps.angsmart.nursing-care.index', ['patient' => $patient->slug])
            ->with('status', 'Status tindakan diperbarui.');
    }
}
