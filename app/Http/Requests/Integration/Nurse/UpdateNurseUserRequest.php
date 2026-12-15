<?php

namespace App\Http\Requests\Integration\Nurse;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

final class UpdateNurseUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        $staffUser = $this->route('user');

        if (! $staffUser instanceof User) {
            return false;
        }

        return $this->user()?->can('update', $staffUser) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'license_number' => ['nullable', 'string', 'max:50'],
            'work_unit' => ['nullable', 'string', 'max:100'],
        ];
    }

    /**
     * @return array{
     *     name: string,
     *     license_number: string|null,
     *     work_unit: string|null
     * }
     */
    public function toDto(): array
    {
        return [
            'name' => $this->string('name')->trim()->toString(),
            'license_number' => $this->filled('license_number')
                ? $this->string('license_number')->trim()->toString()
                : null,
            'work_unit' => $this->filled('work_unit')
                ? $this->string('work_unit')->trim()->toString()
                : null,
        ];
    }
}
