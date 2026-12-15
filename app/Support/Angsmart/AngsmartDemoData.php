<?php

namespace App\Support\Angsmart;

use App\Enums\Angsmart\HandoverLockStatus;
use App\Enums\Angsmart\NursingActionStatus;
use App\Enums\Angsmart\Shift;
use App\Enums\PatientCarePhase;
use App\Support\Hospital\SharedPatientCarePhase;
use Database\Seeders\DemoPatientRegistry;

final class AngsmartDemoData
{
    /**
     * @return array{
     *     total: int,
     *     dalam_asuhan: int,
     *     menunggu_tindakan: int,
     *     perlu_handover: int
     * }
     */
    public static function dashboardStats(): array
    {
        return [
            'total' => 32,
            'dalam_asuhan' => 28,
            'menunggu_tindakan' => 4,
            'perlu_handover' => 3,
        ];
    }

    /**
     * @return array{
     *     completion_percent: int,
     *     completed: int,
     *     total: int,
     *     unfinished: int,
     *     evaluation_pending: int,
     *     active_plans: int
     * }
     */
    public static function careStatusDonut(): array
    {
        return [
            'completion_percent' => 87,
            'completed' => 28,
            'total' => 32,
            'unfinished' => 4,
            'evaluation_pending' => 2,
            'active_plans' => 32,
        ];
    }

    /**
     * @return list<array{
     *     slug: string,
     *     name: string,
     *     medical_record: string,
     *     bed: string,
     *     pending_action: string,
     *     row_status: string,
     *     row_status_tone: string
     * }>
     */
    public static function pendingActionPatients(): array
    {
        return [
            [
                'slug' => 'test-pasien-1',
                'name' => 'TEST_PASIEN_1',
                'medical_record' => '123456789123456789',
                'bed' => '102',
                'pending_action' => 'Mobilisasi dini',
                'row_status' => 'Perlu Evaluasi',
                'row_status_tone' => 'warning',
            ],
            [
                'slug' => 'test-pasien-2',
                'name' => 'TEST_PASIEN_2',
                'medical_record' => '987654321987654321',
                'bed' => 'B-08',
                'pending_action' => 'Edukasi diet',
                'row_status' => 'Belum Selesai',
                'row_status_tone' => 'emergency',
            ],
        ];
    }

    /**
     * @return list<string>
     */
    public static function phaseFilterOptions(): array
    {
        $options = SharedPatientCarePhase::filterOptionsForList();
        $options[0] = 'Status Perawatan';

        return $options;
    }

    /**
     * @return list<string>
     */
    public static function careStatusFilterOptions(): array
    {
        return ['Semua status', 'Tindakan Selesai', 'Dalam Asuhan', 'Menunggu Tindakan'];
    }

    /**
     * @return list<array{
     *     id: string,
     *     name: string,
     *     status: NursingActionStatus
     * }>
     */
    public static function nursingActionsFor(string $slug): array
    {
        if ($slug !== DemoPatientRegistry::SLUG_PASIEN_1) {
            return [
                ['id' => 'observasi', 'name' => 'Observasi TTV', 'status' => NursingActionStatus::Selesai],
                ['id' => 'kebersihan', 'name' => 'Kebersihan diri', 'status' => NursingActionStatus::DalamProses],
            ];
        }

        return [
            ['id' => 'mobilisasi', 'name' => 'Mobilisasi dini', 'status' => NursingActionStatus::Selesai],
            ['id' => 'edukasi-diet', 'name' => 'Edukasi diet', 'status' => NursingActionStatus::DalamProses],
            ['id' => 'monitoring-drain', 'name' => 'Monitoring drain', 'status' => NursingActionStatus::Belum],
            ['id' => 'observasi-ttv', 'name' => 'Observasi TTV', 'status' => NursingActionStatus::Selesai],
            ['id' => 'kebersihan', 'name' => 'Kebersihan diri', 'status' => NursingActionStatus::Selesai],
            ['id' => 'konseling', 'name' => 'Konseling keluarga', 'status' => NursingActionStatus::DalamProses],
        ];
    }

    /**
     * @return list<string>
     */
    public static function nursingActionTypeOptions(): array
    {
        return [
            'Mobilisasi dini',
            'Edukasi diet',
            'Monitoring drain',
            'Observasi TTV',
            'Kebersihan diri',
            'Konseling keluarga',
        ];
    }

    /**
     * @return array<string, array{
     *     diagnosis: string,
     *     procedure: string,
     *     care_phase_label: string,
     *     dpjp: string,
     *     allergy: string,
     *     summary: list<string>
     * }>
     */
    public static function handoverDetailsBySlug(): array
    {
        return [
            'test-pasien-1' => [
                'diagnosis' => 'Appendisitis akut',
                'procedure' => 'Laparatomi',
                'care_phase_label' => PatientCarePhase::InpatientCare->label(),
                'dpjp' => 'dr. Andi Putra, Sp.B',
                'allergy' => '-',
                'summary' => [
                    'Tindakan terakhir: Mobilisasi dini',
                    'TTV terakhir: 120/80 mmHg | N 88 | RR 18 | SpO2 98%',
                    'Nyeri: Skala 3/10',
                    'Luka: Balutan bersih',
                    'Drain: Terpasang (50 ml)',
                    'Edukasi: Diet, mobilisasi, tanda bahaya',
                ],
            ],
            'test-pasien-2' => [
                'diagnosis' => 'Fraktur femur',
                'procedure' => 'ORIF',
                'care_phase_label' => PatientCarePhase::InpatientCare->label(),
                'dpjp' => 'dr. Andi Putra, Sp.B',
                'allergy' => 'Tidak diketahui',
                'summary' => [
                    'Tindakan terakhir: Mobilisasi dini',
                    'TTV terakhir: 120/80 mmHg | N 88 | RR 18 | SpO2 98%',
                    'Nyeri: Skala 3/10',
                    'Luka: Balutan bersih',
                    'Drain: Terpasang (50 ml)',
                    'Edukasi: Diet, mobilisasi, tanda bahaya',
                ],
            ],
        ];
    }

    /**
     * @return list<array{
     *     patient_slug: string,
     *     patient_name: string,
     *     shift: string,
     *     previous_nurse: string,
     *     incoming_nurse: string,
     *     locked_at: string,
     *     status: HandoverLockStatus,
     *     status_label: string,
     *     report_excerpt: string,
     *     report_previous: ?string,
     *     report_full: string,
     *     care_summary: list<string>
     * }>
     */
    public static function handoverHistory(): array
    {
        $details = self::handoverDetailsBySlug();

        return [
            [
                'patient_slug' => 'test-pasien-1',
                'patient_name' => 'TEST_PASIEN_1',
                'shift' => 'Malam → Pagi',
                'previous_nurse' => 'Ns. Made Suryani',
                'incoming_nurse' => 'Ns. Rina Wulandari',
                'locked_at' => '23 Sep 2026 06:45',
                'status' => HandoverLockStatus::Terkunci,
                'status_label' => HandoverLockStatus::Terkunci->label(),
                'report_excerpt' => 'TTV stabil, nyeri 3/10, drain 50 ml. Edukasi diet dan mobilisasi dini.',
                'report_previous' => 'Pasien masih dalam observasi pasca bedah. Drain baru terpasang, keluarga sudah diberi edukasi awal.',
                'report_full' => 'Pasien dalam kondisi stabil pasca operasi. TTV terakhir 120/80 mmHg, N 88, RR 18, SpO2 98%. Nyeri skala 3/10 terkontrol dengan analgesik. Drain aktif ±50 ml/24 jam, balutan bersih. Mobilisasi dini sudah diinisiasi. Edukasi diet lunak, tanda bahaya, dan kontrol jadwal obat sudah diberikan kepada pasien dan keluarga.',
                'care_summary' => $details['test-pasien-1']['summary'],
            ],
            [
                'patient_slug' => 'test-pasien-2',
                'patient_name' => 'TEST_PASIEN_2',
                'shift' => 'Siang → Malam',
                'previous_nurse' => 'Ns. Rina Wulandari',
                'incoming_nurse' => 'Ns. Made Suryani',
                'locked_at' => '22 Sep 2026 14:10',
                'status' => HandoverLockStatus::Terkunci,
                'status_label' => HandoverLockStatus::Terkunci->label(),
                'report_excerpt' => 'Observasi luka operasi, balutan kering. Antibiotik profilaksis sesuai jadwal.',
                'report_previous' => null,
                'report_full' => 'Luka operasi tampak kering tanpa tanda infeksi. Balutan diganti sesuai SOP, tidak ada soakage. Antibiotik profilaksis diberikan tepat waktu. Pasien kooperatif, keluarga mendampingi. Perlu lanjut observasi TTV malam dan dokumentasi intake-output.',
                'care_summary' => $details['test-pasien-2']['summary'],
            ],
        ];
    }

    /**
     * @return array<string, array{
     *     message: string,
     *     locked_at: string,
     *     previous_nurse: string,
     *     incoming_nurse: string
     * }|null>
     */
    public static function handoverLastBySlug(): array
    {
        $bySlug = [
            'test-pasien-1' => null,
            'test-pasien-2' => null,
        ];

        foreach (self::handoverHistory() as $row) {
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

    /**
     * @return array{
     *     total: int,
     *     completed: int,
     *     pending: int,
     *     incidents: int
     * }
     */
    public static function reportSummary(): array
    {
        return [
            'total' => 32,
            'completed' => 28,
            'pending' => 4,
            'incidents' => 0,
        ];
    }

    /**
     * @return list<array{
     *     name: string,
     *     medical_record: string,
     *     diagnosis: string,
     *     status: NursingActionStatus
     * }>
     */
    public static function reportDetailRows(): array
    {
        return [
            [
                'name' => 'TEST_PASIEN_1',
                'medical_record' => '123456789123456789',
                'diagnosis' => 'Fraktur Femur',
                'status' => NursingActionStatus::Selesai,
            ],
            [
                'name' => 'Ny. Siti Aminah',
                'medical_record' => '123457',
                'diagnosis' => 'Ca. Colon',
                'status' => NursingActionStatus::DalamProses,
            ],
            [
                'name' => 'Tn. Made Wijaya',
                'medical_record' => '123458',
                'diagnosis' => 'Appendektomi',
                'status' => NursingActionStatus::Selesai,
            ],
        ];
    }

    /**
     * @return list<array{time: string, task: string, patient: string}>
     */
    public static function periodicMonitoring(): array
    {
        return [
            ['time' => '08:00', 'task' => 'Observasi TTV', 'patient' => 'TEST_PASIEN_1'],
            ['time' => '10:00', 'task' => 'Mobilisasi dini', 'patient' => 'Ny. Siti Rahayu'],
            ['time' => '12:00', 'task' => 'Monitoring drain', 'patient' => 'Tn. Made Wijaya'],
        ];
    }
}
