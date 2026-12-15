<?php

namespace App\Http\Controllers\Surgicare;

use App\Http\Controllers\Controller;
use App\Support\Surgicare\Patient\PatientGuideQuizAdminRepository;
use App\Support\Surgicare\Patient\PatientGuideTrack;
use App\Support\Surgicare\Patient\UnderstandingCheckPhase;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class PatientGuideQuizController extends Controller
{
    /**
     * Display the understanding-check quiz management UI for nurse staff.
     */
    public function index(Request $request, PatientGuideQuizAdminRepository $catalog): View
    {
        $track = match ((string) $request->query('track', PatientGuideTrack::PreOp->value)) {
            PatientGuideTrack::PostOp->value => PatientGuideTrack::PostOp,
            default => PatientGuideTrack::PreOp,
        };

        $phase = $track === PatientGuideTrack::PostOp
            ? UnderstandingCheckPhase::PostOperative
            : UnderstandingCheckPhase::PreOperative;

        $defaultReviewRoute = match ($phase) {
            UnderstandingCheckPhase::PreOperative => 'apps.surgicare.patient.pre-operative',
            UnderstandingCheckPhase::PostOperative => 'apps.surgicare.patient.post-operative',
        };

        return view('apps.surgicare.guide-quiz.index', [
            'activeTrack' => $track->value,
            'defaultReviewRoute' => $defaultReviewRoute,
            'catalog' => $catalog->catalog($track->guideType(), $defaultReviewRoute),
            'tabs' => [
                PatientGuideTrack::PreOp->value => [
                    'label' => 'Pre-Operasi',
                    'href' => route('apps.surgicare.guide-quiz.index', ['track' => PatientGuideTrack::PreOp->value]),
                ],
                PatientGuideTrack::PostOp->value => [
                    'label' => 'Post-Operasi',
                    'href' => route('apps.surgicare.guide-quiz.index', ['track' => PatientGuideTrack::PostOp->value]),
                ],
            ],
        ]);
    }
}
