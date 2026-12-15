<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * @deprecated Use PatientDemoSeeder — kept so existing tests can reference this class name.
 */
class AngsmartAnsafePatientSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(PatientDemoSeeder::class);
    }
}
