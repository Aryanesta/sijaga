<?php

namespace App\Support\Surgicare;

use App\Enums\Angsmart\SurgicalPhase;
use App\Enums\PatientCarePhase;
use App\Models\Patient;
use App\Support\Surgicare\Patient\GuideProgressRepository;
use Database\Seeders\DemoPatientRegistry;
use Illuminate\Support\Carbon;

/**
 * Static demo payloads for the Surgicare nurse UI mock.
 * Display fields may differ between rows for screenshot fidelity.
 */
final class SurgicareDemoData
{
    public const DEMO_NURSE_NAME = 'Ns. Made Suryani';

    public const DEMO_NURSE_ROLE = 'Perawat (PP)';

    public const DEFAULT_PRE_OP_SLUG = DemoPatientRegistry::SLUG_PASIEN_1;

    public const DEFAULT_POST_OP_SLUG = DemoPatientRegistry::SLUG_PASIEN_2;

    /**
     * @return array{
     *     total_bedah: int,
     *     inpatient_care: int,
     *     alert_aktif: int,
     *     pasien_baca_guide: int
     * }
     */
    public static function dashboardStats(): array
    {
        $guideComplete = app(GuideProgressRepository::class)->countPreOpGuideComplete();
        $inpatientCare = Patient::query()
            ->where('phase_status', PatientCarePhase::InpatientCare)
            ->count();

        return [
            'total_bedah' => 18,
            'inpatient_care' => $inpatientCare > 0 ? $inpatientCare : 18,
            'alert_aktif' => 3,
            'pasien_baca_guide' => $guideComplete,
        ];
    }

    public static function scheduledSurgeryAt(string $slug): ?Carbon
    {
        return match ($slug) {
            DemoPatientRegistry::SLUG_PASIEN_1 => now()->addMinutes(90),
            default => null,
        };
    }

    /**
     * @return list<array{
     *     slug: string,
     *     name: string,
     *     medical_record: string,
     *     procedure: string,
     *     phase: SurgicalPhase,
     *     status_label: string,
     *     status_tone: string
     * }>
     */
    public static function todayPatients(): array
    {
        return [
            [
                'slug' => 'test-pasien-1',
                'name' => 'TEST_PASIEN_1',
                'medical_record' => '123456789123456789',
                'procedure' => 'Laparatomi',
                'phase' => SurgicalPhase::PreOp,
                'status_label' => 'Belum Checklist',
                'status_tone' => 'warning',
            ],
            [
                'slug' => 'test-pasien-2',
                'name' => 'TEST_PASIEN_2',
                'medical_record' => '987654321987654321',
                'procedure' => 'ORIF',
                'phase' => SurgicalPhase::PostOp,
                'status_label' => 'Dalam Observasi',
                'status_tone' => 'info',
            ],
        ];
    }

    /**
     * @return array<string, array{
     *     phase: SurgicalPhase,
     *     procedure: string,
     *     checklist_status: string,
     *     checklist_status_tone: string,
     *     display_age: int|null,
     *     display_diagnosis: string|null,
     *     display_name: string|null
     * }>
     */
    private static function patientExtensions(): array
    {
        return [
            'test-pasien-1' => [
                'phase' => SurgicalPhase::PreOp,
                'procedure' => 'Laparatomi',
                'checklist_status' => 'Belum Checklist',
                'checklist_status_tone' => 'warning',
                'display_age' => 45,
                'display_diagnosis' => 'Appendisitis akut',
                'display_name' => null,
            ],
            'test-pasien-2' => [
                'phase' => SurgicalPhase::PostOp,
                'procedure' => 'ORIF',
                'checklist_status' => 'Dalam Observasi',
                'checklist_status_tone' => 'info',
                'display_age' => 50,
                'display_diagnosis' => 'Fraktur femur',
                'display_name' => null,
            ],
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
     *     diagnosis: string,
     *     phase: SurgicalPhase,
     *     procedure: string,
     *     checklist_status: string,
     *     checklist_status_tone: string
     * }>
     */
    public static function patients(): array
    {
        $extensions = self::patientExtensions();
        $patients = [];

        foreach (self::patientIdentityRows() as $core) {
            $extra = $extensions[$core['slug']] ?? [
                'phase' => SurgicalPhase::PostOp,
                'procedure' => 'Rawat Inap',
                'checklist_status' => 'Dalam Observasi',
                'checklist_status_tone' => 'info',
                'display_age' => null,
                'display_diagnosis' => null,
                'display_name' => null,
            ];

            $patients[] = self::mergePatient($core, $extra);
        }

        return $patients;
    }

    /**
     * @param  array<string, mixed>  $core
     * @param  array<string, mixed>  $extra
     * @return array<string, mixed>
     */
    private static function mergePatient(array $core, array $extra): array
    {
        return [
            'slug' => $core['slug'],
            'name' => $extra['display_name'] ?? $core['name'],
            'medical_record' => $core['medical_record'],
            'age' => $extra['display_age'] ?? $core['age'],
            'room' => $core['room'],
            'bed' => $core['bed'],
            'diagnosis' => $extra['display_diagnosis'] ?? $core['diagnosis'],
            'phase' => $extra['phase'],
            'procedure' => $extra['procedure'],
            'checklist_status' => $extra['checklist_status'],
            'checklist_status_tone' => $extra['checklist_status_tone'],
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
    private static function patientIdentityRows(): array
    {
        return [
            [
                'slug' => 'test-pasien-1',
                'name' => 'TEST_PASIEN_1',
                'medical_record' => '123456789123456789',
                'age' => 45,
                'room' => 'A',
                'bed' => '12',
                'diagnosis' => 'Appendisitis akut',
            ],
            [
                'slug' => 'test-pasien-2',
                'name' => 'TEST_PASIEN_2',
                'medical_record' => '987654321987654321',
                'age' => 50,
                'room' => 'B',
                'bed' => '08',
                'diagnosis' => 'Fraktur femur',
            ],
        ];
    }

    public static function findPatient(string $slug): ?array
    {
        foreach (self::patients() as $patient) {
            if ($patient['slug'] === $slug) {
                return $patient;
            }
        }

        return null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function patientsForFrontend(): array
    {
        return array_map(function (array $patient): array {
            $patient['phase'] = $patient['phase']->value;

            return $patient;
        }, self::patients());
    }

    /**
     * @return list<string>
     */
    public static function phaseFilterOptions(): array
    {
        return ['Semua Fase', 'Pre-Op', 'Post-Op'];
    }
}
