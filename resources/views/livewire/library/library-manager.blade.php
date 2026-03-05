<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-[var(--text-primary)]">Библиотека</h1>
            <p class="mt-1 text-sm text-[var(--text-muted)]">Документи, презентации и други ресурси</p>
        </div>
        <button wire:click="openCreateDrawer" class="btn btn-primary">
            <span>📁</span>
            <span>Нов файл</span>
        </button>
    </div>

    {{-- Filters --}}
    <div class="command-bar">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-1 flex-col gap-3 lg:flex-row">
                <label class="search-field">
                    <input type="text" class="input-field text-sm" placeholder="Търси по заглавие..." wire:model.debounce.300ms="search">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="w-4 h-4">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m16 16 4 4" stroke-linecap="round" />
                    </svg>
                    @if($search)
                        <button type="button" class="clear-btn" wire:click="$set('search','')">✕</button>
                    @endif
                </label>
                <select wire:model.live="typeFilter" class="input-field text-sm lg:w-48">
                    <option value="">Всички типове</option>
                    @foreach($types as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    {{-- Library Items Table --}}
    <x-ui.card title="Файлове" subtitle="Всички ресурси в библиотеката">
        <div class="hidden overflow-x-auto lg:block">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Заглавие</th>
                        <th>Тип</th>
                        <th>Качен от</th>
                        <th>Достъп</th>
                        <th>Дата</th>
                        <th class="text-right">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td>
                                <div class="font-medium text-[var(--text-primary)]">{{ $item->title }}</div>
                                @if($item->description)
                                    <div class="text-xs text-[var(--text-muted)]">{{ Str::limit($item->description, 50) }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="ui-chip">{{ $types[$item->type] ?? $item->type }}</span>
                            </td>
                            <td class="text-sm text-[var(--text-secondary)]">{{ $item->uploader?->name ?? '—' }}</td>
                            <td>
                                @if($item->is_public)
                                    <span class="ui-chip ui-chip--success">Публичен</span>
                                @else
                                    <span class="ui-chip">Вътрешен</span>
                                @endif
                            </td>
                            <td class="text-sm text-[var(--text-muted)]">{{ $item->created_at->format('d.m.Y') }}</td>
                            <td>
                                <div class="flex justify-end gap-2">
                                    @if($item->file_url || $item->file_path)
                                        <button wire:click="openItem({{ $item->id }})" class="btn btn-secondary btn-sm">Отвори</button>
                                    @endif
                                    <button wire:click="openEditDrawer({{ $item->id }})" class="btn btn-secondary btn-sm">Редакция</button>
                                    <button wire:click="delete({{ $item->id }})" wire:confirm="Сигурни ли сте?" class="btn btn-danger btn-sm">Изтрий</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-[var(--text-muted)]">
                                <div class="flex flex-col items-center gap-2">
                                    <div class="text-3xl">📁</div>
                                    <p>Няма файлове в библиотеката.</p>
                                    <button type="button" class="btn btn-primary btn-sm" wire:click="openCreateDrawer">+ Нов файл</button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="space-y-3 lg:hidden">
            @forelse($items as $item)
                <div class="rounded-3xl border border-[var(--border-default)] bg-[var(--surface-card)] p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="font-medium text-[var(--text-primary)]">{{ $item->title }}</p>
                            <p class="text-xs text-[var(--text-muted)]">{{ $item->created_at->format('d.m.Y') }}</p>
                        </div>
                        <span class="ui-chip">{{ $types[$item->type] ?? $item->type }}</span>
                    </div>
                    <div class="mt-3 flex justify-end gap-2">
                        @if($item->file_url || $item->file_path)
                            <button wire:click="openItem({{ $item->id }})" class="btn btn-secondary btn-sm">Отвори</button>
                        @endif
                        <button wire:click="openEditDrawer({{ $item->id }})" class="btn btn-secondary btn-sm">Редакция</button>
                        <button wire:click="delete({{ $item->id }})" wire:confirm="Сигурни ли сте?" class="btn btn-danger btn-sm">Изтрий</button>
                    </div>
                </div>
            @empty
                <p class="rounded-3xl border border-dashed border-[var(--border-default)] px-4 py-6 text-center text-[var(--text-muted)]">Няма файлове</p>
            @endforelse
        </div>

        @if($items->hasPages())
            <div class="border-t border-[var(--border-default)] pt-4">
                {{ $items->links() }}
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
                <p class="text-xs uppercase tracking-wide text-[var(--text-muted)]">{{ $isEditing ? 'Редакция' : 'Нов файл' }}</p>
                <h3 class="text-2xl font-semibold text-[var(--text-primary)]">{{ $isEditing ? 'Обнови файла' : 'Добави файл' }}</h3>
            </div>
            <button type="button" class="btn btn-tertiary" wire:click="closeDrawer">✕</button>
        </div>

        <div class="mt-6 space-y-4">
            <div>
                <label class="form-label">Заглавие <span class="text-red-500">*</span></label>
                <input type="text" class="input-field" wire:model.defer="form.title" placeholder="Заглавие на файла">
                @error('form.title')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="form-label">Тип</label>
                <select class="input-field" wire:model.defer="form.type">
                    @foreach($types as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="form-label">URL на файла</label>
                <input type="url" class="input-field" wire:model.defer="form.file_url" placeholder="https://...">
                @error('form.file_url')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="form-label">Път към файла (локален)</label>
                <input type="text" class="input-field" wire:model.defer="form.file_path" placeholder="/storage/files/...">
                @error('form.file_path')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="form-label">Описание</label>
                <textarea class="input-field" wire:model.defer="form.description" rows="3" placeholder="Кратко описание..."></textarea>
            </div>

            <div>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" wire:model.defer="form.is_public" class="rounded border-[var(--border-default)]">
                    <span class="text-sm text-[var(--text-secondary)]">Публичен достъп</span>
                </label>
            </div>
        </div>

        <div class="mt-8 flex justify-end gap-2">
            <button type="button" class="btn btn-tertiary" wire:click="closeDrawer">Откажи</button>
            @if($isEditing)
                <button type="button" class="btn btn-primary" wire:click="updateItem">Запази</button>
            @else
                <button type="button" class="btn btn-primary" wire:click="saveItem">Добави</button>
            @endif
        </div>
    </div>
@endif