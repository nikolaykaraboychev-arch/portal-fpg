<div class="space-y-6">
    {{-- Stats --}}
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.stat-card label="Общо клиенти" :value="number_format($stats['total'])" :delta="'+'.$stats['newThisMonth'].' този месец'" />
        <x-ui.stat-card label="Активни" :value="number_format($stats['active'])" :delta="'+12%'" />
        <x-ui.stat-card label="Неактивни" :value="number_format($stats['inactive'])" :delta="'-3%'" :positive="false" />
        <x-ui.stat-card label="Средно на консултант" :value="$stats['active'] ? number_format($stats['total'] / max($stats['active'], 1), 1) : '0.0'" delta-label="Разпределение" />
    </div>

    {{-- Filters --}}
    <div class="command-bar" x-data="{ openFilters: false }" x-cloak>
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-1 flex-col gap-3 lg:flex-row">
                <label class="search-field">
                    <input
                        type="text"
                        class="input-field text-sm"
                        placeholder="Търси по име, телефон или имейл"
                        wire:model.debounce.400ms="search"
                    >
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="w-4 h-4">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m16 16 4 4" stroke-linecap="round" />
                    </svg>
                    @if($search)
                        <button type="button" class="clear-btn" wire:click="$set('search','')">✕</button>
                    @endif
                </label>
                <select wire:model.live="statusFilter" class="input-field text-sm lg:w-48">
                    <option value="">Всички статуси</option>
                    <option value="active">Активни</option>
                    <option value="inactive">Неактивни</option>
                </select>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" class="btn btn-secondary" @click="openFilters = !openFilters">Допълнителни филтри</button>
                <button type="button" class="btn btn-primary" wire:click="openCreateDrawer">+ Нов клиент</button>
            </div>
        </div>

        <div class="advanced-filter-panel" x-show="openFilters" x-transition.opacity.duration.150ms>
            <div class="flex items-center justify-between">
                <p class="text-sm font-semibold text-[var(--text-primary)]">Разширени филтри</p>
                <button type="button" class="text-xs text-[var(--text-muted)] hover:text-[var(--text-primary)]" @click="openFilters = false">Затвори</button>
            </div>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="form-label">Консултант</label>
                    <select wire:model.live="consultantFilter" class="input-field">
                        <option value="">Всички</option>
                        @foreach($consultants as $consultant)
                            <option value="{{ $consultant->id }}">{{ $consultant->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Статус</label>
                    <select wire:model.live="statusFilter" class="input-field">
                        <option value="">Всички</option>
                        <option value="active">Активен</option>
                        <option value="inactive">Неактивен</option>
                    </select>
                </div>
            </div>
            <div class="mt-4 flex justify-end gap-2">
                <button type="button" class="btn btn-tertiary" @click="openFilters = false">Откажи</button>
                <button type="button" class="btn btn-primary" @click="openFilters = false">Прилагане</button>
            </div>
        </div>
    </div>

    {{-- Bulk Actions --}}
    @if($hasSelection)
        <div class="rounded-2xl border border-[var(--border-default)] bg-[var(--surface-card)] px-4 py-3 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="text-sm font-medium text-[var(--text-primary)]">Избрани {{ $selectedCount }} клиента</div>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" class="btn btn-secondary btn-sm">Експорт CSV</button>
                <button type="button" class="btn btn-secondary btn-sm">Маркирай активни</button>
                <button type="button" class="btn btn-tertiary btn-sm" wire:click="resetSelection">Отмени</button>
            </div>
        </div>
    @endif

    {{-- Clients Table --}}
    <x-ui.card title="Клиентска директория" subtitle="Управление на клиенти и техните данни">
        <div class="mb-4 flex flex-wrap items-center gap-2">
            <span class="ui-chip">Филтрирани: {{ $clients->total() }} клиента</span>
            @if($statusFilter || $search)
                <button type="button" class="text-xs text-[var(--accent)] font-medium hover:underline" wire:click="resetFilters">Изчисти филтрите</button>
            @endif
        </div>

        {{-- Desktop Table --}}
        <div class="hidden overflow-x-auto lg:block">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th class="w-12">
                            <input type="checkbox" wire:model.live="selectPage" class="rounded border-[var(--border-default)]">
                        </th>
                        <th>Клиент</th>
                        <th>Контакти</th>
                        <th>Консултант</th>
                        <th>Статус</th>
                        <th class="text-right">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clients as $client)
                        <tr>
                            <td>
                                <input type="checkbox" wire:model.live="selected" value="{{ (string) $client->id }}" class="rounded border-[var(--border-default)]">
                            </td>
                            <td>
                                <div class="font-medium text-[var(--text-primary)]">{{ $client->name }}</div>
                                <div class="text-xs text-[var(--text-muted)]">ЕГН: {{ $client->egn ?? '—' }}</div>
                            </td>
                            <td class="text-sm text-[var(--text-secondary)]">
                                <div>{{ $client->phone ?? '—' }}</div>
                                <div>{{ $client->email ?? '—' }}</div>
                            </td>
                            <td class="text-sm">{{ $client->consultant?->name ?? 'Без консултант' }}</td>
                            <td>
                                @if($client->status === 'active')
                                    <span class="ui-chip ui-chip--success">Активен</span>
                                @else
                                    <span class="ui-chip">Неактивен</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    <button class="btn btn-secondary btn-sm" wire:click="openEditDrawer({{ $client->id }})">Редакция</button>
                                    <button class="btn btn-danger btn-sm" wire:click="delete({{ $client->id }})" wire:confirm="Изтриване на клиента?">Изтрий</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-[var(--text-muted)]">
                                <div class="flex flex-col items-center gap-2">
                                    <div class="text-3xl">📄</div>
                                    <p>Няма намерени клиенти.</p>
                                    <button type="button" class="btn btn-primary btn-sm" wire:click="openCreateDrawer">+ Нов клиент</button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="space-y-3 lg:hidden">
            @forelse($clients as $client)
                <div class="rounded-3xl border border-[var(--border-default)] bg-[var(--surface-card)] p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="font-medium text-[var(--text-primary)]">{{ $client->name }}</p>
                            <p class="text-xs text-[var(--text-muted)]">{{ $client->consultant?->name ?? 'Без консултант' }}</p>
                        </div>
                        @if($client->status === 'active')
                            <span class="ui-chip ui-chip--success">Активен</span>
                        @else
                            <span class="ui-chip">Неактивен</span>
                        @endif
                    </div>
                    <div class="mt-3 space-y-1 text-sm text-[var(--text-secondary)]">
                        <p>Телефон: {{ $client->phone ?? '—' }}</p>
                        <p>Имейл: {{ $client->email ?? '—' }}</p>
                    </div>
                    <div class="mt-4 flex items-center justify-between">
                        <label class="inline-flex items-center gap-2 text-sm text-[var(--text-secondary)]">
                            <input type="checkbox" wire:model.live="selected" value="{{ (string) $client->id }}" class="rounded border-[var(--border-default)]">
                            Избери
                        </label>
                        <div class="flex gap-2">
                            <button class="btn btn-secondary btn-sm" wire:click="openEditDrawer({{ $client->id }})">Редакция</button>
                            <button class="btn btn-danger btn-sm" wire:click="delete({{ $client->id }})" wire:confirm="Изтриване?">Изтрий</button>
                        </div>
                    </div>
                </div>
            @empty
                <p class="rounded-3xl border border-dashed border-[var(--border-default)] px-4 py-6 text-center text-[var(--text-muted)]">Няма данни</p>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($clients->hasPages())
            <div class="border-t border-[var(--border-default)] pt-4">
                {{ $clients->onEachSide(1)->links() }}
            </div>
        @endif
    </x-ui.card>
</div>

{{-- Create/Edit Drawer --}}
@if($showDrawer)
    <div class="fixed inset-0 z-40 bg-black/40" wire:click="closeDrawer"></div>
    <div class="fixed inset-y-0 right-0 z-50 w-full max-w-xl bg-[var(--surface-card)] shadow-layer px-6 py-6 overflow-y-auto">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs uppercase tracking-wide text-[var(--text-muted)]">{{ $isEditing ? 'Редакция' : 'Нов клиент' }}</p>
                <h3 class="text-2xl font-semibold text-[var(--text-primary)]">{{ $isEditing ? 'Обнови клиента' : 'Създай клиента' }}</h3>
            </div>
            <button type="button" class="btn btn-tertiary" wire:click="closeDrawer">✕</button>
        </div>

        <div class="mt-6 space-y-5">
            <div>
                <label class="form-label">Име <span class="text-red-500">*</span></label>
                <input type="text" class="input-field" wire:model.defer="form.name" placeholder="Име на клиента">
                @error('form.name') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label">ЕГН</label>
                <input type="text" class="input-field" wire:model.defer="form.egn" placeholder="ЕГН на клиента">
                @error('form.egn') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Телефон</label>
                    <input type="text" class="input-field" wire:model.defer="form.phone" placeholder="+359...">
                    @error('form.phone') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label">Имейл</label>
                    <input type="email" class="input-field" wire:model.defer="form.email" placeholder="email@example.com">
                    @error('form.email') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Статус</label>
                    <select class="input-field" wire:model.defer="form.status">
                        <option value="active">Активен</option>
                        <option value="inactive">Неактивен</option>
                    </select>
                    @error('form.status') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label">Консултант</label>
                    <select class="input-field" wire:model.defer="form.consultant_id">
                        <option value="">Без консултант</option>
                        @foreach($consultants as $consultant)
                            <option value="{{ $consultant->id }}">{{ $consultant->name }}</option>
                        @endforeach
                    </select>
                    @error('form.consultant_id') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="mt-8 flex items-center justify-end gap-2">
            <button type="button" class="btn btn-tertiary" wire:click="closeDrawer">Откажи</button>
            @if($isEditing)
                <button type="button" class="btn btn-primary" wire:click="updateClient">Запази</button>
            @else
                <button type="button" class="btn btn-primary" wire:click="saveClient">Създай</button>
            @endif
        </div>
    </div>
@endif