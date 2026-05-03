<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Always run (idempotent)
        $this->call([
            RolesAndPermissionsSeeder::class,
        ]);

        // Demo data — outside production only.
        // Per build plan: never seed demo accounts in prod.
        if (! app()->isProduction()) {
            $this->call([
                DemoUsersSeeder::class,    // Phase 3: admin/principal/teacher login users
                DemoSchoolSeeder::class,   // Phase 4a: ICC school + structure
                DemoTeachersSeeder::class, // Phase 5: 3 teachers + assignments
            ]);
        }
    }
}
