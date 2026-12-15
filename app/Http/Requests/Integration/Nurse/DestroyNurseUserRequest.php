<?php

namespace App\Http\Requests\Integration\Nurse;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

final class DestroyNurseUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        $staffUser = $this->route('user');

        if (! $staffUser instanceof User) {
            return false;
        }

        return $this->user()?->can('delete', $staffUser) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [];
    }
}
