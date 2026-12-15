<?php

namespace App\Http\Controllers\Surgicare;

use App\Http\Controllers\Controller;
use App\Support\Surgicare\Patient\GuideProgressRepository;
use App\Support\Surgicare\Patient\PatientPortalIdentity;
use App\Support\Surgicare\Patient\PatientQuizRepository;
use App\Support\Surgicare\Patient\UnderstandingCheckPhase;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class PatientUnderstandingCheckController extends Controller
{
    public function legacyRedirect(Request $request, GuideProgressRepository $progressRepository): RedirectResponse
    {
        $patient = PatientPortalIdentity::patientForUser();
        $summary = $progressRepository->completionSummary($patient);

        $route = 'apps.surgicare.patient.understanding-check.pre-operative';

        if ($request->query('tab') === 'post' && $summary['pre_op_quiz_complete']) {
            $route = 'apps.surgicare.patient.understanding-check.post-operative';
        }

        return redirect()->route($route, [], 301);
    }

    public function preOperative(
        GuideProgressRepository $progressRepository,
        PatientQuizRepository $quizRepository,
    ): View {
        return $this->show(UnderstandingCheckPhase::PreOperative, $progressRepository, $quizRepository);
    }

    public function postOperative(
        GuideProgressRepository $progressRepository,
        PatientQuizRepository $quizRepository,
    ): View {
        return $this->show(UnderstandingCheckPhase::PostOperative, $progressRepository, $quizRepository);
    }

    private function show(
        UnderstandingCheckPhase $pagePhase,
        GuideProgressRepository $progressRepository,
        PatientQuizRepository $quizRepository,
    ): View {
        $patient = PatientPortalIdentity::patientForUser();
        $progress = $progressRepository->get($patient);
        $summary = $progressRepository->completionSummary($patient);
        $evaluationPhase = $quizRepository->resolveEvaluationPhase($patient);
        $phaseData = $quizRepository->understandingCheckForPhase(
            $patient,
            $progress,
            $summary,
            $pagePhase,
            $evaluationPhase,
        );

        $journeyStepKey = GuideProgressRepository::journeyStepKeyForPhase($pagePhase);

        return view('apps.surgicare.patient.understanding-check', [
            'intro' => $quizRepository->intro(),
            'disclaimer' => $quizRepository->disclaimer(),
            'finalMessages' => $quizRepository->finalMessagesForPhase($pagePhase),
            'phaseData' => $phaseData,
            'submitUrl' => route('apps.surgicare.patient.understanding-check.store'),
            'pageTitle' => GuideProgressRepository::portalQuizPageTitleForJourneyKey($journeyStepKey),
            'journeyStepKey' => $journeyStepKey,
        ]);
    }
}
