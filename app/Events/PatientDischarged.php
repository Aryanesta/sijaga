<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

final class PatientDischarged
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(
        public readonly int $patientAdmissionId,
        public readonly int $patientId,
    ) {}
}
