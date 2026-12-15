<?php

namespace App\Console\Commands;

use App\Support\Integration\PatientAdmissionBackfill;
use Illuminate\Console\Command;

final class BackfillPatientAdmissionsCommand extends Command
{
    protected $signature = 'patients:backfill-admissions';

    protected $description = 'Create retroactive patient admissions and link care data rows';

    public function handle(): int
    {
        PatientAdmissionBackfill::run();

        $this->info('Patient admissions backfill completed.');

        return self::SUCCESS;
    }
}
