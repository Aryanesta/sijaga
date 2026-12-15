<?php

namespace App\Http\Controllers\Surgicare;

use App\Enums\Surgicare\GuideType;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Surgicare\Concerns\ResolvesPatientBySlug;
use App\Support\Surgicare\Patient\GuideProgressRepository;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class PatientAccountMonitoringController extends Controller
{
    use ResolvesPatientBySlug;

    public function index(GuideProgressRepository $progressRepository): View
    {
        return view('apps.surgicare.monitoring.index', [
            'rows' => $progressRepository->monitoringRows(),
        ]);
    }

    public function preOperativeChecklist(string $patient, GuideProgressRepository $progressRepository): View
    {
        $record = $this->resolvePatientBySlug($patient);

        return view('apps.surgicare.monitoring.checklist-detail', [
            'detail' => $progressRepository->checklistMonitoringDetail($record, GuideType::PreOp),
        ]);
    }

    public function postOperativeChecklist(string $patient, GuideProgressRepository $progressRepository): View
    {
        $record = $this->resolvePatientBySlug($patient);

        return view('apps.surgicare.monitoring.checklist-detail', [
            'detail' => $progressRepository->checklistMonitoringDetail($record, GuideType::PostOp),
        ]);
    }

    public function familyChecklist(string $patient, GuideProgressRepository $progressRepository): View
    {
        $record = $this->resolvePatientBySlug($patient);

        return view('apps.surgicare.monitoring.checklist-detail', [
            'detail' => $progressRepository->checklistMonitoringDetail($record, GuideType::Family),
        ]);
    }

    public function understandingCheck(string $patient, Request $request, GuideProgressRepository $progressRepository): View
    {
        $record = $this->resolvePatientBySlug($patient);
        $quizTab = $request->query('tab') === 'post' ? 'post' : 'pre';

        return view('apps.surgicare.monitoring.understanding-check', [
            'detail' => $progressRepository->quizMonitoringDetail($record, $quizTab),
        ]);
    }
}
