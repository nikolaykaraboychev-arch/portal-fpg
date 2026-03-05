<?php

namespace App\Livewire\Roles;

use App\Models\AuditLog;
use App\Models\Permission;
use App\Models\Role;
use Livewire\WithPagination;

class RoleList extends \App\Livewire\BaseComponent
{
    use WithPagination;

    // Filters
    public string $search = '';
    public string $sortField = 'name';
    public string $sortDirection = 'asc';

    // Modal
    public bool $showModal = false;
    public bool $showPermissionModal = false;
    public ?int $editingId = null;

    // Form fields
    public string $name = '';
    public string $label = '';
    public string $description = '';
    public array $selectedPermissions = [];

    // Permission matrix
    public ?int $matrixRoleId = null;
    public array $matrixPermissions = [];

    protected $queryString = [
        'search' => ['except' => ''],
        'sortField' => ['except' => 'name'],
        'sortDirection' => ['except' => 'asc'],
    ];

    protected function getPermission(): string
    {
        return 'roles.view';
    }

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255|regex:/^[a-z0-9-]+$/|unique:roles,name,' . $this->editingId,
            'label' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
        ];
    }

    protected function messages(): array
    {
        return [
            'name.regex' => 'Името трябва да съдържа само малки букви, цифри и тирета.',
            'name.unique' => 'Това име вече съществува.',
        ];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function sortBy(string $field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function openCreateModal()
    {
        $this->authorize('roles.edit');
        $this->editingId = null;
        $this->resetForm();
        $this->showModal = true;
    }

    public function openEditModal(int $id)
    {
        $this->authorize('roles.edit');
        $role = Role::findOrFail($id);

        // Prevent editing super-admin
        if ($role->name === 'super-admin') {
            $this->dispatch('notify', type: 'error', message: 'Super Admin ролята не може да се редактира.');
            return;
        }

        $this->editingId = $id;
        $this->name = $role->name;
        $this->label = $role->label;
        $this->description = $role->description ?? '';
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->name = '';
        $this->label = '';
        $this->description = '';
        $this->resetValidation();
    }

    public function save()
    {
        $this->authorize('roles.edit');
        $this->validate();

        $data = [
            'name' => $this->name,
            'label' => $this->label,
            'description' => $this->description,
        ];

        if ($this->editingId) {
            $role = Role::findOrFail($this->editingId);
            $oldValues = $role->toArray();
            $role->update($data);
            $this->logActivity('update', $role, ['old' => $oldValues]);
            $this->dispatch('notify', type: 'success', message: 'Ролята е обновена успешно.');
        } else {
            $role = Role::create($data);
            $this->logActivity('create', $role);
            $this->dispatch('notify', type: 'success', message: 'Ролята е създадена успешно.');
        }

        $this->closeModal();
    }

    public function delete(int $id)
    {
        $this->authorize('roles.edit');

        $role = Role::findOrFail($id);

        // Prevent deleting system roles
        if (in_array($role->name, ['super-admin', 'admin', 'manager', 'user'])) {
            $this->dispatch('notify', type: 'error', message: 'Системните роли не могат да се изтриват.');
            return;
        }

        // Check if role has users
        if ($role->users()->count() > 0) {
            $this->dispatch('notify', type: 'error', message: 'Не можете да изтриете роля, която има потребители.');
            return;
        }

        $this->logActivity('delete', $role);
        $role->delete();
        $this->dispatch('notify', type: 'success', message: 'Ролята е изтрита.');
    }

    public function openPermissionMatrix(int $id)
    {
        $this->authorize('roles.edit');

        $role = Role::findOrFail($id);

        // Prevent editing super-admin permissions
        if ($role->name === 'super-admin') {
            $this->dispatch('notify', type: 'error', message: 'Super Admin има всички права автоматично.');
            return;
        }

        $this->matrixRoleId = $id;
        $this->matrixPermissions = $role->permissions->pluck('id')->toArray();
        $this->showPermissionModal = true;
    }

    public function closePermissionModal()
    {
        $this->showPermissionModal = false;
        $this->matrixRoleId = null;
        $this->matrixPermissions = [];
    }

    public function togglePermission(int $permissionId)
    {
        if (in_array($permissionId, $this->matrixPermissions)) {
            $this->matrixPermissions = array_diff($this->matrixPermissions, [$permissionId]);
        } else {
            $this->matrixPermissions[] = $permissionId;
        }
    }

    public function toggleModule(string $module)
    {
        $modulePermissionIds = Permission::where('module', $module)->pluck('id')->toArray();
        $allSelected = count(array_diff($modulePermissionIds, $this->matrixPermissions)) === 0;

        if ($allSelected) {
            // Remove all module permissions
            $this->matrixPermissions = array_diff($this->matrixPermissions, $modulePermissionIds);
        } else {
            // Add all module permissions
            $this->matrixPermissions = array_unique(array_merge($this->matrixPermissions, $modulePermissionIds));
        }
    }

    public function savePermissions()
    {
        $this->authorize('roles.edit');

        $role = Role::findOrFail($this->matrixRoleId);
        $oldPermissions = $role->permissions->pluck('id')->toArray();

        $role->permissions()->sync($this->matrixPermissions);

        $this->logActivity('update_permissions', $role, [
            'old_permissions' => $oldPermissions,
            'new_permissions' => $this->matrixPermissions,
        ]);

        $this->dispatch('notify', type: 'success', message: 'Правата са обновени.');
        $this->closePermissionModal();
    }

    public function clearFilters()
    {
        $this->search = '';
        $this->resetPage();
    }

    protected function logActivity(string $action, $role, array $extra = []): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'entity_type' => 'Role',
            'entity_id' => $role->id,
            'old_values' => $extra['old'] ?? null,
            'new_values' => $role->fresh()?->toArray(),
            'ip_address' => request()->ip(),
            'url' => request()->url(),
            'metadata' => $extra,
        ]);
    }

    public function render()
    {
        $query = Role::withCount(['users', 'permissions']);

        if ($this->search) {
            $search = $this->sanitizeLike($this->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('label', 'like', '%' . $search . '%');
            });
        }

        $roles = $query->orderBy($this->sortField, $this->sortDirection)
            ->paginate(15);

        // Get all permissions grouped by module for permission matrix
        $permissionsByModule = Permission::all()
            ->groupBy('module')
            ->sortKeys();

        // Get role for permission matrix
        $matrixRole = $this->matrixRoleId ? Role::find($this->matrixRoleId) : null;

        return view('livewire.roles.role-list', [
            'roles' => $roles,
            'permissionsByModule' => $permissionsByModule,
            'matrixRole' => $matrixRole,
        ])->layout('layouts.portal');
    }
}