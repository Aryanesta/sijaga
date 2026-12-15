<?php

use App\Support\Seeding\SeededSuperadminPasswordResolver;

return [

    /*
    |--------------------------------------------------------------------------
    | Seeded superadmin password
    |--------------------------------------------------------------------------
    |
    | Plain-text initial password for superadmin@rumahsakit.com when running
    | DatabaseSeeder. The seeder bcrypt-hashes this value into users.password.
    | Set SEED_SUPERADMIN_PASSWORD in .env. Outside local, seeding fails if unset.
    | Local falls back to "password" when empty.
    |
    */

    'superadmin_password' => SeededSuperadminPasswordResolver::resolve(
        env('SEED_SUPERADMIN_PASSWORD'),
        env('APP_ENV') === 'local',
    ),

];
