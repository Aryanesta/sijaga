<?php

use App\Models\Role;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->foreignIdFor(Role::class)->nullable()->after('id')->constrained()->restrictOnDelete();
            $table->string('license_number', 50)->nullable()->after('password');
            $table->string('work_unit', 100)->nullable()->after('license_number');
            $table->boolean('is_active')->default(true)->after('work_unit');
        });

        $now = now();
        foreach (RoleSeeder::definitions() as $role) {
            DB::table('roles')->updateOrInsert(
                ['role_name' => $role['role_name']],
                [
                    'description' => $role['description'],
                    'created_at' => $now,
                ]
            );
        }

        $roleIdsByName = DB::table('roles')->pluck('id', 'role_name');
        $legacyMap = RoleSeeder::legacyUserRoleMap();

        foreach (DB::table('users')->orderBy('id')->get() as $user) {
            $legacyRole = $user->role ?? 'patient';
            $roleName = $legacyMap[$legacyRole] ?? 'Patient';
            $roleId = $roleIdsByName[$roleName] ?? $roleIdsByName['Patient'];

            DB::table('users')->where('id', $user->id)->update(['role_id' => $roleId]);
        }

        foreach (DB::table('users')->where(function ($query): void {
            $query->whereNull('username')->orWhere('username', '');
        })->orderBy('id')->get() as $user) {
            $username = explode('@', (string) $user->email)[0];
            $base = $username;
            $suffix = 0;
            while (DB::table('users')->where('username', $username)->where('id', '!=', $user->id)->exists()) {
                $suffix++;
                $username = $base.$suffix;
            }

            DB::table('users')->where('id', $user->id)->update(['username' => $username]);
        }

        Schema::table('users', function (Blueprint $table): void {
            $table->dropIndex(['role']);
            $table->dropColumn('role');
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->string('username', 50)->nullable(false)->change();
            $table->foreignIdFor(Role::class)->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('role')->default('patient')->index()->after('email');
        });

        $roleNamesById = DB::table('roles')->pluck('role_name', 'id');
        $nameToLegacy = array_flip(RoleSeeder::legacyUserRoleMap());

        foreach (DB::table('users')->orderBy('id')->get() as $user) {
            $roleName = $roleNamesById[$user->role_id] ?? 'Patient';
            $legacy = $nameToLegacy[$roleName] ?? 'patient';

            DB::table('users')->where('id', $user->id)->update(['role' => $legacy]);
        }

        Schema::table('users', function (Blueprint $table): void {
            $table->dropConstrainedForeignIdFor(Role::class);
            $table->dropColumn(['license_number', 'work_unit', 'is_active']);
        });
    }
};
