<?php

namespace App\Support\Ansafe\Patient;

use App\Exceptions\Integration\ClosedPatientAdmissionException;
use App\Exceptions\Integration\NoActivePatientAdmissionException;
use App\Models\AnsafeFamilyMonitoringChecklistAnswer;
use App\Models\AnsafeFamilyMonitoringChecklistItem;
use App\Models\Patient;
use App\Support\Hospital\PatientPortalWriteAccess;
use App\Support\Integration\ActivePatientAdmissionResolver;
use Illuminate\Support\Collection;

final class FamilyMonitoringChecklistRepository
{
    public function __construct(
        private readonly ActivePatientAdmissionResolver $admissions,
        private readonly FamilyMonitoringContentRepository $content,
    ) {}

    /**
     * Whether the patient portal user may toggle checklist items.
     */
    public function canWriteForPatient(Patient $patient): bool
    {
        return PatientPortalWriteAccess::canWrite($patient);
    }

    /**
     * Checked state keyed by checklist item_key for the active admission episode.
     *
     * @return array<string, bool>
     */
    public function checkedMapForPatient(Patient $patient): array
    {
        $admissionId = $patient->activeAdmission?->id;

        if ($admissionId === null) {
            return $this->emptyMapForAllItems();
        }

        $answers = AnsafeFamilyMonitoringChecklistAnswer::query()
            ->where('patient_admission_id', $admissionId)
            ->whereHas('checklistItem', static function ($query): void {
                $query->where('is_active', true);
            })
            ->with('checklistItem:id,item_key')
            ->get();

        $map = $this->emptyMapForAllItems();

        foreach ($answers as $answer) {
            $key = $answer->checklistItem?->item_key;
            if ($key !== null) {
                $map[$key] = (bool) $answer->is_checked;
            }
        }

        return $map;
    }

    /**
     * Persist one checklist toggle for the patient's active admission.
     *
     * @return array{checked: int, total: int, percent: int}
     *
     * @throws NoActivePatientAdmissionException
     * @throws ClosedPatientAdmissionException
     */
    public function setItem(Patient $patient, string $itemKey, bool $checked): array
    {
        $admission = $this->admissions->resolveForPatient($patient);
        $this->admissions->ensureAdmissionAcceptsWrites($admission);

        if ($patient->status === PatientStatus::Discharged) {
            throw new ClosedPatientAdmissionException($admission->id);
        }

        $item = AnsafeFamilyMonitoringChecklistItem::query()
            ->where('item_key', $itemKey)
            ->where('is_active', true)
            ->firstOrFail();

        AnsafeFamilyMonitoringChecklistAnswer::query()->updateOrCreate(
            [
                'patient_admission_id' => $admission->id,
                'checklist_item_id' => $item->id,
            ],
            [
                'is_checked' => $checked,
                'checked_at' => $checked ? now() : null,
            ],
        );

        return $this->progressForPatient($patient);
    }

    /**
     * @return array{checked: int, total: int, percent: int}
     */
    public function progressForPatient(Patient $patient): array
    {
        $map = $this->checkedMapForPatient($patient);
        $total = count($map);

        if ($total === 0) {
            return ['checked' => 0, 'total' => 0, 'percent' => 0];
        }

        $checked = 0;
        foreach ($map as $isChecked) {
            if ($isChecked) {
                $checked++;
            }
        }

        return [
            'checked' => $checked,
            'total' => $total,
            'percent' => (int) round(($checked / $total) * 100),
        ];
    }

    /**
     * @return array{checked: int, total: int, percent: int, status: string, label: string}
     */
    public function progressSummaryForPatient(Patient $patient): array
    {
        $progress = $this->progressForPatient($patient);

        return $this->formatProgressSummary($progress['checked'], $progress['total']);
    }

    /**
     * @param  Collection<int, Patient>  $patients
     * @return array<int, array{checked: int, total: int, percent: int, status: string, label: string}>
     */
    public function progressSummariesForPatients(Collection $patients): array
    {
        $totalItems = count($this->content->allActiveItemKeys());

        if ($totalItems === 0) {
            return $patients
                ->mapWithKeys(fn (Patient $patient): array => [
                    $patient->id => $this->formatProgressSummary(0, 0),
                ])
                ->all();
        }

        /** @var array<int, int> $admissionIdByPatientId */
        $admissionIdByPatientId = [];

        foreach ($patients as $patient) {
            $admissionId = $patient->activeAdmission?->id;
            if ($admissionId !== null) {
                $admissionIdByPatientId[$patient->id] = $admissionId;
            }
        }

        $checkedByAdmission = [];

        if ($admissionIdByPatientId !== []) {
            $checkedByAdmission = AnsafeFamilyMonitoringChecklistAnswer::query()
                ->whereIn('patient_admission_id', array_values($admissionIdByPatientId))
                ->where('is_checked', true)
                ->whereHas('checklistItem', static function ($query): void {
                    $query->where('is_active', true);
                })
                ->selectRaw('patient_admission_id, count(*) as checked_count')
                ->groupBy('patient_admission_id')
                ->pluck('checked_count', 'patient_admission_id')
                ->all();
        }

        $summaries = [];

        foreach ($patients as $patient) {
            $admissionId = $admissionIdByPatientId[$patient->id] ?? null;
            $checked = $admissionId !== null ? (int) ($checkedByAdmission[$admissionId] ?? 0) : 0;
            $summaries[$patient->id] = $this->formatProgressSummary($checked, $totalItems);
        }

        return $summaries;
    }

    /**
     * @return array{checked: int, total: int, percent: int, status: string, label: string}
     */
    private function formatProgressSummary(int $checked, int $total): array
    {
        if ($total === 0) {
            return [
                'checked' => 0,
                'total' => 0,
                'percent' => 0,
                'status' => 'not_started',
                'label' => 'Belum dimulai',
            ];
        }

        $percent = (int) round(($checked / $total) * 100);

        if ($checked === 0) {
            return [
                'checked' => 0,
                'total' => $total,
                'percent' => 0,
                'status' => 'not_started',
                'label' => 'Belum dimulai',
            ];
        }

        if ($checked >= $total) {
            return [
                'checked' => $checked,
                'total' => $total,
                'percent' => 100,
                'status' => 'complete',
                'label' => 'Selesai',
            ];
        }

        return [
            'checked' => $checked,
            'total' => $total,
            'percent' => $percent,
            'status' => 'in_progress',
            'label' => $checked.'/'.$total,
        ];
    }

    /**
     * @return array<string, bool>
     */
    private function emptyMapForAllItems(): array
    {
        $map = [];
        foreach ($this->content->allActiveItemKeys() as $key) {
            $map[$key] = false;
        }

        return $map;
    }
}
