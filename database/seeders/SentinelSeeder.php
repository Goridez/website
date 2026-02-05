<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;

class SentinelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         // Create admin role
    $adminRole = Sentinel::getRoleRepository()->createModel()->create([
        'name' => 'Admin',
        'slug' => 'admin',
        'permissions' => ['admin' => true]
    ]);

    // Create user role
    $userRole = Sentinel::getRoleRepository()->createModel()->create([
        'name' => 'User',
        'slug' => 'user',
        'permissions' => ['user' => true]
    ]);

    // Create admin user
    $admin = Sentinel::registerAndActivate([
        'email'    => 'admin@example.com',
        'password' => 'password',
        'first_name' => 'Admin',
        'last_name' => 'User',
    ]);

    // Assign admin role
    $admin->roles()->attach($adminRole);
    }
}
