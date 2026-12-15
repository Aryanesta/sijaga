<?php

namespace App\Actions\Integration\Nurse;

use App\Models\User;

final class UpdateNurseStaffUserAction
{
    /**
     * @param  array{
     *     name: string,
     *     license_number: string|null,
     *     work_unit: string|null
     * }  $data
     */
    public function handle(User $staffUser, array $data): User
    {
        $staffUser->update([
            'name' => $data['name'],
            'license_number' => $data['license_number'],
            'work_unit' => $data['work_unit'],
        ]);

        return $staffUser->fresh(['assignedRole']);
    }
}
