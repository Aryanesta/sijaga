<?php

namespace App\Http\Controllers\Ansafe;

use App\Http\Controllers\Controller;
use App\Support\Ansafe\AnsafePatientRepository;
use Illuminate\View\View;

final class PatientListController extends Controller
{
    public function __invoke(AnsafePatientRepository $repository): View
    {
        $envelope = $repository->paginatedForPatientListPage(1, null, 'Semua Kamar', 'semua');

        return view('apps.ansafe.patients.index', [
            'patients' => $envelope['data'],
            'patientListMeta' => $envelope['meta'],
            'patientListDataUrl' => route('apps.ansafe.patients.data'),
            'roomOptions' => $repository->roomFilterOptions(),
        ]);
    }
}
