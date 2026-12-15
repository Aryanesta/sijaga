<?php

namespace App\Http\Resources\Integration;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin User */
final class NurseManagementResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'username' => $this->username,
            'license_number' => $this->license_number,
            'work_unit' => $this->work_unit,
            'role_label' => $this->whenLoaded('assignedRole', fn () => $this->assignedRole?->role_name ?? 'Nurse'),
            'created_at' => $this->created_at?->format('Y-m-d'),
        ];
    }
}
