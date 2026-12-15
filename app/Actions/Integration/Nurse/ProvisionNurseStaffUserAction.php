<?php

namespace App\Actions\Integration\Nurse;

use App\Enums\PasswordCredentialStatus;
use App\Exceptions\Integration\StaffNurseUsernameTakenException;
use App\Models\Role;
use App\Models\User;

final class ProvisionNurseStaffUserAction
{
    /**
     * @param  array{
     *     name: string,
     *     username: string,
     *     license_number: string|null,
     *     work_unit: string|null
     * }  $data
     *
     * @throws StaffNurseUsernameTakenException
     */
    public function handle(array $data): User
    {
        $username = $data['username'];

        if (User::query()->where('username', $username)->exists()) {
            throw new StaffNurseUsernameTakenException($username);
        }

        return User::query()->create([
            'name' => $data['name'],
            'username' => $username,
            'email' => $this->emailForUsername($username),
            'email_verified_at' => now(),
            'password' => 'password',
            'role_id' => $this->nurseRoleId(),
            'license_number' => $data['license_number'],
            'work_unit' => $data['work_unit'],
            'is_active' => true,
            'password_credential_status' => PasswordCredentialStatus::PendingSetup,
        ]);
    }

    public function emailForUsername(string $username): string
    {
        $safe = preg_replace('/[^a-zA-Z0-9._-]/', '-', $username) ?? $username;

        return 'staff-'.$safe.'@staff.local';
    }

    private function nurseRoleId(): int
    {
        return Role::idForName('Nurse');
    }
}
