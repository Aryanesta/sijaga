<?php

namespace App\Http\Controllers\Integration\Patient;

use App\Http\Controllers\Controller;
use App\Support\Integration\IntegrationPatientListRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class ListActivePatientsController extends Controller
{
    public function __invoke(Request $request, IntegrationPatientListRepository $repository): JsonResponse
    {
        $page = max(1, $request->integer('page', 1));
        $search = $request->string('q')->toString();

        return response()->json(
            $repository->activePatientsPaginatedForFrontend(
                $request->user(),
                $page,
                $search !== '' ? $search : null,
            ),
        );
    }
}
