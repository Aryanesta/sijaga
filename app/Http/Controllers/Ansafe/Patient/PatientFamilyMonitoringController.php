<?php

namespace App\Http\Controllers\Ansafe\Patient;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Support\Ansafe\AnsafePatientPresenter;
use App\Support\Ansafe\Patient\FamilyMonitoringChecklistRepository;
use App\Support\Ansafe\Patient\FamilyMonitoringContentRepository;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class PatientFamilyMonitoringController extends Controller
{
    /**
     * Render the family monitoring education page for the logged-in patient portal user.
     */
    public function __invoke(
        Request $request,
        FamilyMonitoringContentRepository $content,
        FamilyMonitoringChecklistRepository $checklists,
    ): View {
        $patientId = $request->user()?->patient_id;

        if ($patientId === null) {
            abort(403);
        }

        $patient = Patient::query()->with('activeAdmission')->findOrFail($patientId);
        $portalPatient = AnsafePatientPresenter::forPatientPortal($patient);
        $checkedMap = $checklists->checkedMapForPatient($patient);

        return view('apps.ansafe.patient.family-monitoring', [
            'patient' => $portalPatient,
            'page' => $content->publishedPage(),
            'allChecklistItemIds' => $content->allActiveItemKeys(),
            'blockChecklistIds' => $content->itemKeysBySectionKey(),
            'initialChecked' => $checkedMap,
            'checklistSaveUrl' => route('apps.ansafe.patient.family-monitoring.checklist.store'),
            'checklistReadOnly' => ! $checklists->canWriteForPatient($patient),
        ]);
    }
}
