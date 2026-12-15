<?php

namespace App\Http\Controllers\Angsmart;

use App\Http\Controllers\Controller;
use App\Http\Requests\Angsmart\StoreNursingCareRequest;
use App\Models\Patient;
use App\Support\Angsmart\NursingCareRepository;
use Illuminate\Http\RedirectResponse;

final class StoreNursingCareController extends Controller
{
    public function __invoke(StoreNursingCareRequest $request, Patient $patient, NursingCareRepository $repository): RedirectResponse
    {
        $repository->store($patient, $request->user(), $request->safe()->only([
            'care_actions', 'shift', 'status', 'notes',
        ]));

        return redirect()
            ->route('apps.angsmart.nursing-care.index', ['patient' => $patient->slug])
            ->with('status', 'Asuhan keperawatan tersimpan.');
    }
}
