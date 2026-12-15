<?php

namespace App\Support\Ansafe;

use App\Models\Patient;

final class AnsafePatientPresenter
{
    /**
     * @return array<string, mixed>
     */
    public static function forTable(Patient $patient): array
    {
        $roomBed = self::parseRoomBed(
            $patient->activeAdmission?->room_bed ?? $patient->room_bed ?? '',
        );

        return [
            'slug' => $patient->slug,
            'name' => $patient->name,
            'medical_record' => $patient->medical_record_no,
            'age' => (int) $patient->date_of_birth->age,
            'room' => $roomBed['room'],
            'bed' => $roomBed['bed'],
            'diagnosis' => $patient->diagnosis ?? '—',
            'family_monitoring_status' => 'not_started',
            'family_monitoring_label' => 'Belum dimulai',
            'family_monitoring_percent' => 0,
            'education_video_watched' => 0,
            'education_video_total' => 0,
            'education_video_percent' => 0,
            'education_video_status' => 'not_started',
            'education_video_label' => 'Belum dimulai',
        ];
    }

    /**
     * @param  array{checked: int, total: int, percent: int, status: string, label: string}  $familyMonitoringSummary
     * @return array<string, mixed>
     */
    public static function forTableWithFamilyMonitoring(Patient $patient, array $familyMonitoringSummary): array
    {
        $row = self::forTable($patient);

        $row['family_monitoring_status'] = $familyMonitoringSummary['status'];
        $row['family_monitoring_label'] = $familyMonitoringSummary['label'];
        $row['family_monitoring_percent'] = $familyMonitoringSummary['percent'];

        return $row;
    }

    /**
     * @param  array{watched: int, total: int, percent: int, status: string, label: string}  $educationVideoSummary
     * @return array<string, mixed>
     */
    public static function withEducationVideoProgress(array $row, array $educationVideoSummary): array
    {
        $row['education_video_watched'] = $educationVideoSummary['watched'];
        $row['education_video_total'] = $educationVideoSummary['total'];
        $row['education_video_percent'] = $educationVideoSummary['percent'];
        $row['education_video_status'] = $educationVideoSummary['status'];
        $row['education_video_label'] = $educationVideoSummary['label'];

        return $row;
    }

    /**
     * @return array{name: string, medical_record: string, age: int, room: string, bed: string, diagnosis: string}
     */
    public static function forPatientPortal(Patient $patient): array
    {
        $roomBed = $patient->portalRoomBed();

        return [
            'name' => $patient->name,
            'medical_record' => $patient->medical_record_no,
            'age' => (int) $patient->date_of_birth->age,
            'room' => $roomBed['room'],
            'bed' => $roomBed['bed'],
            'diagnosis' => $patient->diagnosis ?? '—',
        ];
    }

    public static function parseRoomBed(string $roomBed): array
    {
        $parts = explode('/', $roomBed, 2);

        if (count($parts) === 2) {
            return [
                'room' => trim($parts[0]),
                'bed' => trim($parts[1]),
            ];
        }

        return ['room' => trim($roomBed), 'bed' => '—'];
    }

    public static function formatRoomBedDisplay(string $room, string $bed): string
    {
        $showRoom = $room !== '' && $room !== '—';
        $showBed = $bed !== '' && $bed !== '—';

        if (! $showRoom && ! $showBed) {
            return '—';
        }

        if ($showRoom && ! $showBed) {
            return $room;
        }

        if (! $showRoom && $showBed) {
            return 'Bed '.$bed;
        }

        return $room.' / '.$bed;
    }

    /**
     * @return array{status: string, label: string}
     */
    public static function familyEducationSummary(Patient $patient): array
    {
        $query = $patient->educationVideoEngagements();
        $admissionId = $patient->activeAdmission?->id;
        if ($admissionId !== null) {
            $query->where('patient_admission_id', $admissionId);
        }

        $hasEngagement = $query->exists();

        if (! $hasEngagement) {
            return ['status' => 'belum_ada', 'label' => 'Belum ada data'];
        }

        return ['status' => 'selesai', 'label' => 'Selesai'];
    }
}
