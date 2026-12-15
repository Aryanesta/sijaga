<?php

namespace App\Http\Controllers\Angsmart;

use App\Http\Controllers\Controller;
use App\Http\Requests\Angsmart\DestroyNursingCareRequest;
use App\Models\NursingCare;
use App\Models\Patient;
use App\Support\Angsmart\NursingCareRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

final class DestroyNursingCareController extends Controller
{
    public function __invoke(
        DestroyNursingCareRequest $request,
        Patient $patient,
        NursingCare $nursingCare,
        NursingCareRepository $repository,
    ): JsonResponse|RedirectResponse {
        $careId = (string) $nursingCare->id;

        $repository->destroyForPatient($patient, $nursingCare, $request->user());

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Tindakan dihapus dari daftar.',
                'id' => $careId,
            ]);
        }

        return redirect()
            ->route('apps.angsmart.nursing-care.index', ['patient' => $patient->slug])
            ->with('status', 'Tindakan dihapus dari daftar.');
    }
}
