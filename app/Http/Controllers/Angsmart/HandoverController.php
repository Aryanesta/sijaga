<?php

namespace App\Http\Controllers\Angsmart;

use App\Http\Controllers\Controller;
use App\Support\Angsmart\AngsmartPatientRepository;
use App\Support\Angsmart\HandoverPatientDetailPresenter;
use App\Support\Angsmart\ShiftReportRepository;
use App\Support\Integration\IntegrationNurseListRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

final class HandoverController extends Controller
{
    public function __invoke(
        AngsmartPatientRepository $patients,
        ShiftReportRepository $shiftReports,
        HandoverPatientDetailPresenter $details,
        IntegrationNurseListRepository $nurses,
    ): View {
        $patientRows = $patients->patientsForFrontend();

        $history = $shiftReports->handoverHistory();
        $detailMap = $details->detailsBySlug();

        foreach ($history as $index => $row) {
            $slug = $row['patient_slug'];
            if (isset($detailMap[$slug]['summary'])) {
                $history[$index]['care_summary'] = $detailMap[$slug]['summary'];
            }
        }

        $historyForJs = array_map(function (array $row): array {
            unset($row['status']);

            return $row;
        }, $history);

        return view('apps.angsmart.handover.index', [
            'patients' => $patientRows,
            'handoverDetails' => $detailMap,
            'handoverHistory' => $history,
            'handoverHistoryForJs' => $historyForJs,
            'handoverLastBySlug' => $shiftReports->lastHandoverBySlug(),
            'defaultPatientSlug' => (string) request()->query('patient', ''),
            'defaultCurrentNurse' => Auth::user()->name,
            'registeredNurses' => $nurses->registeredNurseNames(),
            'activeTab' => request()->query('tab', 'handover'),
        ]);
    }
}
