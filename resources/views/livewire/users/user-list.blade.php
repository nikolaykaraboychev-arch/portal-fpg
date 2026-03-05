<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-[var(--text-primary)]">Потребители</h1>
            <p class="mt-1 text-sm text-[var(--text-muted)]">Управление на потребителите и техните роли</p>
        </div>
        <button wire:click="openModal()" class="btn btn-primary">
            <span>➕</span>
            <span>Нов потребител</span>
        </button>
    </div>

    {{-- Filters --}}
    <div class="command-bar" x-data="{ openFilters: false }">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-1 flex-col gap-3 lg:flex-row">
                <label class="search-field">
                    <input type="text" class="input-field text-sm" placeholder="Търси по име или имейл..." wire:model.debounce.300ms="search">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="w-4 h-4">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m16 16 4 4" stroke-linecap="round" />
                    </svg>
                </label>
                <select wire:model.live="roleFilter" class="input-field text-sm lg:w-48">
                    <option value="">Всички роли</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                    @endforeach
                </select>
                <select wire:model.live="statusFilter" class="input-field text-sm lg:w-48">
                    <option value="">Всички статуси</option>
                    <option value="1">Активни</option>
                    <option value="0">Неактивни</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Users Table --}}
    <x-ui.card title="Потребители" subtitle="Списък на всички потребители в системата">
        <div class="hidden overflow-x-auto lg:block">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Потребител</th>
                        <th>Роли</th>
                        <th>Създаден</th>
                        <th>Статус</th>
                        <th class="text-right">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[var(--surface-muted)] text-sm font-medium text-[var(--text-secondary)]">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <p class="font-medium text-[var(--text-primary)]">{{ $user->name }}</p>
                                        <p class="text-sm text-[var(--text-muted)]">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="flex flex-wrap gap-1">
                                    @foreach($user->roles as $role)
                                        <span class="ui-chip">{{ $role->name }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="text-sm text-[var(--text-muted)]">
                                {{ $user->created_at->format('d.m.Y H:i') }}
                            </td>
                            <td>
                                @if($user->is_active)
                                    <span class="ui-chip ui-chip--success">Активен</span>
                                @else
                                    <span class="ui-chip ui-chip--danger">Неактивен</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex justify-end gap-2">
                                    <button wire:click="openModal({{ $user->id }})" class="btn btn-secondary btn-sm">Редакция</button>
                                    <button wire:click="delete({{ $user->id }})" wire:confirm="Сигурни ли сте?" class="btn btn-danger btn-sm">Изтрий</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-[var(--text-muted)]">Няма намерени потребители</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="space-y-3 lg:hidden">
            @forelse($users as $user)
                <div class="rounded-3xl border border-[var(--border-default)] bg-[var(--surface-card)] p-4">
                    <div class="flex items-start justify-between">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[var(--surface-muted)] text-sm font-medium text-[var(--text-secondary)]">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                            <div>
                                <p class="font-medium text-[var(--text-primary)]">{{ $user->name }}</p>
                                <p class="text-sm text-[var(--text-muted)]">{{ $user->email }}</p>
                            </div>
                        </div>
                        @if($user->is_active)
                            <span class="ui-chip ui-chip--success">Активен</span>
                        @else
                            <span class="ui-chip ui-chip--danger">Неактивен</span>
                        @endif
                    </div>
                    <div class="mt-3 flex flex-wrap gap-1">
                        @foreach($user->roles as $role)
                            <span class="ui-chip">{{ $role->name }}</span>
                        @endforeach
                    </div>
                    <div class="mt-3 flex justify-end gap-2">
                        <button wire:click="openModal({{ $user->id }})" class="btn btn-secondary btn-sm">Редакция</button>
                        <button wire:click="delete({{ $user->id }})" wire:confirm="Сигурни ли сте?" class="btn btn-danger btn-sm">Изтрий</button>
                    </div>
                </div>
            @empty
                <p class="rounded-3xl border border-dashed border-[var(--border-default)] px-4 py-6 text-center text-[var(--text-muted)]">Няма намерени потребители</p>
            @endforelse
        </div>

        @if($users->hasPages())
            <div class="border-t border-[var(--border-default)] pt-4">
                {{ $users->links() }}
            </div>
        @endif
    </x-ui.card>

    {{-- Modal --}}
    @if($showModal)
        <div class="fixed inset-0 z-40 bg-black/40" wire:click="closeModal"></div>
        <div class="fixed inset-y-0 right-0 z-50 w-full max-w-xl bg-[var(--surface-card)] shadow-layer px-6 py-6 overflow-y-auto">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs uppercase tracking-wide text-[var(--text-muted)]">{{ $editingUser ? 'Редакция' : 'Нов потребител' }}</p>
                    <h3 class="text-2xl font-semibold text-[var(--text-primary)]">{{ $editingUser ? 'Обнови потребителя' : 'Създай потребител' }}</h3>
                </div>
                <button type="button" class="btn btn-tertiary" wire:click="closeModal">✕</button>
            </div>

            <form wire:submit="save" class="mt-6 space-y-4">
                <div>
                    <label class="form-label">Име</label>
                    <input type="text" wire:model="name" class="input-field" placeholder="Име на потребителя">
                    @error('name')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label">Имейл</label>
                    <input type="email" wire:model="email" class="input-field" placeholder="email@example.com">
                    @error('email')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>

                @if(!$editingUser || $password)
                    <div>
                        <label class="form-label">{{ $editingUser ? 'Нова парола (оставете празно за без промяна)' : 'Парола' }}</label>
                        <input type="password" wire:model="password" class="input-field" placeholder="••••••••">
                        @error('password')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>

                    @if($password)
                        <div>
                            <label class="form-label">Потвърди парола</label>
                            <input type="password" wire:model="password_confirmation" class="input-field" placeholder="••••••••">
                        </div>
                    @endif
                @endif

                <div>
                    <label class="form-label mb-2 block">Роли</label>
                    <div class="space-y-2">
                        @foreach($roles as $role)
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" wire:model="userRoles" value="{{ $role->id }}" class="rounded border-[var(--border-default)]">
                                <span class="text-sm text-[var(--text-secondary)]">{{ $role->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" wire:model="is_active" class="rounded border-[var(--border-default)]">
                        <span class="text-sm text-[var(--text-secondary)]">Активен потребител</span>
                    </label>
                </div>

                <div class="mt-8 flex justify-end gap-2">
                    <button type="button" class="btn btn-tertiary" wire:click="closeModal">Откажи</button>
                    <button type="submit" class="btn btn-primary">{{ $editingUser ? 'Запази' : 'Създай' }}</button>
                </div>
            </form>
        </div>
    @endif
</div>