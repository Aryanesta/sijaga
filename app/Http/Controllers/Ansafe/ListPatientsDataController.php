<?php

namespace App\Http\Controllers\Ansafe;

use App\Http\Controllers\Controller;
use App\Support\Ansafe\AnsafePatientRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class ListPatientsDataController extends Controller
{
    public function __invoke(Request $request, AnsafePatientRepository $repository): JsonResponse
    {
        $page = max(1, $request->integer('page', 1));
        $search = $request->string('q')->toString();
        $room = $request->string('room', 'Semua Kamar')->toString();

        return response()->json(
            $repository->paginatedForPatientListPage(
                $page,
                $search !== '' ? $search : null,
                $room,
            ),
        );
    }
}
