<?php

namespace Database\Seeders\V1; 

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $admin  = Role::firstOrCreate(['name'   => 'admin']);
        $admin->syncPermissions(Permission::all());

        $editor = Role::firstOrCreate(['name'   => 'editor']);
        $editor->syncPermissions([
            'view posts', 'create posts', 'edit posts',
        ]);

        $user   = Role::firstOrCreate(['name'     => 'user']);
        $user->syncPermissions(['view posts']);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
