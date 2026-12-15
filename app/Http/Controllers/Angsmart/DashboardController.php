<?php

namespace App\Http\Controllers\Angsmart;

use App\Http\Controllers\Controller;
use App\Support\Angsmart\AngsmartPatientRepository;
use Illuminate\View\View;

final class DashboardController extends Controller
{
    public function __invoke(AngsmartPatientRepository $repository): View
    {
        $careStatus = $repository->careStatusBreakdown();

        return view('apps.angsmart.dashboard', [
            'stats' => $repository->dashboardStats(),
            'careStatus' => $careStatus,
            'menungguSidebarPatients' => $repository->menungguTindakanSidebar(),
            'patients' => $repository->patientsForFrontend(),
        ]);
    }
}
