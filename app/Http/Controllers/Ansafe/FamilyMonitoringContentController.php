<?php

namespace App\Http\Controllers\Ansafe;

use App\Http\Controllers\Controller;
use App\Support\Ansafe\Patient\FamilyMonitoringContentAdminRepository;
use Illuminate\View\View;

final class FamilyMonitoringContentController extends Controller
{
    /**
     * Display the family monitoring content management UI for nurse staff.
     */
    public function __invoke(FamilyMonitoringContentAdminRepository $catalog): View
    {
        return view('apps.ansafe.family-monitoring-content.index', [
            'catalog' => $catalog->catalog(),
        ]);
    }
}
