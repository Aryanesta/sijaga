<?php

namespace App\Http\Controllers\Surgicare;

use App\Enums\Surgicare\GuideType;
use App\Http\Controllers\Controller;
use App\Support\Hospital\PatientPortalWriteAccess;
use App\Support\Surgicare\Patient\GuideProgressRepository;
use App\Support\Surgicare\Patient\PatientGuideContentRepository;
use App\Support\Surgicare\Patient\PatientGuideTrack;
use App\Support\Surgicare\Patient\PatientPortalIdentity;
use Illuminate\View\View;

final class PatientPostOpGuideController extends Controller
{
    public function __invoke(
        PatientGuideContentRepository $contentRepository,
        GuideProgressRepository $progressRepository,
    ): View {
        $patient = PatientPortalIdentity::patientForUser();
        $log = $patient->guideLogFor(GuideType::PostOp);

        return view('apps.surgicare.patient.post-operative', [
            'page' => $contentRepository->educationPage(GuideType::PostOp),
            'track' => PatientGuideTrack::PostOp->value,
            'progress' => $progressRepository->get($patient),
            'masterChecklistKeys' => $contentRepository->masterChecklistItemKeys(GuideType::PostOp),
            'checklistSaveUrl' => route('apps.surgicare.patient.checklist.store'),
            'checklistFinalizeUrl' => route('apps.surgicare.patient.checklist.finalize'),
            'checklistLocked' => $log->checklist_status === 'COMPLETED',
            'checklistReadOnly' => ! PatientPortalWriteAccess::canWrite($patient),
        ]);
    }
}
