<?php

namespace App\Http\Controllers\Surgicare;

use App\Http\Controllers\Controller;
use App\Support\Surgicare\SurgicarePatientListRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class ListPatientsDataController extends Controller
{
    public function __invoke(Request $request, SurgicarePatientListRepository $repository): JsonResponse
    {
        $page = max(1, $request->integer('page', 1));
        $search = $request->string('q')->toString();
        $phase = $request->string('phase', 'Semua Status')->toString();

        return response()->json(
            $repository->paginatedForFrontend(
                $page,
                $search !== '' ? $search : null,
                $phase,
            ),
        );
    }
}
