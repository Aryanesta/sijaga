<?php

namespace App\Http\Controllers\Ansafe\Patient;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Support\Ansafe\AnsafeDemoData;
use App\Support\Ansafe\AnsafePatientPresenter;
use App\Support\Ansafe\EducationVideoRepository;
use App\Support\Ansafe\PatientEngagementRepository;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class PatientPortalController extends Controller
{
    /**
     * Render the ANSafe patient portal (education videos and engagement only).
     */
    public function __invoke(
        Request $request,
        EducationVideoRepository $videos,
        PatientEngagementRepository $engagements,
    ): View {
        $patientId = $request->user()?->patient_id;

        if ($patientId === null) {
            abort(403);
        }

        $patient = Patient::query()->findOrFail($patientId);

        $portalVideos = $videos->videosForPatientPortal();

        return view('apps.ansafe.patient.index', [
            'patient' => AnsafePatientPresenter::forPatientPortal($patient),
            'categories' => AnsafeDemoData::educationCategories(),
            'videos' => array_merge($portalVideos['pasien'], $portalVideos['keluarga']),
            'understoodVideoIds' => $engagements->understoodKeys($patient),
        ]);
    }
}
