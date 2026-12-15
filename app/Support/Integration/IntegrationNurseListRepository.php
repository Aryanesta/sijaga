<?php

namespace App\Support\Integration;

use App\Enums\PasswordCredentialStatus;
use App\Models\Role;
use App\Models\User;

final class IntegrationNurseListRepository
{
    /**
     * @return list<string>
     */
    public function registeredNurseNames(): array
    {
        $nurseRoleId = Role::idForName('Nurse');

        return User::query()
            ->where('role_id', $nurseRoleId)
            ->orderBy('name')
            ->pluck('name')
            ->all();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function nursesForFrontend(?User $viewer = null): array
    {
        $nurseRoleId = Role::idForName('Nurse');

        return User::query()
            ->with('assignedRole')
            ->where('role_id', $nurseRoleId)
            ->orderBy('name')
            ->get()
            ->map(function (User $user) use ($viewer): array {
                $credential = PortalCredentialPresenter::forUser($user, $viewer);

                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'username' => $user->username,
                    'license_number' => $user->license_number,
                    'work_unit' => $user->work_unit,
                    'role_label' => $user->assignedRole?->role_name ?? 'Nurse',
                    'created_at' => $user->created_at?->format('Y-m-d'),
                    ...$credential,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function passwordAttentionForFrontend(?User $viewer = null): array
    {
        $nurseRoleId = Role::idForName('Nurse');
        $statuses = array_map(
            fn (PasswordCredentialStatus $status) => $status->value,
            PasswordCredentialStatus::attentionStatuses(),
        );

        $users = User::query()
            ->where('role_id', $nurseRoleId)
            ->whereIn('password_credential_status', $statuses)
            ->orderBy('name')
            ->get();

        $rows = [];
        $no = 1;

        foreach ($users as $user) {
            $rows[] = PortalCredentialPresenter::attentionRow($user, $no);
            $no++;
        }

        return $rows;
    }

    public function passwordAttentionCount(): int
    {
        $nurseRoleId = Role::idForName('Nurse');
        $statuses = array_map(
            fn (PasswordCredentialStatus $status) => $status->value,
            PasswordCredentialStatus::attentionStatuses(),
        );

        return User::query()
            ->where('role_id', $nurseRoleId)
            ->whereIn('password_credential_status', $statuses)
            ->count();
    }
}
