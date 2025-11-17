<?php

namespace Database\Seeders\V1;

use App\Models\V1\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\PermissionRegistrar;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
        
        $adminRole  = Role::firstOrCreate(['name' => 'admin']);
        $editorRole = Role::firstOrCreate(['name' => 'editor']);
        $userRole   = Role::firstOrCreate(['name' => 'user']);

        $admin = User::firstOrCreate(
            [
                'email'      => 'admin@example.com',
                'name'       => 'Admin User',
                'password'   => Hash::make('password'),
            ]
        );
        $admin->assignRole($adminRole);

        $editor = User::firstOrCreate(
            [
                'email'      => 'editor@example.com',
                'name'       => 'Editor User',
                'password'   => Hash::make('password'),
            ]
        );
        $editor->assignRole($editorRole);

        $user = User::firstOrCreate(
            [
                'email'      => 'user@example.com',
                'name'       => 'Normal User',
                'password'   => Hash::make('password'),
            ]
        );
        $user->assignRole($userRole);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

    }
}
