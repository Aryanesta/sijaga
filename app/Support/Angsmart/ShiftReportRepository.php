<?php

namespace App\Support\Angsmart;

use App\Enums\Angsmart\DbShift;
use App\Enums\Angsmart\HandoverLockStatus;
use App\Models\Patient;
use App\Models\ShiftReport;
use App\Models\User;
use App\Support\Audit\AuditLogger;
use App\Support\Hospital\ActivePatientListRepository;
use App\Support\Integration\ActivePatientAdmissionResolver;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class ShiftReportRepository
{
    public function __construct(
        private readonly ActivePatientAdmissionResolver $admissions,
        private readonly ActivePatientListRepository $activePatients,
    ) {}

    public function storeLocked(
        Patient $patient,
        User $nurse,
        string $content,
        string $shiftFrontend,
        ?string $outgoingNurse = null,
        ?string $incomingNurse = null,
    ): ShiftReport {
        $admission = $this->admissions->resolveForPatient($patient);
        $this->admissions->ensureAdmissionAcceptsWrites($admission);

        $previous = ShiftReport::query()
            ->where('patient_id', $patient->id)
            ->where('patient_admission_id', $admission->id)
            ->orderByDesc('recorded_at')
            ->first();

        $report = ShiftReport::query()->create([
            'patient_id' => $patient->id,
            'patient_admission_id' => $admission->id,
            'nurse_id' => $nurse->id,
            'shift' => DbShift::fromFrontend($shiftFrontend),
            'previous_report_id' => $previous?->id,
            'outgoing_nurse' => $outgoingNurse,
            'incoming_nurse' => $incomingNurse,
            'report_content' => $content,
            'is_locked' => true,
            'recorded_at' => now(),
        ]);

        AuditLogger::log($nurse, 'created', 'shift_reports', $report->id, $patient->id);

        return $report;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function handoverHistory(): array
    {
        $activeIds = $this->activePatients->activePatientsQuery()->pluck('id');

        if ($activeIds->isEmpty()) {
            return [];
        }

        $reports = ShiftReport::query()
            ->with(['patient', 'nurse', 'previousReport'])
            ->whereIn('patient_id', $activeIds)
            ->whereIn('patient_admission_id', function ($query) use ($activeIds): void {
                $query->select('id')
                    ->from('patient_admissions')
                    ->whereIn('patient_id', $activeIds)
                    ->where('status', 'active');
            })
            ->orderByDesc('recorded_at')
            ->limit(50)
            ->get();

        return $reports->map(fn (ShiftReport $report): array => $this->mapHistoryRow($report))->all();
    }

    /**
     * @return array<string, array{message: string, locked_at: string, previous_nurse: string, incoming_nurse: string}|null>
     */
    public function lastHandoverBySlug(): array
    {
        $bySlug = [];

        foreach ($this->activePatients->activePatients() as $patient) {
            $bySlug[$patient->slug] = null;
        }

        foreach ($this->handoverHistory() as $row) {
            $slug = $row['patient_slug'];
            if ($bySlug[$slug] === null) {
                $bySlug[$slug] = [
                    'message' => $row['report_excerpt'],
                    'locked_at' => $row['locked_at'],
                    'previous_nurse' => $row['previous_nurse'],
                    'incoming_nurse' => $row['incoming_nurse'],
                ];
            }
        }

        return $bySlug;
    }

    public function ensureNotLocked(ShiftReport $report): void
    {
        if ($report->is_locked) {
            throw ValidationException::withMessages([
                'report' => ['Laporan terkunci dan tidak dapat diubah.'],
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function mapHistoryRow(ShiftReport $report): array
    {
        $patient = $report->patient;
        $previous = $report->previousReport;
        [$outgoing, $incoming] = $this->resolveNurseNames($report);

        $status = $report->is_locked ? HandoverLockStatus::Terkunci : HandoverLockStatus::Draft;
        $full = $report->report_content;
        $excerpt = Str::limit($full, 120);

        return [
            'patient_slug' => $patient?->slug ?? '',
            'patient_name' => $patient?->name ?? '—',
            'shift' => $report->shift->toFrontend(),
            'previous_nurse' => $outgoing,
            'incoming_nurse' => $incoming,
            'locked_at' => $report->recorded_at->timezone(config('app.timezone'))->format('d M Y H:i'),
            'status' => $status,
            'status_label' => $status->label(),
            'report_excerpt' => $excerpt,
            'report_previous' => $previous?->report_content,
            'report_full' => $full,
            'care_summary' => [],
        ];
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function resolveNurseNames(ShiftReport $report): array
    {
        if ($report->outgoing_nurse !== null || $report->incoming_nurse !== null) {
            return [
                $report->outgoing_nurse ?? '—',
                $report->incoming_nurse ?? '—',
            ];
        }

        $outgoing = '—';
        $incoming = '—';

        if (preg_match('/Perawat saat ini:\s*(.+)\nPerawat penerima:\s*(.+)\n/s', $report->report_content, $matches)) {
            $outgoing = trim($matches[1]);
            $incoming = trim($matches[2]);
        }

        return [$outgoing, $incoming];
    }
}
