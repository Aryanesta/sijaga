<?php

namespace App\Http\Controllers\Surgicare;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

final class DismissPatientPortalWelcomeController extends Controller
{
    public function __invoke(): JsonResponse|Response
    {
        session(['surgicare_portal_welcome_dismissed' => true]);

        return response()->json(['ok' => true]);
    }
}
