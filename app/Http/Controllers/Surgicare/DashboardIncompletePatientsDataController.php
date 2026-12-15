<?php

namespace App\Http\Controllers\Surgicare;

use App\Http\Controllers\Controller;
use App\Support\Surgicare\SurgicareDashboardRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class DashboardIncompletePatientsDataController extends Controller
{
    public function __invoke(Request $request, SurgicareDashboardRepository $dashboard): JsonResponse
    {
        $page = max(1, $request->integer('page', 1));

        return response()->json(
            $dashboard->paginatedIncompleteGuidePatients($page),
        );
    }
}
