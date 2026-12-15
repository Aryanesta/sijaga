<?php

namespace App\Support\Ansafe;

use App\Support\Ansafe\Patient\PatientEngagementSession;
use App\Support\Hospital\SharedPatientCatalog;
use Database\Seeders\DemoPatientRegistry;

final class AnsafeDemoData
{
    /** YouTube IFrame Player API sample video — embed-friendly for local/demo data. */
    public const DEMO_YOUTUBE_VIDEO_ID = 'M7lc1UVf-VE';

    public static function demoYoutubeEmbedUrl(): string
    {
        return 'https://www.youtube.com/embed/'.self::DEMO_YOUTUBE_VIDEO_ID;
    }

    /**
     * @return array{
     *     total: int,
     *     education_pending: int,
     *     family_checklist_complete: int,
     *     published_video_count: int,
     * }
     */
    public static function dashboardStats(): array
    {
        return [
            'total' => 28,
            'education_pending' => 4,
            'family_checklist_complete' => 6,
            'published_video_count' => 12,
        ];
    }

    /**
     * @return list<array{
     *     slug: string,
     *     name: string,
     *     medical_record: string,
     *     age: int,
     *     room: string,
     *     bed: string,
     *     diagnosis: string
     * }>
     */
    public static function patients(): array
    {
        return SharedPatientCatalog::corePatients();
    }

    /**
     * @return array<string, array{
     *     slug: string,
     *     name: string,
     *     medical_record: string,
     *     age: int,
     *     room: string,
     *     bed: string,
     *     diagnosis: string
     * }>
     */
    public static function patientsBySlug(): array
    {
        $indexed = [];

        foreach (self::patients() as $patient) {
            $indexed[$patient['slug']] = $patient;
        }

        return $indexed;
    }

    public static function findPatient(string $slug): ?array
    {
        return self::patientsBySlug()[$slug] ?? null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function patientsForFrontend(): array
    {
        return array_map(function (array $patient): array {
            $summary = self::familyEducationSummary($patient['slug']);
            $patient['family_education_status'] = $summary['status'];
            $patient['family_education_label'] = $summary['label'];

            return $patient;
        }, self::patients());
    }

    /**
     * @return array{status: string, label: string}
     */
    public static function familyEducationSummary(string $slug): array
    {
        $rows = self::teachBackMonitoring($slug);

        if ($rows === []) {
            return [
                'status' => 'belum_ada',
                'label' => 'Belum ada data',
            ];
        }

        foreach ($rows as $row) {
            if ($row['status_tone'] === 'warning') {
                return [
                    'status' => 'perlu_edukasi',
                    'label' => 'Perlu Edukasi',
                ];
            }
        }

        return [
            'status' => 'selesai',
            'label' => 'Selesai',
        ];
    }

    /**
     * @return list<string>
     */
    public static function roomFilterOptions(): array
    {
        $rooms = collect(self::patients())
            ->map(fn (array $patient): string => $patient['room'])
            ->filter()
            ->unique()
            ->sort()
            ->values()
            ->all();

        return array_merge(['Semua Kamar'], $rooms);
    }

    /**
     * @return list<array{id: string, name: string}>
     */
    public static function educationCategories(): array
    {
        return [
            ['id' => 'pasien', 'name' => 'Pasien'],
            ['id' => 'keluarga', 'name' => 'Keluarga'],
            ['id' => 'tips', 'name' => 'Tips Keselamatan'],
        ];
    }

    /**
     * @return list<array{slug: string, name: string}>
     */
    public static function educationPatientCatalog(): array
    {
        return array_map(
            fn (array $patient): array => [
                'slug' => $patient['slug'],
                'name' => $patient['name'],
            ],
            self::patients(),
        );
    }

    /**
     * @return list<array{
     *     id: string,
     *     title: string,
     *     description: string,
     *     category_id: string,
     *     duration: string,
     *     tags: list<string>,
     *     thumbnail_color: string,
     *     watch_events: list<array{
     *         patient_name: string,
     *         patient_slug: string,
     *         viewed_by: string,
     *         viewed_at: string
     *     }>
     * }>
     */
    public static function educationVideos(): array
    {
        return [
            [
                'id' => 'v1',
                'title' => 'Cara Mencegah Pasien Jatuh di Rumah Sakit',
                'description' => 'Materi edukasi tentang pencegahan jatuh selama perawatan di rumah sakit, termasuk penggunaan alat bantu dan komunikasi dengan perawat.',
                'category_id' => 'pasien',
                'duration' => '06:12',
                'tags' => ['Pasien', 'Keluarga'],
                'thumbnail_color' => 'bg-rs-primary-light',
                'watch_events' => [
                    [
                        'patient_name' => 'TEST_PASIEN_1',
                        'patient_slug' => 'test-pasien-1',
                        'viewed_by' => 'keluarga',
                        'viewed_at' => '23 Sep 2026 09:12',
                    ],
                    [
                        'patient_name' => 'TEST_PASIEN_1',
                        'patient_slug' => 'test-pasien-1',
                        'viewed_by' => 'pasien',
                        'viewed_at' => '22 Sep 2026 18:00',
                    ],
                    [
                        'patient_name' => 'Ny. Siti Rahayu',
                        'patient_slug' => 'siti-rahayu',
                        'viewed_by' => 'keluarga',
                        'viewed_at' => '21 Sep 2026 11:30',
                    ],
                ],
            ],
            [
                'id' => 'v2',
                'title' => 'Penggunaan Rail Bed dengan Aman',
                'description' => 'Panduan bagi keluarga pasien dalam mengatur posisi rail bed dan mencegah jatuh dari tempat tidur.',
                'category_id' => 'keluarga',
                'duration' => '04:45',
                'tags' => ['Keluarga'],
                'thumbnail_color' => 'bg-rs-accent/40',
                'watch_events' => [
                    [
                        'patient_name' => 'TEST_PASIEN_1',
                        'patient_slug' => 'test-pasien-1',
                        'viewed_by' => 'keluarga',
                        'viewed_at' => '23 Sep 2026 10:05',
                    ],
                ],
            ],
            [
                'id' => 'v3',
                'title' => 'Tips Keselamatan di Rumah Setelah Pulang',
                'description' => 'Checklist keselamatan lingkungan rumah setelah pasien pulang dari perawatan.',
                'category_id' => 'tips',
                'duration' => '08:20',
                'tags' => ['Tips Keselamatan'],
                'thumbnail_color' => 'bg-rs-warning/30',
                'watch_events' => [],
            ],
            [
                'id' => 'v4',
                'title' => 'Cara Memanggil Perawat dengan Benar',
                'description' => 'Edukasi singkat tentang penggunaan bel perawat dan kapan harus memanggil bantuan.',
                'category_id' => 'pasien',
                'duration' => '03:30',
                'tags' => ['Pasien'],
                'thumbnail_color' => 'bg-rs-primary-light',
                'watch_events' => [
                    [
                        'patient_name' => 'Tn. Made Wijaya',
                        'patient_slug' => 'made-wijaya',
                        'viewed_by' => 'pasien',
                        'viewed_at' => '20 Sep 2026 08:45',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return list<array{title: string, watched_at: string}>
     */
    public static function watchedVideos(): array
    {
        return [
            ['title' => 'Cara Mencegah Pasien Jatuh di Rumah Sakit', 'watched_at' => '23 Sep 2026 09:12'],
            ['title' => 'Penggunaan Rail Bed dengan Aman', 'watched_at' => '22 Sep 2026 15:40'],
        ];
    }

    /**
     * @return list<array{
     *     datetime: string,
     *     type: string,
     *     media: string,
     *     media_label: string,
     *     accessed_by: string,
     *     status: string,
     *     status_tone: string
     * }>
     */
    public static function educationHistory(string $slug): array
    {
        return array_merge(
            PatientEngagementSession::educationHistoryRows($slug),
            self::demoEducationHistoryForSlug($slug),
        );
    }

    /**
     * @return list<array{
     *     datetime: string,
     *     type: string,
     *     media: string,
     *     media_label: string,
     *     accessed_by: string,
     *     status: string,
     *     status_tone: string
     * }>
     */
    private static function demoEducationHistoryForSlug(string $slug): array
    {
        if ($slug !== DemoPatientRegistry::SLUG_PASIEN_1) {
            return [];
        }

        return [
            [
                'datetime' => '23 Sep 2026 09:12',
                'type' => 'Pencegahan Jatuh di Rumah Sakit',
                'media' => 'video',
                'media_label' => 'Video',
                'accessed_by' => 'Keluarga',
                'status' => 'Ditonton',
                'status_tone' => 'success',
            ],
            [
                'datetime' => '23 Sep 2026 10:05',
                'type' => 'Penggunaan Rail Bed',
                'media' => 'video',
                'media_label' => 'Video',
                'accessed_by' => 'Keluarga',
                'status' => 'Ditonton',
                'status_tone' => 'success',
            ],
            [
                'datetime' => '22 Sep 2026 14:20',
                'type' => 'Tips di Rumah',
                'media' => 'pdf',
                'media_label' => 'PDF',
                'accessed_by' => 'Pasien',
                'status' => 'Dibaca',
                'status_tone' => 'success',
            ],
        ];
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
    public static function teachBackMonitoring(string $slug): array
    {
        if ($slug !== DemoPatientRegistry::SLUG_PASIEN_1) {
            return [];
        }

        return [
            [
                'date' => '23 Sep 2026 10:20',
                'material' => 'Cara mencegah jatuh',
                'family_response' => 'Memahami dengan baik',
                'response_tone' => 'success',
                'nurse' => 'Ns. Made Suryani',
                'status' => 'Selesai',
                'status_tone' => 'success',
            ],
            [
                'date' => '23 Sep 2026 11:00',
                'material' => 'Penggunaan bel perawat',
                'family_response' => 'Perlu pengulangan',
                'response_tone' => 'emergency',
                'nurse' => 'Ns. Made Suryani',
                'status' => 'Perlu Edukasi',
                'status_tone' => 'warning',
            ],
        ];
    }
}
