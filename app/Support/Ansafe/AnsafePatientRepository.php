<?php

namespace App\Support\Ansafe;

use App\Models\EducationVideo;
use App\Models\EducationVideoEngagement;
use App\Models\Patient;
use App\Support\Ansafe\Patient\FamilyMonitoringChecklistRepository;
use App\Support\Hospital\ActivePatientListRepository;
use App\Support\Hospital\PatientListPagination;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

final class AnsafePatientRepository
{
    public function __construct(
        private readonly ActivePatientListRepository $activePatients,
        private readonly FamilyMonitoringChecklistRepository $familyMonitoringChecklist,
        private readonly PatientEngagementRepository $patientEngagements,
    ) {}

    /**
     * @return array{
     *     total: int,
     *     education_pending: int,
     *     family_checklist_complete: int,
     *     published_video_count: int,
     * }
     */
    public function dashboardStats(): array
    {
        $patients = $this->activePatients->activePatientsQuery()
            ->with('activeAdmission')
            ->get();

        $total = $patients->count();
        $activeIds = $patients->pluck('id');
        $withEngagement = EducationVideoEngagement::query()
            ->whereIn('patient_id', $activeIds)
            ->whereIn('patient_admission_id', function ($query) use ($activeIds): void {
                $query->select('id')
                    ->from('patient_admissions')
                    ->whereIn('patient_id', $activeIds)
                    ->where('status', 'active');
            })
            ->distinct('patient_id')
            ->count('patient_id');
        $educationPending = max(0, $total - $withEngagement);

        $familySummaries = $this->familyMonitoringChecklist->progressSummariesForPatients($patients);
        $familyChecklistComplete = collect($familySummaries)
            ->filter(fn (array $summary): bool => ($summary['status'] ?? '') === 'complete')
            ->count();

        $publishedVideoCount = EducationVideo::query()
            ->where('is_published', true)
            ->count();

        return [
            'total' => $total,
            'education_pending' => $educationPending,
            'family_checklist_complete' => $familyChecklistComplete,
            'published_video_count' => $publishedVideoCount,
        ];
    }

    /**
     * @return array{data: list<array<string, mixed>>, meta: array{current_page: int, last_page: int, per_page: int, total: int}}
     */
    public function paginatedForDashboardTable(int $page = 1): array
    {
        return $this->paginatedForPatientListPage($page, null, 'Semua Kamar');
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function forPatientListPage(): array
    {
        return $this->paginatedForPatientListPage(1, null, 'Semua Kamar')['data'];
    }

    /**
     * @return array{data: list<array<string, mixed>>, meta: array{current_page: int, last_page: int, per_page: int, total: int}}
     */
    public function paginatedForPatientListPage(int $page, ?string $search, string $room): array
    {
        $query = $this->baseQuery();

        if ($room !== 'Semua Kamar' && $room !== '') {
            $query->where(function (Builder $inner) use ($room): void {
                $inner->where('room_bed', 'like', '%'.$room.'%')
                    ->orWhereHas('activeAdmission', fn (Builder $admission): Builder => $admission->where('room_bed', 'like', '%'.$room.'%'));
            });
        }

        $paginator = PatientListPagination::paginate($query, $page, $search);

        $data = $this->mapPatients($paginator->getCollection());

        return PatientListPagination::envelope($data, $paginator);
    }

    /**
     * @return list<array{slug: string, name: string, medical_record: string, bed: string}>
     */
    public function patientsForPicker(): array
    {
        return $this->baseQuery()
            ->get()
            ->map(function (Patient $patient): array {
                $roomBed = AnsafePatientPresenter::parseRoomBed($patient->room_bed ?? '');

                return [
                    'slug' => $patient->slug,
                    'name' => $patient->name,
                    'medical_record' => $patient->medical_record_no,
                    'bed' => $roomBed['bed'],
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function searchForDashboard(string $term): array
    {
        $term = trim($term);
        if ($term === '') {
            return [];
        }

        $like = '%'.$term.'%';

        return $this->mapPatients(
            $this->baseQuery()
                ->where(function (Builder $query) use ($like): void {
                    $query->where('name', 'like', $like)
                        ->orWhere('medical_record_no', 'like', $like)
                        ->orWhere('diagnosis', 'like', $like)
                        ->orWhere('room_bed', 'like', $like);
                })
                ->limit(50)
                ->get(),
        );
    }

    /**
     * @return list<string>
     */
    public function roomFilterOptions(): array
    {
        $rooms = $this->baseQuery()
            ->get()
            ->map(function (Patient $patient): string {
                $roomBed = AnsafePatientPresenter::parseRoomBed(
                    $patient->activeAdmission?->room_bed ?? $patient->room_bed ?? '',
                );

                return $roomBed['room'];
            })
            ->filter(fn (string $room): bool => $room !== '' && $room !== '—')
            ->unique()
            ->sort()
            ->values()
            ->all();

        return array_merge(['Semua Kamar'], $rooms);
    }

    /**
     * @param  Collection<int, Patient>  $patients
     * @return list<array<string, mixed>>
     */
    private function mapPatients(Collection $patients): array
    {
        $familySummaries = $this->familyMonitoringChecklist->progressSummariesForPatients($patients);
        $educationSummaries = $this->patientEngagements->educationVideoProgressSummariesForPatients($patients);

        return $patients
            ->map(function (Patient $patient) use ($familySummaries, $educationSummaries): array {
                $familySummary = $familySummaries[$patient->id] ?? [
                    'status' => 'not_started',
                    'label' => 'Belum dimulai',
                    'percent' => 0,
                ];

                $educationSummary = $educationSummaries[$patient->id] ?? [
                    'watched' => 0,
                    'total' => 0,
                    'percent' => 0,
                    'status' => 'not_started',
                    'label' => 'Belum dimulai',
                ];

                $row = AnsafePatientPresenter::forTableWithFamilyMonitoring($patient, $familySummary);

                return AnsafePatientPresenter::withEducationVideoProgress($row, $educationSummary);
            })
            ->values()
            ->all();
    }

    /**
     * @return Builder<Patient>
     */
    private function baseQuery(): Builder
    {
        return $this->activePatients->activePatientsQuery()
            ->with(['activeAdmission']);
    }
}
