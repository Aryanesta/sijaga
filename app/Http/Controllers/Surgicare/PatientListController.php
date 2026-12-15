<?php

namespace App\Http\Controllers\Surgicare;

use App\Http\Controllers\Controller;
use App\Support\Surgicare\SurgicarePatientListRepository;
use Illuminate\View\View;

final class PatientListController extends Controller
{
    /**
     * Display the read-only Surgicare patient list sourced from Master Data.
     */
    public function __invoke(SurgicarePatientListRepository $patients): View
    {
        $envelope = $patients->paginatedForFrontend(1, null);

        return view('apps.surgicare.patients.index', [
            'patients' => $envelope['data'],
            'patientListMeta' => $envelope['meta'],
            'patientListDataUrl' => route('apps.surgicare.patients.data'),
            'phaseOptions' => $patients->phaseFilterOptions(),
        ]);
    }
}
