<?php

namespace App\Http\Requests\Ansafe;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;

final class ResetFamilyMonitoringContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && (
            $user->isNurse()
            || $user->isSuperAdmin()
            || $user->hasRole(UserRole::Admin)
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [];
    }
}
