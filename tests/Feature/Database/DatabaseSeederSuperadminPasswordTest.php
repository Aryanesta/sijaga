<?php

namespace Tests\Feature\Database;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DatabaseSeederSuperadminPasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_uses_configured_superadmin_password(): void
    {
        config(['seeding.superadmin_password' => 'seeded-custom-pass']);

        $this->seed(DatabaseSeeder::class);

        $superadmin = User::query()
            ->where('email', 'superadmin@rumahsakit.com')
            ->first();

        $this->assertNotNull($superadmin);
        $this->assertTrue(Hash::check('seeded-custom-pass', $superadmin->password));
    }

    public function test_seeder_fails_when_superadmin_password_is_missing(): void
    {
        config(['seeding.superadmin_password' => null]);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('SEED_SUPERADMIN_PASSWORD');

        $this->seed(DatabaseSeeder::class);
    }
}
