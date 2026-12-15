<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Role extends Model
{
    public const UPDATED_AT = null;

    public const PATIENT = 'Patient';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'role_name',
        'description',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Resolve a required role primary key before it is written to a non-nullable foreign key.
     */
    public static function idForName(string $roleName): int
    {
        $roleId = self::query()->where('role_name', $roleName)->value('id');

        if ($roleId === null) {
            throw (new ModelNotFoundException)->setModel(self::class, [$roleName]);
        }

        return (int) $roleId;
    }

    public function toUserRole(): ?UserRole
    {
        $legacyMap = array_flip(RoleSeeder::legacyUserRoleMap());

        $legacy = $legacyMap[$this->role_name] ?? null;

        if ($legacy === null) {
            return null;
        }

        return UserRole::tryFrom($legacy);
    }
}
