<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create(
            [
                'email' => 'admin@gmail.com',
                'name' => 'test user',
                'password' => Hash::make('admin'),
            ]
        );
        Project::firstOrCreate(
            [
                'name' => 'Admin Role And Permission Management',
                'title' => 'Role Permission Management by laravel',
                'description' => 'this app is create for role permission based admin management functionality',
                'tags' => 'admin panel, role, permission, management',
                'version' => '1.0.0',
                'author' => 'Sakhawat Hossain',
                'url' => route('dashboard'),
            ]
        );
        $this->call([
        RolePermissionSeeder::class,

        ]);

    }
}
