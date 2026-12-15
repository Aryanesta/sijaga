<?php

namespace App\Exceptions\Integration;

use Exception;

final class ClosedPatientAdmissionException extends Exception
{
    public function __construct(int $patientAdmissionId)
    {
        parent::__construct("Patient admission [{$patientAdmissionId}] is closed.");
    }
}
