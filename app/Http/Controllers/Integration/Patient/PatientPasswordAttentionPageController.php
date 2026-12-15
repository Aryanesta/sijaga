<?php

namespace App\Http\Controllers\Integration\Patient;

use App\Http\Controllers\Controller;
use App\Support\Integration\IntegrationPatientListRepository;
use Illuminate\View\View;

final class PatientPasswordAttentionPageController extends Controller
{
    public function __invoke(IntegrationPatientListRepository $repository): View
    {
        return view('integration.patients.password-attention', [
            'rows' => $repository->passwordAttentionForFrontend(auth()->user()),
            'api' => [
                'list' => route('integration.patients.data.password-attention'),
                'mainIndex' => route('integration.patients.index'),
                'forcePasswordResetBase' => url('/integration/patients'),
                'resolveTicketBase' => url('/integration/patients'),
                'entity' => 'patient',
            ],
        ]);
    }
}
