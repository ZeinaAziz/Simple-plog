<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\V1\RolesSeeder;
use Database\Seeders\V1\UsersSeeder;
use Database\Seeders\V1\PermissionsSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->call([
            PermissionsSeeder::class,
            RolesSeeder::class,
            UsersSeeder::class
         
        ]);
    }
}
