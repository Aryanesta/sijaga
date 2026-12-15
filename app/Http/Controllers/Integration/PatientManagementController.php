<?php

namespace App\Http\Controllers\Integration;

use App\Http\Controllers\Controller;
use App\Support\Integration\IntegrationPatientDemoData;
use Illuminate\View\View;

final class PatientManagementController extends Controller
{
    public function __invoke(): View
    {
        return view('integration.patients.index', [
            'patients' => [],
            'admissionHistory' => [],
            'readmissionCandidates' => [],
            'emptyModuleBadges' => IntegrationPatientDemoData::emptyModuleBadges(),
            'phaseOptions' => IntegrationPatientDemoData::phaseOptions(),
            'genderOptions' => IntegrationPatientDemoData::genderOptions(),
            'api' => [
                'active' => route('integration.patients.data.active'),
                'history' => route('integration.patients.data.history'),
                'readmissionCandidates' => route('integration.patients.data.readmission-candidates'),
                'store' => route('integration.patients.store'),
                'update' => url('/integration/patients'),
                'discharge' => url('/integration/patients'),
                'readmit' => url('/integration/patients'),
                'mainIndex' => route('integration.patients.index'),
                'forcePasswordResetBase' => url('/integration/patients'),
                'resolveTicketBase' => url('/integration/patients'),
                'isSuperAdmin' => auth()->user()?->isSuperAdmin() ?? false,
            ],
        ]);
    }
}
