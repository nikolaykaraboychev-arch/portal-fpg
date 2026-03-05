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
        $superAdminRole = Role::firstOrCreate(
            ['name' => 'super-admin'],
            ['label' => 'Super Administrator', 'description' => 'Full system access, bypasses all permission checks']
        );

        $adminRole = Role::firstOrCreate(
            ['name' => 'admin'],
            ['label' => 'Administrator', 'description' => 'Full system access']
        );

        $managerRole = Role::firstOrCreate(
            ['name' => 'manager'],
            ['label' => 'Manager', 'description' => 'Can manage content and users']
        );

        $userRole = Role::firstOrCreate(
            ['name' => 'user'],
            ['label' => 'User', 'description' => 'Regular user access']
        );

        // Define all permissions by module
        $permissions = [
            // Dashboard
            ['name' => 'dashboard.view', 'label' => 'View Dashboard', 'module' => 'dashboard'],

            // Users
            ['name' => 'users.view', 'label' => 'View Users', 'module' => 'users'],
            ['name' => 'users.create', 'label' => 'Create Users', 'module' => 'users'],
            ['name' => 'users.edit', 'label' => 'Edit Users', 'module' => 'users'],
            ['name' => 'users.delete', 'label' => 'Delete Users', 'module' => 'users'],
            ['name' => 'users.manage', 'label' => 'Manage Users', 'module' => 'users'],

            // Roles
            ['name' => 'roles.view', 'label' => 'View Roles', 'module' => 'roles'],
            ['name' => 'roles.edit', 'label' => 'Edit Roles & Permissions', 'module' => 'roles'],

            // Audit
            ['name' => 'audit.view', 'label' => 'View Audit Logs', 'module' => 'audit'],

            // Links
            ['name' => 'links.view', 'label' => 'View Links', 'module' => 'links'],
            ['name' => 'links.edit', 'label' => 'Edit Links', 'module' => 'links'],

            // Passwords
            ['name' => 'passwords.view', 'label' => 'View Password Vault', 'module' => 'passwords'],
            ['name' => 'passwords.edit', 'label' => 'Edit Password Vault', 'module' => 'passwords'],

            // Presentations
            ['name' => 'presentations.view', 'label' => 'View Presentations', 'module' => 'presentations'],
            ['name' => 'presentations.edit', 'label' => 'Edit Presentations', 'module' => 'presentations'],

            // Offers
            ['name' => 'offers.view', 'label' => 'View Offers', 'module' => 'offers'],
            ['name' => 'offers.edit', 'label' => 'Edit Offers', 'module' => 'offers'],

            // Calculators
            ['name' => 'calculators.view', 'label' => 'View Calculators', 'module' => 'calculators'],
            ['name' => 'calculators.edit', 'label' => 'Edit Calculators', 'module' => 'calculators'],

            // Documents
            ['name' => 'documents.view', 'label' => 'View Documents', 'module' => 'documents'],
            ['name' => 'documents.edit', 'label' => 'Edit Documents', 'module' => 'documents'],
            ['name' => 'documents.upload', 'label' => 'Upload Documents', 'module' => 'documents'],
            ['name' => 'documents.delete', 'label' => 'Delete Documents', 'module' => 'documents'],

            // Debit Notes
            ['name' => 'debit_notes.view', 'label' => 'View Debit Notes', 'module' => 'debit_notes'],
            ['name' => 'debit_notes.edit', 'label' => 'Edit Debit Notes', 'module' => 'debit_notes'],

            // Marketing
            ['name' => 'marketing.view', 'label' => 'View Marketing', 'module' => 'marketing'],
            ['name' => 'marketing.edit', 'label' => 'Edit Marketing Templates', 'module' => 'marketing'],
            ['name' => 'marketing.pdf', 'label' => 'Generate PDFs', 'module' => 'marketing'],

            // Library
            ['name' => 'library.view', 'label' => 'View Library', 'module' => 'library'],
            ['name' => 'library.edit', 'label' => 'Edit Library', 'module' => 'library'],

            // FPG Directory
            ['name' => 'fpg-directory.view', 'label' => 'View FPG Directory', 'module' => 'fpg-directory'],
            ['name' => 'fpg-directory.edit', 'label' => 'Edit FPG Directory', 'module' => 'fpg-directory'],

            // Content
            ['name' => 'content.view', 'label' => 'View Content Pages', 'module' => 'content'],
            ['name' => 'content.edit', 'label' => 'Edit Content Pages', 'module' => 'content'],

            // Pay Accounts
            ['name' => 'pay-accounts.view', 'label' => 'View Pay Accounts', 'module' => 'pay-accounts'],
            ['name' => 'pay-accounts.edit', 'label' => 'Edit Pay Accounts', 'module' => 'pay-accounts'],

            // ZK Contacts
            ['name' => 'zk-contacts.view', 'label' => 'View ZK Contacts', 'module' => 'zk-contacts'],
            ['name' => 'zk-contacts.edit', 'label' => 'Edit ZK Contacts', 'module' => 'zk-contacts'],

            // Consultants
            ['name' => 'consultants.view', 'label' => 'View Consultants', 'module' => 'consultants'],
            ['name' => 'consultants.edit', 'label' => 'Edit Consultants', 'module' => 'consultants'],

            // Clients
            ['name' => 'clients.view', 'label' => 'View Clients', 'module' => 'clients'],
            ['name' => 'clients.edit', 'label' => 'Edit Clients', 'module' => 'clients'],

            // Commissions
            ['name' => 'commissions.view', 'label' => 'View Commissions', 'module' => 'commissions'],
            ['name' => 'commissions.edit', 'label' => 'Edit Commissions', 'module' => 'commissions'],
            ['name' => 'commissions.export', 'label' => 'Export Commissions', 'module' => 'commissions'],

            // Policies
            ['name' => 'policies.view', 'label' => 'View Policies', 'module' => 'policies'],
            ['name' => 'policies.edit', 'label' => 'Edit Policies', 'module' => 'policies'],

            // Reviews
            ['name' => 'reviews.view', 'label' => 'View Reviews', 'module' => 'reviews'],
            ['name' => 'reviews.create', 'label' => 'Create Reviews', 'module' => 'reviews'],
            ['name' => 'reviews.edit', 'label' => 'Edit Reviews', 'module' => 'reviews'],
            ['name' => 'reviews.approve', 'label' => 'Approve Reviews', 'module' => 'reviews'],
            ['name' => 'reviews.reject', 'label' => 'Reject Reviews', 'module' => 'reviews'],
            ['name' => 'reviews.delete', 'label' => 'Delete Reviews', 'module' => 'reviews'],
            ['name' => 'reviews.moderate', 'label' => 'Moderate Reviews', 'module' => 'reviews'],
        ];

        // Create all permissions
        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm['name']], $perm);
        }

        // Assign all permissions to admin role
        $adminRole->permissions()->syncWithoutDetaching(Permission::pluck('id'));

        // Assign view permissions to manager role
        $viewPermissions = Permission::where('name', 'like', '%.view')->pluck('id');
        $managerRole->permissions()->syncWithoutDetaching($viewPermissions);

        // Assign basic view permissions to user role
        $basicPermissions = Permission::whereIn('name', [
            'dashboard.view',
            'links.view',
            'presentations.view',
            'calculators.view',
            'library.view',
            'fpg-directory.view',
            'content.view',
            'zk-contacts.view',
        ])->pluck('id');
        $userRole->permissions()->syncWithoutDetaching($basicPermissions);
    }
}