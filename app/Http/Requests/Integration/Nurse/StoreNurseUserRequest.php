<?php

namespace App\Http\Requests\Integration\Nurse;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreNurseUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', User::class) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:50', Rule::unique('users', 'username')],
            'license_number' => ['nullable', 'string', 'max:50'],
            'work_unit' => ['nullable', 'string', 'max:100'],
        ];
    }

    /**
     * @return array{
     *     name: string,
     *     username: string,
     *     license_number: string|null,
     *     work_unit: string|null
     * }
     */
    public function toDto(): array
    {
        return [
            'name' => $this->string('name')->trim()->toString(),
            'username' => $this->string('username')->trim()->toString(),
            'license_number' => $this->filled('license_number')
                ? $this->string('license_number')->trim()->toString()
                : null,
            'work_unit' => $this->filled('work_unit')
                ? $this->string('work_unit')->trim()->toString()
                : null,
        ];
    }
}
