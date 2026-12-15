<?php

namespace Database\Seeders;

/**
 * Canonical demo patients for local seeding only — single source of truth for DB demo rows.
 */
final class DemoPatientRegistry
{
    public const SLUG_PASIEN_1 = 'test-pasien-1';

    public const SLUG_PASIEN_2 = 'test-pasien-2';

    /**
     * @return list<array{
     *     slug: string,
     *     name: string,
     *     medical_record: string,
     *     date_of_birth: string,
     *     gender: string,
     *     room_bed: string,
     *     diagnosis: string,
     *     procedure_type: string,
     *     portal_user_email: string
     * }>
     */
    public static function rows(): array
    {
        return [
            [
                'slug' => self::SLUG_PASIEN_1,
                'name' => 'TEST_PASIEN_1',
                'medical_record' => '123456789123456789',
                'date_of_birth' => '1980-05-12',
                'gender' => 'M',
                'room_bed' => 'A-12',
                'diagnosis' => 'Appendisitis akut',
                'procedure_type' => 'Laparatomi',
                'portal_user_email' => 'pasien@rumahsakit.com',
            ],
            [
                'slug' => self::SLUG_PASIEN_2,
                'name' => 'TEST_PASIEN_2',
                'medical_record' => '987654321987654321',
                'date_of_birth' => '1975-08-03',
                'gender' => 'F',
                'room_bed' => 'B-08',
                'diagnosis' => 'Fraktur femur',
                'procedure_type' => 'ORIF',
                'portal_user_email' => 'test@example.com',
            ],
        ];
    }

    /**
     * @return list<string>
     */
    public static function slugs(): array
    {
        return array_column(self::rows(), 'slug');
    }

    public static function findBySlug(string $slug): ?array
    {
        foreach (self::rows() as $row) {
            if ($row['slug'] === $slug) {
                return $row;
            }
        }

        return null;
    }
}
