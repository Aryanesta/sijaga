<?php

namespace App\Support\Angsmart;

use App\Enums\Angsmart\DbNursingCareStatus;
use App\Enums\Angsmart\NursingCareStatus;
use App\Models\NursingCare;
use App\Models\Patient;
use App\Support\Ansafe\AnsafePatientPresenter;
use App\Support\Hospital\ActivePatientListRepository;
use App\Support\Hospital\PatientListPagination;
use Illuminate\Support\Collection;

final class AngsmartPatientRepository
{
    public function __construct(
        private readonly ActivePatientListRepository $activePatients,
        private readonly NursingCareRepository $nursingCare,
    ) {}

    /**
     * @return array{
     *     total: int,
     *     menunggu_tindakan: int,
     *     dalam_asuhan: int,
     *     tindakan_selesai: int
     * }
     */
    public function dashboardStats(): array
    {
        $breakdown = $this->careStatusBreakdown();

        return [
            'total' => $breakdown['total'],
            'menunggu_tindakan' => $breakdown['menunggu_tindakan'],
            'dalam_asuhan' => $breakdown['dalam_asuhan'],
            'tindakan_selesai' => $breakdown['tindakan_selesai'],
        ];
    }

    /**
     * @return array{
     *     total: int,
     *     menunggu_tindakan: int,
     *     dalam_asuhan: int,
     *     tindakan_selesai: int,
     *     segments: list<array{key: string, label: string, count: int, percent: int, tone: string}>
     * }
     */
    public function careStatusBreakdown(): array
    {
        $menungguTindakan = 0;
        $dalamAsuhan = 0;
        $tindakanSelesai = 0;

        $patients = $this->activePatientsWithNursingCares();

        foreach ($patients as $patient) {
            match ($this->nursingCare->patientCareStatus($patient)) {
                NursingCareStatus::MenungguTindakan => $menungguTindakan++,
                NursingCareStatus::DalamAsuhan => $dalamAsuhan++,
                NursingCareStatus::TindakanSelesai => $tindakanSelesai++,
            };
        }

        $total = $patients->count();

        $percent = static function (int $count, int $denominator): int {
            if ($denominator <= 0) {
                return 0;
            }

            return (int) round(($count / $denominator) * 100);
        };

        return [
            'total' => $total,
            'menunggu_tindakan' => $menungguTindakan,
            'dalam_asuhan' => $dalamAsuhan,
            'tindakan_selesai' => $tindakanSelesai,
            'segments' => [
                [
                    'key' => 'menunggu_tindakan',
                    'label' => NursingCareStatus::MenungguTindakan->label(),
                    'count' => $menungguTindakan,
                    'percent' => $percent($menungguTindakan, $total),
                    'tone' => NursingCareStatus::MenungguTindakan->badgeTone(),
                ],
                [
                    'key' => 'dalam_asuhan',
                    'label' => NursingCareStatus::DalamAsuhan->label(),
                    'count' => $dalamAsuhan,
                    'percent' => $percent($dalamAsuhan, $total),
                    'tone' => NursingCareStatus::DalamAsuhan->badgeTone(),
                ],
                [
                    'key' => 'tindakan_selesai',
                    'label' => NursingCareStatus::TindakanSelesai->label(),
                    'count' => $tindakanSelesai,
                    'percent' => $percent($tindakanSelesai, $total),
                    'tone' => NursingCareStatus::TindakanSelesai->badgeTone(),
                ],
            ],
        ];
    }

    /**
     * @return Collection<int, Patient>
     */
    private function activePatientsWithNursingCares(): Collection
    {
        return $this->activePatients->activePatientsQuery()
            ->with([
                'activeAdmission',
                'nursingCares' => function ($query): void {
                    $query->whereIn('patient_admission_id', function ($sub): void {
                        $sub->select('id')
                            ->from('patient_admissions')
                            ->whereColumn('patient_id', 'nursing_cares.patient_id')
                            ->where('status', 'active');
                    });
                },
            ])
            ->get();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function patientsWithCareStatus(NursingCareStatus $status): array
    {
        return $this->activePatientsWithNursingCares()
            ->map(fn (Patient $patient): array => $this->presentPatient($patient))
            ->filter(fn (array $row): bool => $row['care_status'] === $status->value)
            ->values()
            ->all();
    }

    /**
     * @return list<array{slug: string, name: string, care_status_label: string, care_status_tone: string}>
     */
    public function menungguTindakanSidebar(int $limit = 8): array
    {
        $status = NursingCareStatus::MenungguTindakan;

        return collect($this->patientsWithCareStatus($status))
            ->take($limit)
            ->map(fn (array $row): array => [
                'slug' => $row['slug'],
                'name' => $row['name'],
                'care_status_label' => $status->label(),
                'care_status_tone' => $status->badgeTone(),
            ])
            ->values()
            ->all();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function patientsForFrontend(): array
    {
        return $this->paginatedForFrontend(1, null)['data'];
    }

    /**
     * @return array{data: list<array<string, mixed>>, meta: array{current_page: int, last_page: int, per_page: int, total: int}}
     */
    public function paginatedForFrontend(int $page, ?string $search): array
    {
        $query = $this->activePatients->activePatientsQuery()->with([
            'activeAdmission',
            'nursingCares' => function ($query): void {
                $query->whereIn('patient_admission_id', function ($sub): void {
                    $sub->select('id')
                        ->from('patient_admissions')
                        ->whereColumn('patient_id', 'nursing_cares.patient_id')
                        ->where('status', 'active');
                });
            },
        ]);

        $paginator = PatientListPagination::paginate($query, $page, $search);

        $data = $paginator->getCollection()
            ->map(fn (Patient $patient): array => $this->presentPatient($patient))
            ->values()
            ->all();

        return PatientListPagination::envelope($data, $paginator);
    }

    public function findBySlug(string $slug): ?Patient
    {
        return Patient::query()->where('slug', $slug)->first();
    }

    /**
     * @return array{
     *     diagnosis: string,
     *     procedure: string,
     *     care_phase_label: string,
     *     room: string,
     *     bed: string
     * }
     */
    public function episodeClinicalFields(Patient $patient): array
    {
        $patient->loadMissing('activeAdmission');

        $admission = $patient->activeAdmission;
        $roomBedSource = $admission?->room_bed ?? $patient->room_bed ?? '';
        $roomBed = AnsafePatientPresenter::parseRoomBed($roomBedSource);

        return [
            'diagnosis' => $admission?->diagnosis ?? $patient->diagnosis ?? '—',
            'procedure' => $admission?->procedure_type ?? $patient->procedure_type ?? '—',
            'care_phase_label' => $patient->phase_status->label(),
            'room' => $roomBed['room'],
            'bed' => $roomBed['bed'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function presentPatient(Patient $patient): array
    {
        $clinical = $this->episodeClinicalFields($patient);
        $roomBed = ['room' => $clinical['room'], 'bed' => $clinical['bed']];
        $latestCare = $patient->nursingCares
            ->sortByDesc(fn (NursingCare $care) => $care->updated_at ?? $care->created_at)
            ->first();
        $careStatusDb = $latestCare?->care_status;

        $careStatusEnum = $this->nursingCare->patientCareStatus($patient);

        return [
            'slug' => $patient->slug,
            'name' => $patient->name,
            'medical_record' => $patient->medical_record_no,
            'age' => (int) $patient->date_of_birth->age,
            'room' => $roomBed['room'],
            'bed' => $roomBed['bed'],
            'diagnosis' => $clinical['diagnosis'],
            'care_phase' => $patient->phase_status->value,
            'care_phase_label' => $clinical['care_phase_label'],
            'care_status' => $careStatusEnum->value,
            'procedure' => $clinical['procedure'],
            'needs_handover' => $careStatusDb === DbNursingCareStatus::NeedsHandover,
        ];
    }
}
