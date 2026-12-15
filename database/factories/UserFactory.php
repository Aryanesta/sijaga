<?php

namespace Database\Factories;

use App\Enums\PasswordCredentialStatus;
use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'username' => fake()->unique()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'role_id' => fn (): int => $this->resolveRoleId('Patient'),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Indicate that the user is a superadmin.
     */
    public function superadmin(): static
    {
        return $this->state(fn (array $attributes) => [
            'username' => 'superadmin',
            'role_id' => fn (): int => $this->resolveRoleId('Superadmin'),
        ]);
    }

    /**
     * Indicate that the user is a nurse.
     */
    public function nurse(): static
    {
        return $this->state(fn (array $attributes) => [
            'role_id' => fn (): int => $this->resolveRoleId('Nurse'),
        ]);
    }

    /**
     * Indicate that the user is a patient.
     */
    public function patient(): static
    {
        return $this->state(fn (array $attributes) => [
            'role_id' => fn (): int => $this->resolveRoleId('Patient'),
        ]);
    }

    public function forPatient(Patient $patient): static
    {
        return $this->state(fn (array $attributes) => [
            'patient_id' => $patient->id,
            'role_id' => fn (): int => $this->resolveRoleId('Patient'),
        ]);
    }

    public function withActivePortalCredential(): static
    {
        return $this->state(fn (array $attributes) => [
            'password_credential_status' => PasswordCredentialStatus::Active,
        ]);
    }

    public function withPendingPortalCredentialSetup(): static
    {
        return $this->state(fn (array $attributes) => [
            'password_credential_status' => PasswordCredentialStatus::PendingSetup,
        ]);
    }

    private function resolveRoleId(string $roleName): int
    {
        $id = Role::query()->where('role_name', $roleName)->value('id');

        if ($id !== null) {
            return (int) $id;
        }

        $definition = collect(RoleSeeder::definitions())->firstWhere('role_name', $roleName);

        return (int) Role::query()->create([
            'role_name' => $roleName,
            'description' => $definition['description'] ?? null,
        ])->id;
    }
}
