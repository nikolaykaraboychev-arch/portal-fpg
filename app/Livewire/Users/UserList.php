<?php

namespace App\Livewire\Users;

use App\Livewire\BaseComponent;
use App\Models\AuditLog;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\WithPagination;

class UserList extends BaseComponent
{
    use WithPagination;

    // Filters
    public string $search = '';
    public ?int $roleFilter = null;
    public string $statusFilter = '';
    public string $sortField = 'created_at';
    public string $sortDirection = 'desc';

    // Modal
    public bool $showModal = false;
    public ?int $editingId = null;
    public string $modalMode = 'create';

    // Form fields
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public array $selectedRoles = [];
    public bool $isActive = true;

    public int $perPage = 15;

    protected $queryString = [
        'search' => ['except' => ''],
        'roleFilter' => ['except' => null],
        'statusFilter' => ['except' => ''],
        'sortField' => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc'],
    ];

    protected function getPermission(): string
    {
        return 'users.view';
    }

    protected function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'selectedRoles' => 'array',
            'isActive' => 'boolean',
        ];

        if ($this->modalMode === 'create') {
            $rules['password'] = 'required|string|min:8|confirmed';
        } else {
            $rules['email'] = 'required|email|unique:users,email,' . $this->editingId;
            $rules['password'] = 'nullable|string|min:8|confirmed';
        }

        return $rules;
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingRoleFilter()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function sortBy($field)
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
        $this->authorize('users.create');
        $this->modalMode = 'create';
        $this->editingId = null;
        $this->resetForm();
        $this->showModal = true;
    }

    public function openEditModal($id)
    {
        $this->authorize('users.edit');
        $user = User::with('roles')->findOrFail($id);

        $this->modalMode = 'edit';
        $this->editingId = $id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->isActive = $user->is_active;
        $this->selectedRoles = $user->roles->pluck('id')->toArray();
        $this->password = '';
        $this->password_confirmation = '';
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
        $this->email = '';
        $this->password = '';
        $this->password_confirmation = '';
        $this->selectedRoles = [];
        $this->isActive = true;
        $this->resetValidation();
    }

    public function save()
    {
        $this->authorize($this->modalMode === 'create' ? 'users.create' : 'users.edit');
        $this->validate();

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'is_active' => $this->isActive,
        ];

        if ($this->password) {
            $data['password'] = Hash::make($this->password);
        }

        if ($this->modalMode === 'create') {
            $user = User::create($data);
            $this->logActivity('create', $user);
            $this->dispatch('notify', type: 'success', message: 'Потребителят е създаден успешно.');
        } else {
            $user = User::findOrFail($this->editingId);
            $oldValues = $user->toArray();
            $user->update($data);
            $this->logActivity('update', $user, ['old' => $oldValues]);
            $this->dispatch('notify', type: 'success', message: 'Потребителят е обновен успешно.');
        }

        $user->roles()->sync($this->selectedRoles);
        $this->closeModal();
    }

    public function toggleActive($id)
    {
        $this->authorize('users.edit');
        
        $user = User::findOrFail($id);
        $oldStatus = $user->is_active;
        $user->update(['is_active' => !$user->is_active]);
        
        $this->logActivity('toggle_active', $user, [
            'old_status' => $oldStatus,
            'new_status' => $user->is_active
        ]);
        
        $status = $user->is_active ? 'активиран' : 'деактивиран';
        $this->dispatch('notify', type: 'success', message: "Потребителят е {$status}.");
    }

    public function delete($id)
    {
        $this->authorize('users.delete');
        
        $key = 'user-delete.' . auth()->id();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->dispatch('notify', type: 'error', message: 'Too many delete attempts. Please wait.');
            return;
        }
        RateLimiter::hit($key, 60);

        $user = User::findOrFail($id);
        
        if ($user->id === auth()->id()) {
            $this->dispatch('notify', type: 'error', message: 'Не можете да изтриете собствения си профил.');
            return;
        }

        if ($user->hasRole('admin') && User::whereHas('roles', fn($q) => $q->where('name', 'admin'))->count() <= 1) {
            $this->dispatch('notify', type: 'error', message: 'Не можете да изтриете последния администратор.');
            return;
        }

        $this->logActivity('delete', $user);
        $user->delete();
        $this->dispatch('notify', type: 'success', message: 'Потребителят е изтрит.');
    }

    public function clearFilters()
    {
        $this->search = '';
        $this->roleFilter = null;
        $this->statusFilter = '';
        $this->resetPage();
    }

    protected function logActivity(string $action, $user, array $extra = []): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'entity_type' => 'User',
            'entity_id' => $user->id,
            'old_values' => $extra['old'] ?? null,
            'new_values' => $user->fresh()->toArray(),
            'ip_address' => request()->ip(),
            'url' => request()->url(),
            'metadata' => $extra,
        ]);
    }

    public function render()
    {
        $query = User::with('roles');

        if ($this->search) {
            $search = $this->sanitizeLike($this->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        if ($this->roleFilter) {
            $query->whereHas('roles', function ($q) {
                $q->where('roles.id', $this->roleFilter);
            });
        }

        if ($this->statusFilter !== '') {
            $query->where('is_active', $this->statusFilter === 'active');
        }

        $users = $query->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        $roles = Role::all();

        return view('livewire.users.user-list', [
            'users' => $users,
            'roles' => $roles,
        ])->layout('layouts.portal');
    }
}
