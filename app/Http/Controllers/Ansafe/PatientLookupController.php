<?php

namespace App\Http\Controllers\Ansafe;

use App\Http\Controllers\Controller;
use App\Support\Ansafe\AnsafePatientRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class PatientLookupController extends Controller
{
    public function __invoke(Request $request, AnsafePatientRepository $repository): JsonResponse
    {
        $term = (string) $request->query('q', '');

        return response()->json([
            'patients' => $repository->searchForDashboard($term),
        ]);
    }
}
