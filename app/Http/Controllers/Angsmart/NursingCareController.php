<?php

namespace App\Http\Controllers\Angsmart;

use App\Http\Controllers\Angsmart\Concerns\ResolvesAngsmartPatient;
use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Support\Angsmart\AngsmartDemoData;
use App\Support\Angsmart\AngsmartPatientRepository;
use App\Support\Angsmart\NursingCareRepository;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class NursingCareController extends Controller
{
    use ResolvesAngsmartPatient;

    public function __construct(
        private readonly NursingCareRepository $nursingCareRepository,
    ) {}

    public function index(AngsmartPatientRepository $repository, Request $request): View
    {
        $initialSlug = $request->query('patient');
        $patient = null;
        $patientSlug = null;

        if (is_string($initialSlug) && $initialSlug !== '') {
            $model = $repository->findBySlug($initialSlug);
            if ($model !== null) {
                $patient = $repository->presentPatient($model);
                $patientSlug = $initialSlug;
            }
        }

        return $this->renderNursingCareView(
            patients: $repository->patientsForFrontend(),
            patient: $patient,
            patientSlug: $patientSlug,
            activeTab: $this->normalizeTab($request->query('tab', 'input')),
        );
    }

    public function __invoke(string $patient, AngsmartPatientRepository $repository, Request $request): View
    {
        $record = $this->resolveAngsmartPatient($patient);

        return $this->renderNursingCareView(
            patients: $repository->patientsForFrontend(),
            patient: $record,
            patientSlug: $patient,
            activeTab: $this->normalizeTab($request->query('tab', 'input')),
        );
    }

    public function panel(string $patient, Request $request): View
    {
        $record = $this->resolveAngsmartPatient($patient);

        return $this->patientPanelView(
            patient: $record,
            patientSlug: $patient,
            activeTab: $this->normalizeTab($request->query('tab', 'input')),
        );
    }

    /**
     * @param  list<array<string, mixed>>  $patients
     * @param  array<string, mixed>|null  $patient
     */
    private function renderNursingCareView(
        array $patients,
        ?array $patient,
        ?string $patientSlug,
        string $activeTab,
    ): View {
        $initialPanelHtml = null;
        if ($patient !== null && $patientSlug !== null) {
            $initialPanelHtml = $this->patientPanelView(
                patient: $patient,
                patientSlug: $patientSlug,
                activeTab: $activeTab,
            )->render();
        }

        return view('apps.angsmart.nursing-care.show', [
            'patients' => $patients,
            'initialSlug' => $patientSlug,
            'initialPanelHtml' => $initialPanelHtml,
            'initialTab' => $activeTab,
            'panelUrlTemplate' => route('apps.angsmart.patients.nursing-care.panel', ['patient' => '__SLUG__'], false),
        ]);
    }

    /**
     * @param  array<string, mixed>  $patient
     */
    private function patientPanelView(array $patient, string $patientSlug, string $activeTab): View
    {
        $model = Patient::query()->where('slug', $patientSlug)->firstOrFail();

        return view('apps.angsmart.nursing-care.partials.patient-panel', [
            'patient' => $patient,
            'patientSlug' => $patientSlug,
            'actionsJson' => $this->nursingCareRepository->actionsForPatientJson($model),
            'actionListOptions' => [
                'updateUrlTemplate' => route('apps.angsmart.patients.nursing-care.update', [
                    'patient' => $patientSlug,
                    'nursingCare' => '__ID__',
                ], false),
                'destroyUrlTemplate' => route('apps.angsmart.patients.nursing-care.destroy', [
                    'patient' => $patientSlug,
                    'nursingCare' => '__ID__',
                ], false),
            ],
            'actionTypes' => AngsmartDemoData::nursingActionTypeOptions(),
            'activeTab' => $activeTab,
            'monitoringRows' => $this->nursingCareRepository->monitoringRowsForPatient($model),
            'historyRows' => $this->nursingCareRepository->historyRowsForPatient($model),
        ]);
    }

    private function normalizeTab(mixed $tab): string
    {
        $value = is_string($tab) ? $tab : 'input';

        if ($value === 'diagnosis') {
            return 'input';
        }

        return in_array($value, ['input', 'monitoring', 'history'], true) ? $value : 'input';
    }
}
