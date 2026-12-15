<?php

namespace App\View\Components;

use App\Support\Surgicare\Patient\GuideProgressRepository;
use App\Support\Surgicare\Patient\PatientPortalIdentity;
use App\Support\Surgicare\Patient\PatientPortalMetaRepository;
use App\Support\Surgicare\Patient\PatientQuizRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;
use Illuminate\View\View;

class SurgicarePatientLayout extends Component
{
    /**
     * @var array<string, mixed>|null
     */
    public ?array $portalPatient = null;

    /**
     * @var array<string, bool>|null
     */
    public ?array $portalSummary = null;

    public ?PatientPortalMetaRepository $portalMeta = null;

    /**
     * @var list<array<string, mixed>>|null
     */
    public ?array $portalNavItems = null;

    /**
     * @var list<array<string, mixed>>|null
     */
    public ?array $journeyProgressSegments = null;

    public ?string $journeyCurrentStepKey = null;

    public bool $showJourneyProgressNav = false;

    public function __construct(
        public ?string $breadcrumb = null,
        public ?string $activeNav = null,
        public bool $showPortalNav = false,
        public ?string $pageTitle = null,
        public ?string $journeyStepKeyOverride = null,
    ) {
        $user = Auth::user();

        if ($user !== null && $user->isPatient() && $user->patient_id !== null) {
            $patient = PatientPortalIdentity::patientForUser($user);
            $progressRepository = app(GuideProgressRepository::class);
            $this->portalPatient = $patient->toPortalContext();
            $this->portalMeta = app(PatientPortalMetaRepository::class);
            $this->portalSummary = $progressRepository->completionSummary($patient);
            $this->portalNavItems = $this->portalMeta->navigationItems($this->portalSummary);

            $journeyNavKeys = ['pre_op', 'post_op', 'understanding-check'];
            $this->showJourneyProgressNav = in_array($activeNav, $journeyNavKeys, true);

            if ($this->showJourneyProgressNav) {
                $evaluationPhase = app(PatientQuizRepository::class)->resolveEvaluationPhase($patient);
                $this->journeyProgressSegments = $progressRepository->journeyProgressSegments($this->portalSummary);
                $this->journeyCurrentStepKey = $this->journeyStepKeyOverride
                    ?? GuideProgressRepository::journeyCurrentStepKeyForActiveNav(
                        $activeNav,
                        $evaluationPhase,
                    );
            }

            view()->share([
                'surgicarePortalPatient' => $this->portalPatient,
                'surgicarePortalSummary' => $this->portalSummary,
                'surgicarePortalMeta' => $this->portalMeta,
                'surgicarePortalNavItems' => $this->portalNavItems,
                'surgicareJourneyProgressSegments' => $this->journeyProgressSegments,
                'surgicareJourneyCurrentStepKey' => $this->journeyCurrentStepKey,
                'surgicareShowJourneyProgressNav' => $this->showJourneyProgressNav,
            ]);
        }
    }

    public function render(): View
    {
        return view('layouts.surgicare-patient');
    }
}
