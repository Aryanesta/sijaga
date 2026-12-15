<?php

namespace App\Exceptions\Integration;

use Exception;

final class PatientAlreadyHasActiveAdmissionException extends Exception
{
    public function __construct(int $patientId)
    {
        parent::__construct("Patient [{$patientId}] already has an active admission.");
    }
}
