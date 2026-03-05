<div class="space-y-6">
    <div class="command-bar" x-data="{ openFilters: false }">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-1 flex-col gap-3 lg:flex-row">
                <label class="search-field">
                    <input type="text" class="input-field" placeholder="Търси по клиент" wire:model.debounce.300ms="search">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m16 16 4 4" stroke-linecap="round" />
                    </svg>
                    @if($search)
                        <button type="button" class="clear-btn" wire:click="$set('search','')">✕</button>
                    @endif
                </label>
                <select wire:model.live="statusFilter" class="input-field lg:max-w-[200px]">
                    <option value="">Всички статуси</option>
                    <option value="pending">Очакващи</option>
                    <option value="sent">Изпратени</option>
                    <option value="approved">Одобрени</option>
                    <option value="rejected">Отхвърлени</option>
                </select>
            </div>
            <div class="flex flex-wrap items-center gap-2 text-sm">
                <button type="button" class="btn btn-secondary" @click="openFilters = !openFilters">Допълнителни филтри</button>
                <button type="button" class="btn btn-primary" wire:click="openCreateDrawer">+ Нова оферта</button>
            </div>
        </div>
        <div
            class="advanced-filter-panel"
            x-show="openFilters"
            x-transition.opacity.duration.150ms
        >
            <div class="flex items-center justify-between">
                <p class="text-sm font-semibold">Разширени филтри</p>
                <button type="button" class="text-xs text-muted" @click="openFilters = false">Затвори</button>
            </div>
            <div class="mt-4 space-y-4">
                <div>
                    <label class="form-label">Консултант</label>
                    <select wire:model.defer="consultantFilter" class="input-field">
                        <option value="">Всички</option>
                        @foreach($consultants as $consultant)
                            <option value="{{ $consultant->id }}">{{ $consultant->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mt-5 flex justify-end gap-2">
                <button type="button" class="btn btn-tertiary" @click="openFilters = false">Откажи</button>
                <button type="button" class="btn btn-primary" @click="$wire.$refresh(); openFilters = false">Прилагане</button>
            </div>
        </div>
    </div>

    <x-ui.card title="Всички оферти" subtitle="Състояние и детайли" class="space-y-6">
        <div class="hidden overflow-x-auto lg:block">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Клиент</th>
                        <th>Продукт</th>
                        <th>Тип</th>
                        <th>Сума</th>
                        <th>Консултант</th>
                        <th>Статус</th>
                        <th class="text-right">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($offers as $offer)
                        <tr>
                            <td>#{{ $offer->id }}</td>
                            <td>{{ $offer->client?->name }}</td>
                            <td>{{ $offer->product }}</td>
                            <td>{{ ucfirst($offer->type) }}</td>
                            <td>{{ number_format($offer->amount, 2) }} лв.</td>
                            <td>{{ $offer->consultant?->name }}</td>
                            <td><span class="ui-chip {{ 'status-'.$offer->status }}">{{ ucfirst($offer->status) }}</span></td>
                            <td>
                                <div class="flex justify-end gap-2">
                                    <button class="btn btn-secondary btn-sm" wire:click="openEditDrawer({{ $offer->id }})">Редакция</button>
                                    <button class="btn btn-danger btn-sm" wire:click="delete({{ $offer->id }})">Изтрий</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-muted">Няма оферти</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="space-y-3 lg:hidden">
            @forelse($offers as $offer)
                <div class="rounded-3xl border border-default bg-[var(--surface-card)] p-4 space-y-3">
                    <div class="flex justify-between">
                        <div>
                            <p class="font-semibold">{{ $offer->client?->name ?? '—' }}</p>
                            <p class="text-xs text-muted">{{ $offer->consultant?->name ?? 'Без консултант' }}</p>
                        </div>
                        <span class="ui-chip">{{ ucfirst($offer->status) }}</span>
                    </div>
                    <p class="text-sm text-muted">{{ $offer->product }} • {{ ucfirst($offer->type) }}</p>
                    <p class="text-lg font-semibold">{{ number_format($offer->amount,2) }} лв.</p>
                    <div class="flex justify-end gap-2 text-xs">
                        <button class="btn btn-secondary btn-sm" wire:click="openEditDrawer({{ $offer->id }})">Редакция</button>
                        <button class="btn btn-danger btn-sm" wire:click="delete({{ $offer->id }})">Изтрий</button>
                    </div>
                </div>
            @empty
                <p class="rounded-3xl border border-dashed border-default px-4 py-6 text-center text-muted">Няма оферти</p>
            @endforelse
        </div>

        <div class="border-t border-[var(--border-default)] pt-4">
            {{ $offers->onEachSide(1)->links() }}
        </div>
    </x-ui.card>
</div>

@if($showDrawer)
    <div class="fixed inset-0 z-40 bg-black/40" wire:click="closeDrawer"></div>
    <div class="fixed inset-y-0 right-0 z-50 w-full max-w-xl bg-[var(--surface-card)] shadow-layer px-6 py-6 overflow-y-auto">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs uppercase tracking-wide text-[var(--text-muted)]">{{ $isEditing ? 'Редакция' : 'Нова оферта' }}</p>
                <h3 class="text-2xl font-semibold">{{ $isEditing ? 'Обнови офертата' : 'Създай оферта' }}</h3>
            </div>
            <button type="button" class="btn btn-tertiary" wire:click="closeDrawer">✕</button>
        </div>
        <div class="mt-6 space-y-4">
            <div>
                <label class="form-label">Клиент</label>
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
                    <option value="">Избери консултант</option>
                    @foreach($consultants as $consultant)
                        <option value="{{ $consultant->id }}">{{ $consultant->name }}</option>
                    @endforeach
                </select>
                @error('form.consultant_id')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="form-label">Продукт</label>
                <input type="text" class="input-field" wire:model.defer="form.product">
                @error('form.product')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="form-label">Тип</label>
                <select class="input-field" wire:model.defer="form.type">
                    <option value="auto">Авто</option>
                    <option value="property">Имущество</option>
                    <option value="travel">Пътуване</option>
                    <option value="health">Здраве</option>
                </select>
                @error('form.type')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="form-label">Сума</label>
                <input type="number" step="0.01" class="input-field" wire:model.defer="form.amount">
                @error('form.amount')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="form-label">Статус</label>
                <select class="input-field" wire:model.defer="form.status">
                    <option value="pending">Очакваща</option>
                    <option value="sent">Изпратена</option>
                    <option value="approved">Одобрена</option>
                    <option value="rejected">Отхвърлена</option>
                </select>
                @error('form.status')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="form-label">Бележки</label>
                <textarea class="input-field" wire:model.defer="form.notes" rows="3"></textarea>
            </div>
        </div>
        <div class="mt-8 flex justify-end gap-2">
            <button type="button" class="btn btn-tertiary" wire:click="closeDrawer">Откажи</button>
            @if($isEditing)
                <button type="button" class="btn btn-primary" wire:click="updateOffer">Запази</button>
            @else
                <button type="button" class="btn btn-primary" wire:click="saveOffer">Създай</button>
            @endif
        </div>
    </div>
@endif
