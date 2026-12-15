<?php

namespace App\Http\Controllers\Angsmart;

use App\Http\Controllers\Controller;
use App\Support\Angsmart\AngsmartPatientRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class ListPatientsDataController extends Controller
{
    public function __invoke(Request $request, AngsmartPatientRepository $repository): JsonResponse
    {
        $page = max(1, $request->integer('page', 1));
        $search = $request->string('q')->toString();

        return response()->json(
            $repository->paginatedForFrontend(
                $page,
                $search !== '' ? $search : null,
            ),
        );
    }
}
