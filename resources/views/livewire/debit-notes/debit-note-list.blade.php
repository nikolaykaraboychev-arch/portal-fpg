<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-[var(--text-primary)]">Дебит ноти</h1>
            <p class="mt-1 text-sm text-[var(--text-muted)]">Управление на дебитни бележки към клиенти</p>
        </div>
        <button wire:click="openCreateDrawer" class="btn btn-primary">
            <span>➕</span>
            <span>Нова нота</span>
        </button>
    </div>

    {{-- Filters --}}
    <div class="command-bar">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-1 flex-col gap-3 lg:flex-row">
                <label class="search-field">
                    <input type="text" class="input-field text-sm" placeholder="Търси по номер..." wire:model.debounce.300ms="search">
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
                    <option value="draft">Чернова</option>
                    <option value="sent">Изпратена</option>
                    <option value="paid">Платена</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Debit Notes Table --}}
    <x-ui.card title="Дебит ноти" subtitle="Списък на всички дебитни бележки">
        <div class="hidden overflow-x-auto lg:block">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Номер</th>
                        <th>Клиент</th>
                        <th class="text-right">Сума</th>
                        <th>Период</th>
                        <th>Статус</th>
                        <th class="text-right">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($notes as $note)
                        <tr>
                            <td class="font-mono text-[var(--text-primary)]">{{ $note->note_number }}</td>
                            <td>{{ $note->client?->name ?? '—' }}</td>
                            <td class="text-right font-medium">{{ number_format($note->amount, 2) }} лв.</td>
                            <td class="text-sm text-[var(--text-muted)]">
                                @if($note->period_from && $note->period_to)
                                    {{ $note->period_from->format('d.m.Y') }} - {{ $note->period_to->format('d.m.Y') }}
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if($note->status === 'draft')
                                    <span class="ui-chip ui-chip--warning">Чернова</span>
                                @elseif($note->status === 'sent')
                                    <span class="ui-chip ui-chip--info">Изпратена</span>
                                @else
                                    <span class="ui-chip ui-chip--success">Платена</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex justify-end gap-2">
                                    @if($note->status === 'draft')
                                        <button wire:click="sendNote({{ $note->id }})" class="btn btn-secondary btn-sm" title="Изпрати">📧</button>
                                    @elseif($note->status === 'sent')
                                        <button wire:click="markAsPaid({{ $note->id }})" class="btn btn-secondary btn-sm" title="Маркирай платена">✓</button>
                                    @endif
                                    <button wire:click="openEditDrawer({{ $note->id }})" class="btn btn-secondary btn-sm">Редакция</button>
                                    <button wire:click="delete({{ $note->id }})" wire:confirm="Сигурни ли сте?" class="btn btn-danger btn-sm">Изтрий</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-[var(--text-muted)]">
                                <div class="flex flex-col items-center gap-2">
                                    <div class="text-3xl">🧾</div>
                                    <p>Няма дебитни ноти.</p>
                                    <button type="button" class="btn btn-primary btn-sm" wire:click="openCreateDrawer">+ Нова нота</button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="space-y-3 lg:hidden">
            @forelse($notes as $note)
                <div class="rounded-3xl border border-[var(--border-default)] bg-[var(--surface-card)] p-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="font-mono font-medium text-[var(--text-primary)]">{{ $note->note_number }}</p>
                            <p class="text-sm text-[var(--text-muted)]">{{ $note->client?->name ?? '—' }}</p>
                        </div>
                        @if($note->status === 'draft')
                            <span class="ui-chip ui-chip--warning">Чернова</span>
                        @elseif($note->status === 'sent')
                            <span class="ui-chip ui-chip--info">Изпратена</span>
                        @else
                            <span class="ui-chip ui-chip--success">Платена</span>
                        @endif
                    </div>
                    <div class="mt-2 text-lg font-semibold">{{ number_format($note->amount, 2) }} лв.</div>
                    <div class="mt-3 flex justify-end gap-2">
                        @if($note->status === 'draft')
                            <button wire:click="sendNote({{ $note->id }})" class="btn btn-secondary btn-sm">📧</button>
                        @elseif($note->status === 'sent')
                            <button wire:click="markAsPaid({{ $note->id }})" class="btn btn-secondary btn-sm">✓</button>
                        @endif
                        <button wire:click="openEditDrawer({{ $note->id }})" class="btn btn-secondary btn-sm">Редакция</button>
                        <button wire:click="delete({{ $note->id }})" wire:confirm="Сигурни ли сте?" class="btn btn-danger btn-sm">Изтрий</button>
                    </div>
                </div>
            @empty
                <p class="rounded-3xl border border-dashed border-[var(--border-default)] px-4 py-6 text-center text-[var(--text-muted)]">Няма дебитни ноти</p>
            @endforelse
        </div>

        @if($notes->hasPages())
            <div class="border-t border-[var(--border-default)] pt-4">
                {{ $notes->links() }}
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
                <p class="text-xs uppercase tracking-wide text-[var(--text-muted)]">{{ $isEditing ? 'Редакция' : 'Нова дебит нота' }}</p>
                <h3 class="text-2xl font-semibold text-[var(--text-primary)]">{{ $isEditing ? 'Обнови нотата' : 'Създай нота' }}</h3>
            </div>
            <button type="button" class="btn btn-tertiary" wire:click="closeDrawer">✕</button>
        </div>

        <div class="mt-6 space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Клиент <span class="text-red-500">*</span></label>
                    <select class="input-field" wire:model.defer="form.client_id">
                        <option value="">Избери клиент</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}">{{ $client->name }}</option>
                        @endforeach
                    </select>
                    @error('form.client_id')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label">Консултант</label>
                    <select class="input-field" wire:model.defer="form.consultant_id">
                        <option value="">Без консултант</option>
                        @foreach($consultants as $consultant)
                            <option value="{{ $consultant->id }}">{{ $consultant->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Номер <span class="text-red-500">*</span></label>
                    <input type="text" class="input-field" wire:model.defer="form.note_number" placeholder="DN-2024-0001">
                    @error('form.note_number')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label">Сума <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" class="input-field" wire:model.defer="form.amount" placeholder="0.00">
                    @error('form.amount')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Период от</label>
                    <input type="date" class="input-field" wire:model.defer="form.period_from">
                </div>
                <div>
                    <label class="form-label">Период до</label>
                    <input type="date" class="input-field" wire:model.defer="form.period_to">
                </div>
            </div>

            <div>
                <label class="form-label">Статус</label>
                <select class="input-field" wire:model.defer="form.status">
                    <option value="draft">Чернова</option>
                    <option value="sent">Изпратена</option>
                    <option value="paid">Платена</option>
                </select>
            </div>

            <div>
                <label class="form-label">Бележки</label>
                <textarea class="input-field" wire:model.defer="form.notes" rows="3" placeholder="Допълнителна информация..."></textarea>
            </div>
        </div>

        <div class="mt-8 flex justify-end gap-2">
            <button type="button" class="btn btn-tertiary" wire:click="closeDrawer">Откажи</button>
            @if($isEditing)
                <button type="button" class="btn btn-primary" wire:click="updateNote">Запази</button>
            @else
                <button type="button" class="btn btn-primary" wire:click="saveNote">Създай</button>
            @endif
        </div>
    </div>
@endif