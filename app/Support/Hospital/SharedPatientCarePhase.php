<?php

namespace App\Support\Hospital;

use App\Enums\PatientCarePhase;

final class SharedPatientCarePhase
{
    /**
     * @return list<array{value: string, label: string}>
     */
    public static function phaseOptionsForSelect(): array
    {
        return array_map(
            static fn (PatientCarePhase $phase): array => [
                'value' => $phase->value,
                'label' => $phase->label(),
            ],
            PatientCarePhase::cases(),
        );
    }

    /**
     * @return list<string>
     */
    public static function filterOptionsForList(): array
    {
        return [
            'Semua Status',
            PatientCarePhase::InpatientCare->label(),
        ];
    }

    public static function carePhaseForSlug(string $slug): PatientCarePhase
    {
        return PatientCarePhase::InpatientCare;
    }

    public static function labelFor(PatientCarePhase $phase): string
    {
        return $phase->label();
    }

    public static function isActiveInPatientLists(PatientCarePhase $phase): bool
    {
        return $phase === PatientCarePhase::InpatientCare;
    }
}
