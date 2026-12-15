<?php

namespace App\Http\Controllers\Integration\Patient;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Support\Integration\PortalCredentialPresenter;
use Illuminate\Http\JsonResponse;

final class ShowPatientPasswordCredentialController extends Controller
{
    public function __invoke(Patient $patient): JsonResponse
    {
        $portalUser = $patient->portalUser;
        abort_if($portalUser === null, 404);

        return response()->json(PortalCredentialPresenter::forUser($portalUser, request()->user()));
    }
}
