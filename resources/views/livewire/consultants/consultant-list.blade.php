<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-[var(--text-primary)]">Консултанти</h1>
            <p class="mt-1 text-sm text-[var(--text-muted)]">Управление на консултанти и техните клиенти</p>
        </div>
        <button wire:click="openCreateDrawer" class="btn btn-primary">
            <span>➕</span>
            <span>Нов консултант</span>
        </button>
    </div>

    {{-- Filters --}}
    <div class="command-bar">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-1 flex-col gap-3 lg:flex-row">
                <label class="search-field">
                    <input type="text" class="input-field text-sm" placeholder="Търси по име..." wire:model.debounce.300ms="search">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="w-4 h-4">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m16 16 4 4" stroke-linecap="round" />
                    </svg>
                    @if($search)
                        <button type="button" class="clear-btn" wire:click="$set('search','')">✕</button>
                    @endif
                </label>
            </div>
        </div>
    </div>

    {{-- Consultants Table --}}
    <x-ui.card title="Консултанти" subtitle="Списък на всички консултанти">
        <div class="hidden overflow-x-auto lg:block">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Снимка</th>
                        <th>Име</th>
                        <th>Контакти</th>
                        <th>Клиенти</th>
                        <th>Статус</th>
                        <th class="text-right">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($consultants as $consultant)
                        <tr>
                            <td>
                                @if($consultant->photo)
                                    <img src="{{ $consultant->photo }}" alt="{{ $consultant->name }}" class="h-10 w-10 rounded-full object-cover">
                                @else
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-[var(--accent)] to-teal-400 text-sm font-bold text-white">
                                        {{ strtoupper(substr($consultant->name, 0, 1)) }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="font-medium text-[var(--text-primary)]">{{ $consultant->name }}</div>
                                @if($consultant->notes)
                                    <div class="text-xs text-[var(--text-muted)]">{{ Str::limit($consultant->notes, 40) }}</div>
                                @endif
                            </td>
                            <td class="text-sm text-[var(--text-secondary)]">
                                <div>{{ $consultant->phone ?? '—' }}</div>
                                <div class="text-[var(--text-muted)]">{{ $consultant->email ?? '—' }}</div>
                            </td>
                            <td>
                                <span class="ui-chip">{{ $consultant->clients_count ?? 0 }} клиенти</span>
                            </td>
                            <td>
                                @if($consultant->is_active)
                                    <span class="ui-chip ui-chip--success">Активен</span>
                                @else
                                    <span class="ui-chip">Неактивен</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex justify-end gap-2">
                                    <button wire:click="openEditDrawer({{ $consultant->id }})" class="btn btn-secondary btn-sm">Редакция</button>
                                    <button wire:click="delete({{ $consultant->id }})" wire:confirm="Сигурни ли сте?" class="btn btn-danger btn-sm">Изтрий</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-[var(--text-muted)]">
                                <div class="flex flex-col items-center gap-2">
                                    <div class="text-3xl">👥</div>
                                    <p>Няма консултанти.</p>
                                    <button type="button" class="btn btn-primary btn-sm" wire:click="openCreateDrawer">+ Нов консултант</button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="space-y-3 lg:hidden">
            @forelse($consultants as $consultant)
                <div class="rounded-3xl border border-[var(--border-default)] bg-[var(--surface-card)] p-4">
                    <div class="flex items-start justify-between">
                        <div class="flex items-center gap-3">
                            @if($consultant->photo)
                                <img src="{{ $consultant->photo }}" alt="{{ $consultant->name }}" class="h-10 w-10 rounded-full object-cover">
                            @else
                                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-[var(--accent)] to-teal-400 text-sm font-bold text-white">
                                    {{ strtoupper(substr($consultant->name, 0, 1)) }}
                                </div>
                            @endif
                            <div>
                                <p class="font-medium text-[var(--text-primary)]">{{ $consultant->name }}</p>
                                <p class="text-xs text-[var(--text-muted)]">{{ $consultant->phone ?? '—' }}</p>
                            </div>
                        </div>
                        @if($consultant->is_active)
                            <span class="ui-chip ui-chip--success">Активен</span>
                        @else
                            <span class="ui-chip">Неактивен</span>
                        @endif
                    </div>
                    <div class="mt-3 flex items-center justify-between">
                        <span class="text-sm text-[var(--text-muted)]">{{ $consultant->clients_count ?? 0 }} клиенти</span>
                        <div class="flex gap-2">
                            <button wire:click="openEditDrawer({{ $consultant->id }})" class="btn btn-secondary btn-sm">Редакция</button>
                            <button wire:click="delete({{ $consultant->id }})" wire:confirm="Сигурни ли сте?" class="btn btn-danger btn-sm">Изтрий</button>
                        </div>
                    </div>
                </div>
            @empty
                <p class="rounded-3xl border border-dashed border-[var(--border-default)] px-4 py-6 text-center text-[var(--text-muted)]">Няма консултанти</p>
            @endforelse
        </div>

        @if($consultants->hasPages())
            <div class="border-t border-[var(--border-default)] pt-4">
                {{ $consultants->links() }}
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
                <p class="text-xs uppercase tracking-wide text-[var(--text-muted)]">{{ $isEditing ? 'Редакция' : 'Нов консултант' }}</p>
                <h3 class="text-2xl font-semibold text-[var(--text-primary)]">{{ $isEditing ? 'Обнови консултанта' : 'Създай консултант' }}</h3>
            </div>
            <button type="button" class="btn btn-tertiary" wire:click="closeDrawer">✕</button>
        </div>

        <div class="mt-6 space-y-4">
            <div>
                <label class="form-label">Име <span class="text-red-500">*</span></label>
                <input type="text" class="input-field" wire:model.defer="form.name" placeholder="Име на консултанта">
                @error('form.name')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Телефон</label>
                    <input type="text" class="input-field" wire:model.defer="form.phone" placeholder="+359...">
                    @error('form.phone')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label">Имейл</label>
                    <input type="email" class="input-field" wire:model.defer="form.email" placeholder="email@example.com">
                    @error('form.email')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="form-label">Снимка URL</label>
                <input type="text" class="input-field" wire:model.defer="form.photo" placeholder="https://...">
                @error('form.photo')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="form-label">Бележки</label>
                <textarea class="input-field" wire:model.defer="form.notes" rows="3" placeholder="Допълнителна информация..."></textarea>
                @error('form.notes')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" wire:model.defer="form.is_active" class="rounded border-[var(--border-default)]">
                    <span class="text-sm text-[var(--text-secondary)]">Активен консултант</span>
                </label>
            </div>
        </div>

        <div class="mt-8 flex justify-end gap-2">
            <button type="button" class="btn btn-tertiary" wire:click="closeDrawer">Откажи</button>
            @if($isEditing)
                <button type="button" class="btn btn-primary" wire:click="updateConsultant">Запази</button>
            @else
                <button type="button" class="btn btn-primary" wire:click="saveConsultant">Създай</button>
            @endif
        </div>
    </div>
@endif