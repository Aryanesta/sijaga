<?php

namespace App\Exceptions\Integration;

use Exception;

final class NoActivePatientAdmissionException extends Exception
{
    public function __construct(int $patientId)
    {
        parent::__construct("No active admission for patient [{$patientId}].");
    }
}
