<?php

namespace App\Http\Controllers\Ansafe;

use App\Http\Controllers\Ansafe\Concerns\ResolvesAnsafePatient;
use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Support\Ansafe\Patient\FamilyMonitoringChecklistRepository;
use App\Support\Ansafe\PatientEngagementRepository;
use Illuminate\View\View;

final class FamilyMonitoringController extends Controller
{
    use ResolvesAnsafePatient;

    public function __invoke(
        string $patient,
        PatientEngagementRepository $engagements,
        FamilyMonitoringChecklistRepository $checklist,
    ): View {
        $record = $this->resolvePatient($patient);

        $model = Patient::query()->where('slug', $patient)->with('activeAdmission')->firstOrFail();
        $monitoringSummary = $checklist->progressSummaryForPatient($model);

        return view('apps.ansafe.patients.family-monitoring', [
            'patient' => $record,
            'educationHistory' => $engagements->educationHistoryRows($model),
            'teachBackRows' => $engagements->teachBackMonitoringRows($model),
            'monitoringSummary' => $monitoringSummary,
        ]);
    }
}
