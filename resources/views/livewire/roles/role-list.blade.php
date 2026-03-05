<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-[var(--text-primary)]">Роли и Права</h1>
            <p class="mt-1 text-sm text-[var(--text-muted)]">Управление на потребителски роли и права за достъп</p>
        </div>
        @can('roles.edit')
        <button wire:click="openCreateModal" class="btn btn-primary">
            <span>➕</span>
            <span>Нова Роля</span>
        </button>
        @endcan
    </div>

    {{-- Filters --}}
    <div class="command-bar">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-1 flex-col gap-3 lg:flex-row">
                <label class="search-field">
                    <input type="text" class="input-field text-sm" placeholder="Търси роли..." wire:model.debounce.300ms="search">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="w-4 h-4">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m16 16 4 4" stroke-linecap="round" />
                    </svg>
                </label>
            </div>
            @if($search)
            <button wire:click="clearFilters" class="btn btn-secondary btn-sm">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
                Изчисти
            </button>
            @endif
        </div>
    </div>

    {{-- Roles Table --}}
    <x-ui.card title="Роли" subtitle="Списък на всички роли в системата">
        <div class="hidden overflow-x-auto lg:block">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th wire:click="sortBy('name')" class="cursor-pointer hover:bg-[var(--surface-muted)]">
                            <div class="flex items-center gap-1">
                                Име
                                @if($sortField === 'name')
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $sortDirection === 'asc' ? 'M5 15l7-7 7 7' : 'M19 9l-7 7-7-7' }}"></path>
                                    </svg>
                                @endif
                            </div>
                        </th>
                        <th>Етикет</th>
                        <th>Описание</th>
                        <th class="text-center">Потребители</th>
                        <th class="text-center">Права</th>
                        <th class="text-right">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($roles as $role)
                        <tr>
                            <td>
                                <div class="flex items-center gap-2">
                                    <span class="font-medium text-[var(--text-primary)]">{{ $role->label }}</span>
                                    @if(in_array($role->name, ['super-admin', 'admin', 'manager', 'user']))
                                        <span class="ui-chip ui-chip--info text-xs">Системна</span>
                                    @endif
                                    @if($role->name === 'super-admin')
                                        <span class="ui-chip ui-chip--warning text-xs">Super Admin</span>
                                    @endif
                                </div>
                                <span class="text-sm text-[var(--text-muted)]">{{ $role->name }}</span>
                            </td>
                            <td class="text-[var(--text-secondary)]">{{ $role->label }}</td>
                            <td class="text-[var(--text-secondary)] max-w-xs truncate">{{ $role->description ?? '—' }}</td>
                            <td class="text-center">
                                <span class="ui-chip">{{ $role->users_count }}</span>
                            </td>
                            <td class="text-center">
                                <span class="ui-chip ui-chip--success">{{ $role->permissions_count }}</span>
                            </td>
                            <td>
                                <div class="flex justify-end gap-2">
                                    @can('roles.edit')
                                        @if($role->name !== 'super-admin')
                                            <button wire:click="openPermissionMatrix({{ $role->id }})" class="btn btn-secondary btn-sm" title="Права">
                                                🔐 Права
                                            </button>
                                            <button wire:click="openEditModal({{ $role->id }})" class="btn btn-secondary btn-sm" title="Редактирай">
                                                ✏️
                                            </button>
                                        @endif
                                        @if(!in_array($role->name, ['super-admin', 'admin', 'manager', 'user']))
                                            <button wire:click="delete({{ $role->id }})" wire:confirm="Сигурни ли сте, че искате да изтриете тази роля?" class="btn btn-danger btn-sm" title="Изтрий">
                                                🗑️
                                            </button>
                                        @endif
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-[var(--text-muted)]">Няма намерени роли</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="space-y-3 lg:hidden">
            @forelse($roles as $role)
                <div class="rounded-3xl border border-[var(--border-default)] bg-[var(--surface-card)] p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="flex items-center gap-2">
                                <p class="font-medium text-[var(--text-primary)]">{{ $role->label }}</p>
                                @if(in_array($role->name, ['super-admin', 'admin', 'manager', 'user']))
                                    <span class="ui-chip ui-chip--info text-xs">Системна</span>
                                @endif
                            </div>
                            <p class="text-sm text-[var(--text-muted)]">{{ $role->name }}</p>
                        </div>
                    </div>
                    <div class="mt-3 flex items-center gap-4 text-sm">
                        <span class="text-[var(--text-secondary)]">👥 {{ $role->users_count }}</span>
                        <span class="text-[var(--text-secondary)]">🔐 {{ $role->permissions_count }}</span>
                    </div>
                    <div class="mt-3 flex justify-end gap-2">
                        @can('roles.edit')
                            @if($role->name !== 'super-admin')
                                <button wire:click="openPermissionMatrix({{ $role->id }})" class="btn btn-secondary btn-sm">Права</button>
                                <button wire:click="openEditModal({{ $role->id }})" class="btn btn-secondary btn-sm">Редакция</button>
                            @endif
                            @if(!in_array($role->name, ['super-admin', 'admin', 'manager', 'user']))
                                <button wire:click="delete({{ $role->id }})" wire:confirm="Сигурни ли сте?" class="btn btn-danger btn-sm">Изтрий</button>
                            @endif
                        @endcan
                    </div>
                </div>
            @empty
                <p class="rounded-3xl border border-dashed border-[var(--border-default)] px-4 py-6 text-center text-[var(--text-muted)]">Няма намерени роли</p>
            @endforelse
        </div>

        @if($roles->hasPages())
            <div class="border-t border-[var(--border-default)] pt-4">
                {{ $roles->links() }}
            </div>
        @endif
    </x-ui.card>

    {{-- Create/Edit Role Modal --}}
    @if($showModal)
        <div class="fixed inset-0 z-40 bg-black/40" wire:click="closeModal"></div>
        <div class="fixed inset-y-0 right-0 z-50 w-full max-w-xl bg-[var(--surface-card)] shadow-layer px-6 py-6 overflow-y-auto">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs uppercase tracking-wide text-[var(--text-muted)]">{{ $editingId ? 'Редакция' : 'Нова роля' }}</p>
                    <h3 class="text-2xl font-semibold text-[var(--text-primary)]">{{ $editingId ? 'Обнови ролята' : 'Създай роля' }}</h3>
                </div>
                <button type="button" class="btn btn-tertiary" wire:click="closeModal">✕</button>
            </div>

            <form wire:submit="save" class="mt-6 space-y-4">
                <div>
                    <label class="form-label">Име <span class="text-red-500">*</span></label>
                    <input type="text" wire:model="name" class="input-field" placeholder="напр. content-manager">
                    @error('name')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
                    <p class="text-xs text-[var(--text-muted)] mt-1">Само малки букви, цифри и тирета</p>
                </div>

                <div>
                    <label class="form-label">Етикет <span class="text-red-500">*</span></label>
                    <input type="text" wire:model="label" class="input-field" placeholder="напр. Content Manager">
                    @error('label')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label">Описание</label>
                    <textarea wire:model="description" class="input-field" rows="3" placeholder="Описание на ролята..."></textarea>
                    @error('description')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="mt-8 flex justify-end gap-2">
                    <button type="button" class="btn btn-tertiary" wire:click="closeModal">Откажи</button>
                    <button type="submit" class="btn btn-primary">{{ $editingId ? 'Запази' : 'Създай' }}</button>
                </div>
            </form>
        </div>
    @endif

    {{-- Permission Matrix Modal --}}
    @if($showPermissionModal && $matrixRole)
        <div class="fixed inset-0 z-40 bg-black/40" wire:click="closePermissionModal"></div>
        <div class="fixed inset-y-0 right-0 z-50 w-full max-w-4xl bg-[var(--surface-card)] shadow-layer px-6 py-6 overflow-y-auto">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs uppercase tracking-wide text-[var(--text-muted)]">Права за достъп</p>
                    <h3 class="text-2xl font-semibold text-[var(--text-primary)]">{{ $matrixRole->label }}</h3>
                </div>
                <button type="button" class="btn btn-tertiary" wire:click="closePermissionModal">✕</button>
            </div>

            <p class="mt-4 text-sm text-[var(--text-secondary)]">
                Изберете кои права да има ролята <strong>{{ $matrixRole->label }}</strong>.
                Super Admin ролята има автоматично всички права.
            </p>

            <div class="mt-6 space-y-4">
                @foreach($permissionsByModule as $module => $permissions)
                    <div class="border border-[var(--border-default)] rounded-xl overflow-hidden">
                        <div class="bg-[var(--surface-muted)] px-4 py-3 flex items-center justify-between">
                            <h4 class="font-medium text-[var(--text-primary)] capitalize">{{ str_replace('-', ' ', $module) }}</h4>
                            <button
                                type="button"
                                wire:click="toggleModule('{{ $module }}')"
                                class="text-sm text-blue-600 hover:text-blue-800 dark:text-blue-400"
                            >
                                @php
                                    $moduleIds = $permissions->pluck('id')->toArray();
                                    $allSelected = count(array_diff($moduleIds, $matrixPermissions)) === 0;
                                @endphp
                                @if($allSelected)
                                    Премахни всички
                                @else
                                    Избери всички
                                @endif
                            </button>
                        </div>
                        <div class="p-4 grid grid-cols-2 md:grid-cols-3 gap-2">
                            @foreach($permissions as $permission)
                                <label class="flex items-center gap-2 cursor-pointer hover:bg-[var(--surface-muted)] p-2 rounded-lg transition-colors">
                                    <input
                                        type="checkbox"
                                        @if(in_array($permission->id, $matrixPermissions)) checked @endif
                                        wire:click="togglePermission({{ $permission->id }})"
                                        class="w-4 h-4 rounded border-[var(--border-default)] text-blue-600 focus:ring-blue-500"
                                    >
                                    <span class="text-sm text-[var(--text-secondary)]">{{ $permission->label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8 flex justify-between items-center pt-4 border-t border-[var(--border-default)]">
                <p class="text-sm text-[var(--text-muted)]">
                    Избрани права: <strong>{{ count($matrixPermissions) }}</strong>
                </p>
                <div class="flex gap-2">
                    <button type="button" class="btn btn-tertiary" wire:click="closePermissionModal">Откажи</button>
                    <button type="button" class="btn btn-primary" wire:click="savePermissions">Запази Правата</button>
                </div>
            </div>
        </div>
    @endif
</div>