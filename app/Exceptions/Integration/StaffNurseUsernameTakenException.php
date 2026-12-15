<?php

namespace App\Exceptions\Integration;

use Exception;

final class StaffNurseUsernameTakenException extends Exception
{
    public function __construct(string $username)
    {
        parent::__construct("Staff username [{$username}] is already assigned to another account.");
    }
}
