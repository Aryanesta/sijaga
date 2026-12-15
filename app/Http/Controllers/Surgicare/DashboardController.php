<?php

namespace App\Http\Controllers\Surgicare;

use App\Http\Controllers\Controller;
use App\Support\Surgicare\SurgicareDashboardRepository;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class DashboardController extends Controller
{
    public function __invoke(Request $request, SurgicareDashboardRepository $dashboard): View
    {
        $envelope = $dashboard->paginatedIncompleteGuidePatients(1);

        return view('apps.surgicare.dashboard', [
            'stats' => $dashboard->stats(),
            'incompleteGuidePatients' => $envelope['data'],
            'incompleteGuidePatientsMeta' => $envelope['meta'],
            'incompleteGuidePatientsDataUrl' => route('apps.surgicare.dashboard.incomplete-patients.data'),
            'nurseName' => $request->user()->name,
        ]);
    }
}
