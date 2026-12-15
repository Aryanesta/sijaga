<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        $roleIds = Role::query()->pluck('id', 'role_name');

        $superadminPassword = config('seeding.superadmin_password');
        if ($superadminPassword === null || $superadminPassword === '') {
            throw new \RuntimeException('Set SEED_SUPERADMIN_PASSWORD in .env before seeding (required outside local).');
        }

        User::updateOrCreate(
            ['email' => 'superadmin@rumahsakit.com'],
            [
                'name' => 'Super Administrator',
                'username' => 'superadmin',
                'role_id' => $roleIds['Superadmin'],
                'password' => Hash::make($superadminPassword),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'nurse@rumahsakit.com'],
            [
                'name' => 'TEST_PERAWAT_1',
                'username' => 'nurse',
                'role_id' => $roleIds['Nurse'],
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'nurse2@rumahsakit.com'],
            [
                'name' => 'TEST_PERAWAT_2',
                'username' => 'nurse2',
                'role_id' => $roleIds['Nurse'],
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'pasien@rumahsakit.com'],
            [
                'name' => 'TEST_PASIEN_1',
                'username' => 'pasien',
                'role_id' => $roleIds['Patient'],
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'TEST_PASIEN_2',
                'username' => 'testuser',
                'role_id' => $roleIds['Patient'],
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        $this->call([
            SurgicarePatientPortalContentSeeder::class,
            PatientDemoSeeder::class,
            AnsafeEducationSeeder::class,
            AnsafeFamilyMonitoringSeeder::class,
            AngsmartReferenceSeeder::class,
        ]);
    }
}
