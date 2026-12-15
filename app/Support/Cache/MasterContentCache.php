<?php

namespace App\Support\Cache;

use Closure;
use Illuminate\Support\Facades\Cache;

final class MasterContentCache
{
    private const SCHEMA_VERSION = 'v1';

    /**
     * @param  array{0: int, 1: int}  $ttl
     */
    public static function flexible(string $aspect, array $ttl, Closure $callback): mixed
    {
        if (app()->environment('local')) {
            return $callback();
        }

        return Cache::flexible(self::key($aspect), $ttl, $callback);
    }

    public static function forget(string $aspect): void
    {
        Cache::forget(self::key($aspect));
    }

    /**
     * @return array{0: int, 1: int}
     */
    public static function defaultTtl(): array
    {
        return [
            config('hospital.master_data_cache.fresh_seconds', 300),
            config('hospital.master_data_cache.stale_seconds', 900),
        ];
    }

    /**
     * @return array{0: int, 1: int}
     */
    public static function guideContentTtl(): array
    {
        return [
            config('hospital.master_data_cache.guide_content_fresh_seconds', 3600),
            config('hospital.master_data_cache.guide_content_stale_seconds', 7200),
        ];
    }

    private static function key(string $aspect): string
    {
        return self::SCHEMA_VERSION.':'.$aspect;
    }
}
