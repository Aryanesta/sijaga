<?php

namespace App\Exceptions\Integration;

use Exception;

final class StaffNurseCannotBeDeletedException extends Exception
{
    public function __construct()
    {
        parent::__construct('Staff nurse account cannot be deleted while clinical references exist.');
    }

    public function userMessage(): string
    {
        return 'Akun perawat tidak dapat dihapus karena masih terhubung ke data pasien atau asesmen di sistem.';
    }
}
