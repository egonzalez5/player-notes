<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Seed the application's roles and permissions.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        Permission::firstOrCreate(['name' => 'player-notes.view']);
        Permission::firstOrCreate(['name' => 'player-notes.create']);

        $supportAgent = Role::firstOrCreate(['name' => 'support_agent']);
        $supportAgent->givePermissionTo('player-notes.view');

        Role::firstOrCreate(['name' => 'player']);
    }
}
