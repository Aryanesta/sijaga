<?php

namespace App\Http\Controllers\Surgicare;

use App\Http\Controllers\Controller;
use App\Support\Surgicare\Patient\GuideProgressRepository;
use App\Support\Surgicare\Patient\PatientPortalIdentity;
use App\Support\Surgicare\Patient\PatientPortalMetaRepository;
use Illuminate\View\View;

final class PatientPortalDashboardController extends Controller
{
    public function __invoke(
        GuideProgressRepository $progressRepository,
        PatientPortalMetaRepository $portalMeta,
    ): View {
        $patient = PatientPortalIdentity::patientForUser();
        $summary = $progressRepository->completionSummary($patient);

        return view('apps.surgicare.patient.dashboard', [
            'content' => $portalMeta->dashboardPage(),
            'featureCards' => $portalMeta->featureCards(),
            'nextStep' => $portalMeta->nextStepRecommendation($summary),
            'readiness' => $progressRepository->operativeReadinessPresentation($patient, $summary),
            'familyReadiness' => $progressRepository->familyReadinessPresentation($patient, $summary),
            'summary' => $summary,
            'patient' => $patient->toPortalContext(),
            'portalMeta' => $portalMeta,
            'showWelcomeAlert' => ! session('surgicare_portal_welcome_dismissed', false),
        ]);
    }
}
