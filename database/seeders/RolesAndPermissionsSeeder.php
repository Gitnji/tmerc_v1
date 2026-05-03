<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Per Group F section F.1: three Spatie roles. Form Master is NOT a role —
 * it's an attribute on class_sections.form_master_id (added in Phase 4 schema).
 *
 * Permissions are deliberately coarse in Phase 3 (just the role name).
 * Granular permissions ("marks.update", "report-cards.finalize", etc.) are
 * added in later phases as the corresponding features land. Until then,
 * Policies handle authorization decisions on top of role-checks.
 */
class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles/permissions before seeding.
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        foreach (['admin', 'principal', 'teacher'] as $roleName) {
            Role::firstOrCreate([
                'name'       => $roleName,
                'guard_name' => 'web',
            ]);
        }
    }
}
