<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles
        $adminRole = Role::firstOrCreate(
            ['name' => 'admin'],
            ['label' => 'Administrator', 'description' => 'Full system access']
        );
        
        Role::firstOrCreate(
            ['name' => 'manager'],
            ['label' => 'Manager', 'description' => 'Can manage content and users']
        );
        
        Role::firstOrCreate(
            ['name' => 'user'],
            ['label' => 'User', 'description' => 'Regular user access']
        );

        // Create permissions
        $permissions = [
            // Dashboard
            ['name' => 'dashboard.view', 'label' => 'View Dashboard'],
            
            // Users
            ['name' => 'users.view', 'label' => 'View Users'],
            ['name' => 'users.create', 'label' => 'Create Users'],
            ['name' => 'users.edit', 'label' => 'Edit Users'],
            ['name' => 'users.delete', 'label' => 'Delete Users'],
            
            // Roles
            ['name' => 'roles.view', 'label' => 'View Roles'],
            ['name' => 'roles.edit', 'label' => 'Edit Roles'],
            
            // Audit
            ['name' => 'audit.view', 'label' => 'View Audit Logs'],
            
            // Links
            ['name' => 'links.view', 'label' => 'View Links'],
            ['name' => 'links.edit', 'label' => 'Edit Links'],
            
            // Clients
            ['name' => 'clients.view', 'label' => 'View Clients'],
            ['name' => 'clients.edit', 'label' => 'Edit Clients'],
            
            // Offers
            ['name' => 'offers.view', 'label' => 'View Offers'],
            ['name' => 'offers.edit', 'label' => 'Edit Offers'],
            
            // Reviews
            ['name' => 'reviews.view', 'label' => 'View Reviews'],
            ['name' => 'reviews.moderate', 'label' => 'Moderate Reviews'],
            ['name' => 'reviews.delete', 'label' => 'Delete Reviews'],
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm['name']], $perm);
        }

        // Assign all permissions to admin role
        $adminRole->permissions()->sync(Permission::pluck('id'));
    }
}
