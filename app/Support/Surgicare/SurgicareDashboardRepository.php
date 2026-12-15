<?php

namespace App\Support\Surgicare;

use App\Enums\PatientCarePhase;
use App\Models\Patient;
use App\Support\Hospital\ActivePatientListRepository;
use App\Support\Hospital\PatientListPagination;
use App\Support\Surgicare\Patient\GuideProgressRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

final class SurgicareDashboardRepository
{
    public function __construct(
        private readonly ActivePatientListRepository $activePatients,
        private readonly SurgicarePatientListRepository $patientList,
        private readonly GuideProgressRepository $guideProgress,
    ) {}

    /**
     * @return array{
     *     total_bedah: int,
     *     inpatient_care: int,
     *     alert_aktif: int,
     *     pasien_baca_guide: int
     * }
     */
    public function stats(): array
    {
        $patients = $this->activePatientsWithRelations();

        $incompleteCount = 0;
        $preOpCompleteCount = 0;

        foreach ($patients as $patient) {
            if ($this->hasIncompleteGuide($patient)) {
                $incompleteCount++;
            }

            if ($this->guideProgress->completionSummary($patient)['pre_op_complete']) {
                $preOpCompleteCount++;
            }
        }

        return [
            'total_bedah' => $patients->count(),
            'inpatient_care' => $patients
                ->where('phase_status', PatientCarePhase::InpatientCare)
                ->count(),
            'alert_aktif' => $incompleteCount,
            'pasien_baca_guide' => $preOpCompleteCount,
        ];
    }

    /**
     * Active in-patients who have not finished pre-op, post-op, and family education guides.
     *
     * @return list<array{
     *     name: string,
     *     medical_record: string,
     *     procedure: string,
     *     care_phase_label: string,
     *     status_label: string,
     *     status_tone: string,
     *     guide_warning: string|null
     * }>
     */
    public function incompleteGuidePatients(): array
    {
        return $this->incompleteGuidePatientRows()->values()->all();
    }

    /**
     * @return array{
     *     data: list<array<string, mixed>>,
     *     meta: array{current_page: int, last_page: int, per_page: int, total: int}
     * }
     */
    public function paginatedIncompleteGuidePatients(int $page): array
    {
        $page = max(1, $page);
        $all = $this->incompleteGuidePatientRows();
        $perPage = PatientListPagination::perPage();
        $total = $all->count();
        $items = $all->forPage($page, $perPage)->values()->all();

        $paginator = new LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $page,
        );

        return PatientListPagination::envelope($items, $paginator);
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function incompleteGuidePatientRows(): Collection
    {
        return $this->activePatientsWithRelations()
            ->filter(fn (Patient $patient): bool => $this->hasIncompleteGuide($patient))
            ->sortBy('name')
            ->map(fn (Patient $patient): array => $this->patientList->dashboardRow($patient))
            ->values();
    }

    /**
     * @return Collection<int, Patient>
     */
    private function activePatientsWithRelations(): Collection
    {
        return $this->activePatients
            ->activePatientsQuery()
            ->with(['guideLogs', 'activeAdmission'])
            ->get();
    }

    private function hasIncompleteGuide(Patient $patient): bool
    {
        $summary = $this->guideProgress->completionSummary($patient);

        return ! ($summary['pre_op_complete']
            && $summary['post_op_complete']
            && $summary['family_complete']);
    }
}
