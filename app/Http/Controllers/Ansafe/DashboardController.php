<?php

namespace App\Http\Controllers\Ansafe;

use App\Http\Controllers\Controller;
use App\Support\Ansafe\AnsafePatientRepository;
use Illuminate\View\View;

final class DashboardController extends Controller
{
    public function __invoke(AnsafePatientRepository $repository): View
    {
        $envelope = $repository->paginatedForDashboardTable(1);

        return view('apps.ansafe.dashboard', [
            'stats' => $repository->dashboardStats(),
            'patients' => $envelope['data'],
            'patientListMeta' => $envelope['meta'],
            'patientListDataUrl' => route('apps.ansafe.patients.data'),
            'roomOptions' => $repository->roomFilterOptions(),
        ]);
    }
}
