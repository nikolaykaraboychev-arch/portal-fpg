<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Dashboard
            ['name' => 'dashboard.view', 'display_name' => 'Виж Табло', 'group' => 'dashboard'],
            ['name' => 'stats.view', 'display_name' => 'Виж Статистики', 'group' => 'dashboard'],

            // Links
            ['name' => 'links.view', 'display_name' => 'Виж Връзки', 'group' => 'links'],
            ['name' => 'links.public', 'display_name' => 'Виж Публични Връзки', 'group' => 'links'],
            ['name' => 'links.create', 'display_name' => 'Създай Връзка', 'group' => 'links'],
            ['name' => 'links.update', 'display_name' => 'Редактирай Връзка', 'group' => 'links'],
            ['name' => 'links.delete', 'display_name' => 'Изтрий Връзка', 'group' => 'links'],

            // Passwords
            ['name' => 'passwords.view', 'display_name' => 'Виж Пароли', 'group' => 'passwords'],
            ['name' => 'passwords.create', 'display_name' => 'Създай Парола', 'group' => 'passwords'],
            ['name' => 'passwords.update', 'display_name' => 'Редактирай Парола', 'group' => 'passwords'],
            ['name' => 'passwords.delete', 'display_name' => 'Изтрий Парола', 'group' => 'passwords'],

            // Presentations
            ['name' => 'presentations.view', 'display_name' => 'Виж Презентации', 'group' => 'presentations'],
            ['name' => 'presentations.create', 'display_name' => 'Създай Презентация', 'group' => 'presentations'],
            ['name' => 'presentations.update', 'display_name' => 'Редактирай Презентация', 'group' => 'presentations'],
            ['name' => 'presentations.delete', 'display_name' => 'Изтрий Презентация', 'group' => 'presentations'],

            // Offers
            ['name' => 'offers.view', 'display_name' => 'Виж Оферти', 'group' => 'offers'],
            ['name' => 'offers.create', 'display_name' => 'Създай Оферта', 'group' => 'offers'],
            ['name' => 'offers.update', 'display_name' => 'Редактирай Оферта', 'group' => 'offers'],
            ['name' => 'offers.delete', 'display_name' => 'Изтрий Оферта', 'group' => 'offers'],

            // Calculators
            ['name' => 'calculators.view', 'display_name' => 'Виж Калкулатори', 'group' => 'calculators'],
            ['name' => 'calculators.use', 'display_name' => 'Използвай Калкулатор', 'group' => 'calculators'],

            // Documents
            ['name' => 'documents.view', 'display_name' => 'Виж Документи', 'group' => 'documents'],
            ['name' => 'documents.download', 'display_name' => 'Свали Документ', 'group' => 'documents'],
            ['name' => 'documents.upload', 'display_name' => 'Качи Документ', 'group' => 'documents'],
            ['name' => 'documents.delete', 'display_name' => 'Изтрий Документ', 'group' => 'documents'],

            // Debit Notes
            ['name' => 'debit-notes.view', 'display_name' => 'Виж Дебит Ноти', 'group' => 'debit-notes'],
            ['name' => 'debit-notes.create', 'display_name' => 'Създай Дебит Нота', 'group' => 'debit-notes'],
            ['name' => 'debit-notes.update', 'display_name' => 'Редактирай Дебит Нота', 'group' => 'debit-notes'],
            ['name' => 'debit-notes.delete', 'display_name' => 'Изтрий Дебит Нота', 'group' => 'debit-notes'],

            // Marketing
            ['name' => 'marketing.view', 'display_name' => 'Виж Маркетинг', 'group' => 'marketing'],
            ['name' => 'marketing.manage', 'display_name' => 'Управлявай Маркетинг', 'group' => 'marketing'],

            // Library
            ['name' => 'library.view', 'display_name' => 'Виж Библиотека', 'group' => 'library'],
            ['name' => 'library.manage', 'display_name' => 'Управлявай Библиотека', 'group' => 'library'],

            // FPG Directory
            ['name' => 'fpg-directory.view', 'display_name' => 'Виж FPG Указател', 'group' => 'fpg-directory'],
            ['name' => 'fpg-directory.manage', 'display_name' => 'Управлявай FPG Указател', 'group' => 'fpg-directory'],

            // Content Pages
            ['name' => 'content.view', 'display_name' => 'Виж Съдържание', 'group' => 'content'],
            ['name' => 'content.manage', 'display_name' => 'Управлявай Съдържание', 'group' => 'content'],

            // Pay Accounts
            ['name' => 'pay-accounts.view', 'display_name' => 'Виж Плащания', 'group' => 'pay-accounts'],
            ['name' => 'pay-accounts.manage', 'display_name' => 'Управлявай Плащания', 'group' => 'pay-accounts'],

            // ZK Contacts
            ['name' => 'zk-contacts.view', 'display_name' => 'Виж ЗК Контакти', 'group' => 'zk-contacts'],
            ['name' => 'zk-contacts.manage', 'display_name' => 'Управлявай ЗК Контакти', 'group' => 'zk-contacts'],

            // Consultants
            ['name' => 'consultants.view', 'display_name' => 'Виж Консултанти', 'group' => 'consultants'],
            ['name' => 'consultants.create', 'display_name' => 'Създай Консултант', 'group' => 'consultants'],
            ['name' => 'consultants.update', 'display_name' => 'Редактирай Консултант', 'group' => 'consultants'],
            ['name' => 'consultants.delete', 'display_name' => 'Изтрий Консултант', 'group' => 'consultants'],

            // Clients
            ['name' => 'clients.view', 'display_name' => 'Виж Клиенти', 'group' => 'clients'],
            ['name' => 'clients.create', 'display_name' => 'Създай Клиент', 'group' => 'clients'],
            ['name' => 'clients.update', 'display_name' => 'Редактирай Клиент', 'group' => 'clients'],
            ['name' => 'clients.delete', 'display_name' => 'Изтрий Клиент', 'group' => 'clients'],

            // Commissions
            ['name' => 'commissions.view', 'display_name' => 'Виж Комисионни', 'group' => 'commissions'],
            ['name' => 'commissions.manage', 'display_name' => 'Управлявай Комисионни', 'group' => 'commissions'],

            // Policies
            ['name' => 'policies.view', 'display_name' => 'Виж Полици', 'group' => 'policies'],
            ['name' => 'policies.manage', 'display_name' => 'Управлявай Полици', 'group' => 'policies'],

            // Reviews
            ['name' => 'reviews.view', 'display_name' => 'Виж Ревюта', 'group' => 'reviews'],
            ['name' => 'reviews.create', 'display_name' => 'Създай Ревю', 'group' => 'reviews'],
            ['name' => 'reviews.update', 'display_name' => 'Редактирай Ревю', 'group' => 'reviews'],
            ['name' => 'reviews.delete', 'display_name' => 'Изтрий Ревю', 'group' => 'reviews'],
            ['name' => 'reviews.moderate', 'display_name' => 'Модерирай Ревюта', 'group' => 'reviews'],

            // Users
            ['name' => 'users.view', 'display_name' => 'Виж Потребители', 'group' => 'users'],
            ['name' => 'users.create', 'display_name' => 'Създай Потребител', 'group' => 'users'],
            ['name' => 'users.update', 'display_name' => 'Редактирай Потребител', 'group' => 'users'],
            ['name' => 'users.delete', 'display_name' => 'Изтрий Потребител', 'group' => 'users'],
            ['name' => 'users.manage-roles', 'display_name' => 'Управлявай Роли на Потребители', 'group' => 'users'],

            // Roles
            ['name' => 'roles.view', 'display_name' => 'Виж Роли', 'group' => 'roles'],
            ['name' => 'roles.create', 'display_name' => 'Създай Роля', 'group' => 'roles'],
            ['name' => 'roles.update', 'display_name' => 'Редактирай Роля', 'group' => 'roles'],
            ['name' => 'roles.delete', 'display_name' => 'Изтрий Роля', 'group' => 'roles'],

            // Permissions
            ['name' => 'permissions.view', 'display_name' => 'Виж Права', 'group' => 'permissions'],
            ['name' => 'permissions.assign', 'display_name' => 'Назначавай Права', 'group' => 'permissions'],

            // Audit Logs
            ['name' => 'audit.view', 'display_name' => 'Виж Одит Логове', 'group' => 'audit'],
        ];

        foreach ($permissions as $permissionData) {
            Permission::firstOrCreate(
                ['name' => $permissionData['name']],
                $permissionData
            );
        }
    }
}
