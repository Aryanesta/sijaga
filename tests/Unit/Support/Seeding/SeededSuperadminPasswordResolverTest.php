<?php

namespace Tests\Unit\Support\Seeding;

use App\Support\Seeding\SeededSuperadminPasswordResolver;
use PHPUnit\Framework\TestCase;

class SeededSuperadminPasswordResolverTest extends TestCase
{
    public function test_returns_env_value_when_set(): void
    {
        $this->assertSame(
            'my-secret',
            SeededSuperadminPasswordResolver::resolve('my-secret', false),
        );
    }

    public function test_empty_value_with_local_fallback_returns_password(): void
    {
        $this->assertSame(
            'password',
            SeededSuperadminPasswordResolver::resolve('', true),
        );
    }

    public function test_empty_value_without_local_fallback_returns_null(): void
    {
        $this->assertNull(
            SeededSuperadminPasswordResolver::resolve(null, false),
        );
    }
}
