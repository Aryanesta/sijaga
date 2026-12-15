<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * @deprecated Use PatientDemoSeeder — kept so older docs/tests referencing this class still seed the same roster.
 */
class SurgicarePatientDemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(PatientDemoSeeder::class);
    }
}
