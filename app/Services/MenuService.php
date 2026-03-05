<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;

class MenuService
{
    public static function getMenuItems(): array
    {
        return app(self::class)->getMenu();
    }

    public function getMenu(): array
    {
        $user = Auth::user();
        
        if (!$user) {
            return [];
        }

        $menu = [
            [
                'label' => 'Табло',
                'icon' => 'chart-pie',
                'route' => 'dashboard',
                'permission' => 'dashboard.view',
            ],
            [
                'label' => 'Връзки',
                'icon' => 'link',
                'children' => [
                    ['label' => 'Всички връзки', 'route' => 'links.index', 'permission' => 'links.view'],
                    ['label' => 'Пароли', 'route' => 'passwords.index', 'permission' => 'passwords.view'],
                ],
            ],
            [
                'label' => 'Презентации',
                'icon' => 'presentation',
                'route' => 'presentations.index',
                'permission' => 'presentations.view',
            ],
            [
                'label' => 'Оферти',
                'icon' => 'document-text',
                'route' => 'offers.index',
                'permission' => 'offers.view',
            ],
            [
                'label' => 'Калкулатори',
                'icon' => 'calculator',
                'route' => 'calculators.index',
                'permission' => 'calculators.view',
            ],
            [
                'label' => 'Документи',
                'icon' => 'folder',
                'route' => 'documents.index',
                'permission' => 'documents.view',
            ],
            [
                'label' => 'Дебит Ноти',
                'icon' => 'credit-card',
                'route' => 'debit-notes.index',
                'permission' => 'debit-notes.view',
            ],
            [
                'label' => 'Маркетинг',
                'icon' => 'speakerphone',
                'route' => 'marketing.index',
                'permission' => 'marketing.view',
            ],
            [
                'label' => 'Библиотека',
                'icon' => 'library',
                'route' => 'library.index',
                'permission' => 'library.view',
            ],
            [
                'label' => 'FPG Указател',
                'icon' => 'users',
                'route' => 'fpg-directory.index',
                'permission' => 'fpg-directory.view',
            ],
            [
                'label' => 'Съдържание',
                'icon' => 'document',
                'children' => [
                    ['label' => 'Пенсионен фонд', 'route' => 'content.page', 'params' => ['slug' => 'pension-fund'], 'permission' => 'content.view'],
                    ['label' => 'ПФ Портал', 'route' => 'content.page', 'params' => ['slug' => 'pf-portal'], 'permission' => 'content.view'],
                    ['label' => 'Имоти', 'route' => 'content.page', 'params' => ['slug' => 'properties'], 'permission' => 'content.view'],
                    ['label' => 'Лечение в чужбина', 'route' => 'content.page', 'params' => ['slug' => 'treatment-abroad'], 'permission' => 'content.view'],
                    ['label' => 'Екскурзии', 'route' => 'content.page', 'params' => ['slug' => 'trips'], 'permission' => 'content.view'],
                ],
            ],
            [
                'label' => 'Плащания',
                'icon' => 'currency-dollar',
                'route' => 'pay-accounts.index',
                'permission' => 'pay-accounts.view',
            ],
            [
                'label' => 'ЗК Контакти',
                'icon' => 'phone',
                'route' => 'zk-contacts.index',
                'permission' => 'zk-contacts.view',
            ],
            [
                'label' => 'Консултанти',
                'icon' => 'user-group',
                'route' => 'consultants.index',
                'permission' => 'consultants.view',
            ],
            [
                'label' => 'Клиенти',
                'icon' => 'users',
                'route' => 'clients.index',
                'permission' => 'clients.view',
            ],
            [
                'label' => 'Комисионни',
                'icon' => 'cash',
                'route' => 'commissions.index',
                'permission' => 'commissions.view',
            ],
            [
                'label' => 'Полици',
                'icon' => 'shield-check',
                'route' => 'policies.index',
                'permission' => 'policies.view',
            ],
        ];

        // Admin section
        if ($user->hasAccess('users.view') || $user->hasAccess('roles.view') || $user->hasAccess('audit.view')) {
            $menu[] = ['type' => 'divider', 'label' => 'Администрация'];
            
            if ($user->hasAccess('users.view')) {
                $menu[] = [
                    'label' => 'Потребители',
                    'icon' => 'user-cog',
                    'route' => 'users.index',
                    'permission' => 'users.view',
                ];
            }
            
            if ($user->hasAccess('roles.view')) {
                $menu[] = [
                    'label' => 'Роли и Права',
                    'icon' => 'shield-key',
                    'route' => 'roles.index',
                    'permission' => 'roles.view',
                ];
            }
            
            if ($user->hasAccess('audit.view')) {
                $menu[] = [
                    'label' => 'Одит Логове',
                    'icon' => 'clipboard-list',
                    'route' => 'audit-logs.index',
                    'permission' => 'audit.view',
                ];
            }
        }

        return $this->filterByPermissions($menu, $user);
    }

    private function filterByPermissions(array $menu, $user): array
    {
        $filtered = [];

        foreach ($menu as $item) {
            if (isset($item['type']) && $item['type'] === 'divider') {
                $filtered[] = $item;
                continue;
            }

            if (isset($item['children'])) {
                $filteredChildren = [];
                foreach ($item['children'] as $child) {
                    if (!isset($child['permission']) || $user->hasAccess($child['permission'])) {
                        $filteredChildren[] = $child;
                    }
                }
                if (!empty($filteredChildren)) {
                    $item['children'] = $filteredChildren;
                    $filtered[] = $item;
                }
            } elseif (!isset($item['permission']) || $user->hasAccess($item['permission'])) {
                $filtered[] = $item;
            }
        }

        return $filtered;
    }

    public function isActive(string $route, array $params = []): bool
    {
        $currentRoute = request()->route()->getName();
        $currentParams = request()->route()->parameters();

        if ($currentRoute !== $route) {
            return false;
        }

        foreach ($params as $key => $value) {
            if (!isset($currentParams[$key]) || $currentParams[$key] !== $value) {
                return false;
            }
        }

        return true;
    }

    public function isActiveParent(array $children): bool
    {
        foreach ($children as $child) {
            if (isset($child['route']) && $this->isActive($child['route'], $child['params'] ?? [])) {
                return true;
            }
        }
        return false;
    }
}
