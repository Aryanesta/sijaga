<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * @return list<array{role_name: string, description: string|null}>
     */
    public static function definitions(): array
    {
        return [
            ['role_name' => 'Surgicare Nurse', 'description' => 'Perawat modul Surgicare'],
            ['role_name' => 'Ward Nurse', 'description' => 'Perawat ruangan'],
            ['role_name' => 'Head Nurse/Supervisor', 'description' => 'Kepala ruangan / supervisor'],
            ['role_name' => 'Admin/IT', 'description' => 'Administrator dan IT'],
            ['role_name' => 'Superadmin', 'description' => 'Akses penuh sistem (legacy)'],
            ['role_name' => 'Admin', 'description' => 'Administrator (legacy)'],
            ['role_name' => 'Doctor', 'description' => 'Dokter (legacy)'],
            ['role_name' => 'Nurse', 'description' => 'Perawat (legacy demo)'],
            ['role_name' => 'Pharmacist', 'description' => 'Apoteker (legacy)'],
            ['role_name' => 'Patient', 'description' => 'Akun portal pasien (legacy demo)'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function legacyUserRoleMap(): array
    {
        return [
            'superadmin' => 'Superadmin',
            'admin' => 'Admin/IT',
            'doctor' => 'Doctor',
            'nurse' => 'Nurse',
            'pharmacist' => 'Pharmacist',
            'patient' => 'Patient',
        ];
    }

    public function run(): void
    {
        $now = now();

        foreach (self::definitions() as $role) {
            DB::table('roles')->updateOrInsert(
                ['role_name' => $role['role_name']],
                [
                    'description' => $role['description'],
                    'created_at' => $now,
                ]
            );
        }
    }
}
