<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\PasswordCredentialStatus;
use App\Enums\UserRole;
use App\Policies\StaffNurseUserPolicy;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'username', 'role_id', 'patient_id', 'password', 'license_number', 'work_unit', 'avatar_path', 'is_active', 'password_credential_status'])]
#[Hidden(['password', 'remember_token'])]
#[UsePolicy(StaffNurseUserPolicy::class)]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'password_credential_status' => PasswordCredentialStatus::class,
        ];
    }

    public function securityAnswers(): HasMany
    {
        return $this->hasMany(UserSecurityAnswer::class);
    }

    public function passwordSupportTickets(): HasMany
    {
        return $this->hasMany(PortalPasswordSupportTicket::class, 'subject_user_id');
    }

    public function isPortalCredentialSubject(): bool
    {
        return $this->isPatient() || $this->isNurse();
    }

    public function requiresPasswordSetup(): bool
    {
        return $this->password_credential_status === PasswordCredentialStatus::PendingSetup;
    }

    public function requiresPasswordReset(): bool
    {
        return $this->password_credential_status === PasswordCredentialStatus::MustReset;
    }

    public function hasIncompletePortalPasswordCredential(): bool
    {
        if (! $this->isPortalCredentialSubject()) {
            return false;
        }

        return $this->requiresPasswordSetup() || $this->requiresPasswordReset();
    }

    public function assignedRole(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Legacy {@see UserRole} view of {@see assignedRole()} for existing auth and UI code.
     */
    protected function role(): Attribute
    {
        return Attribute::get(function (): ?UserRole {
            if (! $this->relationLoaded('assignedRole')) {
                $this->loadMissing('assignedRole');
            }

            return $this->assignedRole?->toUserRole();
        });
    }

    /**
     * Check if user has superadmin role.
     */
    public function isSuperAdmin(): bool
    {
        return $this->role === UserRole::Superadmin;
    }

    /**
     * Check if user has nurse role.
     */
    public function isNurse(): bool
    {
        return $this->role === UserRole::Nurse;
    }

    /**
     * Check if user has patient role.
     */
    public function isPatient(): bool
    {
        return $this->role === UserRole::Patient;
    }

    /**
     * Check if user has a specific role.
     */
    public function hasRole(UserRole|string $role): bool
    {
        $roleValue = $role instanceof UserRole ? $role->value : $role;
        $currentRoleValue = $this->role instanceof UserRole ? $this->role->value : $this->role;

        return $currentRoleValue === $roleValue;
    }
}
