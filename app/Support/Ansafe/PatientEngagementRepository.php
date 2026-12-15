<?php

namespace App\Support\Ansafe;

use App\Enums\Ansafe\EducationEngagementViewer;
use App\Enums\Ansafe\EducationVideoCategory;
use App\Models\EducationVideo;
use App\Models\EducationVideoEngagement;
use App\Models\Patient;
use App\Models\User;
use App\Support\Audit\AuditLogger;
use App\Support\Integration\ActivePatientAdmissionResolver;
use Illuminate\Support\Collection;

final class PatientEngagementRepository
{
    public function __construct(
        private readonly ActivePatientAdmissionResolver $admissions,
    ) {}

    public function recordUnderstood(Patient $patient, EducationVideo $video, EducationEngagementViewer $viewedBy): EducationVideoEngagement
    {
        $admission = $this->admissions->resolveForPatient($patient);
        $this->admissions->ensureAdmissionAcceptsWrites($admission);

        $engagement = EducationVideoEngagement::query()->create([
            'patient_id' => $patient->id,
            'patient_admission_id' => $admission->id,
            'education_video_id' => $video->id,
            'viewed_by' => $viewedBy,
            'recorded_at' => now(),
            'notes' => null,
        ]);

        $user = $patient->portalUser;
        if ($user instanceof User) {
            AuditLogger::log($user, 'created', 'education_video_engagements', $engagement->id, $patient->id);
        }

        return $engagement;
    }

    /**
     * @return list<string> e.g. ["v1:pasien", "v2:keluarga"]
     */
    public function understoodKeys(Patient $patient): array
    {
        $query = EducationVideoEngagement::query()->where('patient_id', $patient->id);

        $admissionId = $patient->activeAdmission?->id;
        if ($admissionId !== null) {
            $query->where('patient_admission_id', $admissionId);
        }

        return $query
            ->with('video')
            ->get()
            ->map(function (EducationVideoEngagement $engagement): string {
                $slug = $engagement->video?->slug ?? '';

                return $slug.':'.$engagement->viewed_by->toFrontendId();
            })
            ->filter(fn (string $key): bool => $key !== '' && ! str_ends_with($key, ':'))
            ->values()
            ->all();
    }

    public function requiredViewerForVideo(EducationVideo $video): EducationEngagementViewer
    {
        return match ($video->category) {
            EducationVideoCategory::Family => EducationEngagementViewer::Family,
            default => EducationEngagementViewer::Patient,
        };
    }

    /**
     * @return list<array{datetime: string, title: string, viewed_by: string}>
     */
    public function educationHistoryRows(Patient $patient): array
    {
        $query = EducationVideoEngagement::query()->where('patient_id', $patient->id);

        $admissionId = $patient->activeAdmission?->id;
        if ($admissionId !== null) {
            $query->where('patient_admission_id', $admissionId);
        }

        return $query
            ->with('video')
            ->orderByDesc('recorded_at')
            ->get()
            ->map(function (EducationVideoEngagement $engagement): array {
                return [
                    'datetime' => $engagement->recorded_at->format('d/m/Y H:i'),
                    'type' => 'Video Edukasi',
                    'media' => 'video',
                    'media_label' => $engagement->video?->title ?? '—',
                    'accessed_by' => $engagement->viewed_by->displayLabel(),
                    'status' => 'Selesai',
                    'status_tone' => 'success',
                ];
            })
            ->all();
    }

    /**
     * @return list<array{
     *     date: string,
     *     material: string,
     *     family_response: string,
     *     response_tone: string,
     *     nurse: string,
     *     status: string,
     *     status_tone: string
     * }>
     */
    public function teachBackMonitoringRows(Patient $patient): array
    {
        $query = EducationVideoEngagement::query()
            ->where('patient_id', $patient->id)
            ->where('viewed_by', EducationEngagementViewer::Family);

        $admissionId = $patient->activeAdmission?->id;
        if ($admissionId !== null) {
            $query->where('patient_admission_id', $admissionId);
        }

        return $query
            ->with('video')
            ->orderByDesc('recorded_at')
            ->get()
            ->map(function (EducationVideoEngagement $engagement): array {
                return [
                    'date' => $engagement->recorded_at->timezone(config('app.timezone'))->format('d M Y H:i'),
                    'material' => $engagement->video?->title ?? '—',
                    'family_response' => $engagement->notes !== null && $engagement->notes !== ''
                        ? $engagement->notes
                        : 'Memahami dengan baik',
                    'response_tone' => 'success',
                    'nurse' => '—',
                    'status' => 'Selesai',
                    'status_tone' => 'success',
                ];
            })
            ->all();
    }

    /**
     * @param  Collection<int, Patient>  $patients
     * @return array<int, array{watched: int, total: int, percent: int, status: string, label: string}>
     */
    public function educationVideoProgressSummariesForPatients(Collection $patients): array
    {
        $totalVideos = EducationVideo::query()->where('is_published', true)->count();

        if ($totalVideos === 0) {
            return $patients
                ->mapWithKeys(fn (Patient $patient): array => [
                    $patient->id => $this->formatEducationVideoProgressSummary(0, 0),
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

        $watchedByAdmission = [];

        if ($admissionIdByPatientId !== []) {
            $watchedByAdmission = EducationVideoEngagement::query()
                ->whereIn('patient_admission_id', array_values($admissionIdByPatientId))
                ->selectRaw('patient_admission_id, count(distinct education_video_id) as watched_count')
                ->groupBy('patient_admission_id')
                ->pluck('watched_count', 'patient_admission_id')
                ->all();
        }

        $summaries = [];

        foreach ($patients as $patient) {
            $admissionId = $admissionIdByPatientId[$patient->id] ?? null;
            $watched = $admissionId !== null ? (int) ($watchedByAdmission[$admissionId] ?? 0) : 0;
            $summaries[$patient->id] = $this->formatEducationVideoProgressSummary($watched, $totalVideos);
        }

        return $summaries;
    }

    /**
     * @return array{watched: int, total: int, percent: int, status: string, label: string}
     */
    private function formatEducationVideoProgressSummary(int $watched, int $total): array
    {
        if ($total === 0) {
            return [
                'watched' => 0,
                'total' => 0,
                'percent' => 0,
                'status' => 'not_started',
                'label' => 'Belum dimulai',
            ];
        }

        $percent = (int) round(($watched / $total) * 100);

        if ($watched === 0) {
            return [
                'watched' => 0,
                'total' => $total,
                'percent' => 0,
                'status' => 'not_started',
                'label' => 'Belum dimulai',
            ];
        }

        if ($watched >= $total) {
            return [
                'watched' => $watched,
                'total' => $total,
                'percent' => 100,
                'status' => 'complete',
                'label' => 'Selesai',
            ];
        }

        return [
            'watched' => $watched,
            'total' => $total,
            'percent' => $percent,
            'status' => 'in_progress',
            'label' => $watched.'/'.$total,
        ];
    }
}
