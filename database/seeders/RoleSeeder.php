<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles
        $roles = [
            [
                'name' => 'super-admin',
                'display_name' => 'Супер Администратор',
                'description' => 'Пълен достъп до всички функции',
                'is_system' => true,
            ],
            [
                'name' => 'admin',
                'display_name' => 'Администратор',
                'description' => 'Административен достъп',
                'is_system' => true,
            ],
            [
                'name' => 'manager',
                'display_name' => 'Мениджър',
                'description' => 'Управленски достъп',
                'is_system' => true,
            ],
            [
                'name' => 'consultant',
                'display_name' => 'Консултант',
                'description' => 'Консултантски достъп',
                'is_system' => true,
            ],
            [
                'name' => 'user',
                'display_name' => 'Потребител',
                'description' => 'Базов потребителски достъп',
                'is_system' => true,
            ],
        ];

        foreach ($roles as $roleData) {
            Role::firstOrCreate(
                ['name' => $roleData['name']],
                $roleData
            );
        }

        // Assign permissions to roles
        $this->assignPermissionsToRoles();
    }

    private function assignPermissionsToRoles(): void
    {
        $superAdmin = Role::where('name', 'super-admin')->first();
        $admin = Role::where('name', 'admin')->first();
        $manager = Role::where('name', 'manager')->first();
        $consultant = Role::where('name', 'consultant')->first();
        $user = Role::where('name', 'user')->first();

        // Super Admin gets ALL permissions
        $allPermissions = Permission::all();
        $superAdmin->permissions()->sync($allPermissions);

        // Admin permissions (all except system-critical)
        $adminPermissions = Permission::whereNotIn('name', [
            'roles.delete',
            'permissions.delete',
        ])->get();
        $admin->permissions()->sync($adminPermissions);

        // Manager permissions
        $managerPermissionNames = [
            // Dashboard
            'dashboard.view', 'stats.view',
            // Content (view only)
            'links.view', 'links.public',
            'presentations.view', 'offers.view', 'calculators.view',
            'documents.view', 'documents.download',
            'debit-notes.view',
            'marketing.view', 'library.view',
            'fpg-directory.view', 'zk-contacts.view',
            // Management
            'consultants.view', 'consultants.create', 'consultants.update',
            'clients.view', 'clients.create', 'clients.update',
            'commissions.view',
        ];
        $managerPermissions = Permission::whereIn('name', $managerPermissionNames)->get();
        $manager->permissions()->sync($managerPermissions);

        // Consultant permissions
        $consultantPermissionNames = [
            'dashboard.view',
            'links.view', 'links.public',
            'presentations.view', 'offers.view', 'calculators.view',
            'documents.view', 'documents.download',
            'marketing.view', 'library.view',
            'fpg-directory.view',
            'clients.view', 'clients.create', 'clients.update',
        ];
        $consultantPermissions = Permission::whereIn('name', $consultantPermissionNames)->get();
        $consultant->permissions()->sync($consultantPermissions);

        // User permissions (read-only)
        $userPermissionNames = [
            'dashboard.view',
            'links.public',
            'fpg-directory.view',
        ];
        $userPermissions = Permission::whereIn('name', $userPermissionNames)->get();
        $user->permissions()->sync($userPermissions);
    }
}
