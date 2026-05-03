<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Demo users for Phase 3 manual testing per the build plan's Step 4 tests.
 * Default password for all three: "password".
 *
 * SECURITY: This seeder MUST NOT run in production. The DatabaseSeeder
 * already gates this via app()->environment().
 */
class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@tmerc.local'],
            [
                'name'      => 'TMERC Administrator',
                'password'  => Hash::make('password'),
                'is_active' => true,
            ]
        );
        $admin->syncRoles(['admin']);

        $principal = User::firstOrCreate(
            ['email' => 'principal@tmerc.local'],
            [
                'name'      => 'School Principal',
                'password'  => Hash::make('password'),
                'is_active' => true,
            ]
        );
        $principal->syncRoles(['principal']);

        $teacher = User::firstOrCreate(
            ['email' => 'teacher@tmerc.local'],
            [
                'name'      => 'Mr. Tanyi (Demo Teacher)',
                'password'  => Hash::make('password'),
                'is_active' => true,
            ]
        );
        $teacher->syncRoles(['teacher']);

        // Per Group G EC-15 / Rule INACTIVE: a demo user that is deactivated.
        $deactivated = User::firstOrCreate(
            ['email' => 'inactive@tmerc.local'],
            [
                'name'      => 'Deactivated Teacher',
                'password'  => Hash::make('password'),
                'is_active' => false,
            ]
        );
        $deactivated->syncRoles(['teacher']);
    }
}
