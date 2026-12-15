<?php

namespace App\Support\Integration;

use App\Support\Hospital\SharedPatientCarePhase;

final class IntegrationPatientDemoData
{
    /**
     * @return list<array{value: string, label: string}>
     */
    public static function phaseOptions(): array
    {
        return SharedPatientCarePhase::phaseOptionsForSelect();
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    public static function genderOptions(): array
    {
        return [
            ['value' => 'M', 'label' => 'Laki-laki'],
            ['value' => 'F', 'label' => 'Perempuan'],
        ];
    }

    /**
     * Default module badges for a new admission episode (re-admission or new patient).
     *
     * @return array{op_phase_label: string, op_phase_tone: string, nursing_status_label: string, nursing_status_tone: string, education_status_label: string, education_status_tone: string}
     */
    public static function emptyModuleBadges(): array
    {
        return [
            'op_phase_label' => 'Pre-Op',
            'op_phase_tone' => 'info',
            'nursing_status_label' => 'Menunggu Tindakan',
            'nursing_status_tone' => 'warning',
            'education_status_label' => 'Belum ada data',
            'education_status_tone' => 'warning',
        ];
    }
}
