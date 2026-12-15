<?php

namespace App\Http\Controllers\Angsmart;

use App\Http\Controllers\Controller;
use App\Support\Angsmart\AngsmartDemoData;
use App\Support\Angsmart\AngsmartPatientRepository;
use Illuminate\View\View;

final class PatientListController extends Controller
{
    public function __invoke(AngsmartPatientRepository $repository): View
    {
        $envelope = $repository->paginatedForFrontend(1, null);

        return view('apps.angsmart.patients.index', [
            'patients' => $envelope['data'],
            'patientListMeta' => $envelope['meta'],
            'patientListDataUrl' => route('apps.angsmart.patients.data'),
            'statusOptions' => AngsmartDemoData::careStatusFilterOptions(),
        ]);
    }
}
