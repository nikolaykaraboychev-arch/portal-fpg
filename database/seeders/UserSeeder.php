<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        $admin = User::updateOrCreate(
            ['email' => 'admin@fpg.bg'],
            [
                'name' => 'Administrator',
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Assign admin role
        if ($role = Role::where('name', 'admin')->first()) {
            $admin->roles()->syncWithoutDetaching([$role->id]);
        }

        // Create test user
        $testUser = User::updateOrCreate(
            ['email' => 'user@fpg.bg'],
            [
                'name' => 'Test User',
                'username' => 'user',
                'password' => Hash::make('user123'),
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Assign user role
        if ($userRole = Role::where('name', 'user')->first()) {
            $testUser->roles()->syncWithoutDetaching([$userRole->id]);
        }
    }
}
