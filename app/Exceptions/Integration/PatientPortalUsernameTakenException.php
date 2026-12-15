<?php

namespace App\Exceptions\Integration;

use Exception;

final class PatientPortalUsernameTakenException extends Exception
{
    public function __construct(string $username)
    {
        parent::__construct("Portal username [{$username}] is already assigned to another account.");
    }
}
