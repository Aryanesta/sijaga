<?php

namespace App\Http\Controllers\Surgicare;

use App\Http\Controllers\Controller;
use App\Support\Surgicare\Patient\PatientGuideContentAdminRepository;
use App\Support\Surgicare\Patient\PatientGuideTrack;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class PatientGuideContentController extends Controller
{
    /**
     * Display the guide content management UI for nurse staff.
     */
    public function index(Request $request, PatientGuideContentAdminRepository $catalog): View
    {
        $track = PatientGuideTrack::tryFrom((string) $request->query('track', PatientGuideTrack::PreOp->value))
            ?? PatientGuideTrack::PreOp;

        return view('apps.surgicare.guide-content.index', [
            'activeTrack' => $track->value,
            'isFamilyGuide' => $track === PatientGuideTrack::Family,
            'catalog' => $catalog->catalog($track->guideType()),
            'tabs' => [
                PatientGuideTrack::PreOp->value => [
                    'label' => 'Pre-Operasi',
                    'href' => route('apps.surgicare.guide-content.index', ['track' => PatientGuideTrack::PreOp->value]),
                ],
                PatientGuideTrack::PostOp->value => [
                    'label' => 'Post-Operasi',
                    'href' => route('apps.surgicare.guide-content.index', ['track' => PatientGuideTrack::PostOp->value]),
                ],
                PatientGuideTrack::Family->value => [
                    'label' => 'Keluarga',
                    'href' => route('apps.surgicare.guide-content.index', ['track' => PatientGuideTrack::Family->value]),
                ],
            ],
        ]);
    }
}
