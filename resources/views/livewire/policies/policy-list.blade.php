<div class="space-y-6">
    <div class="command-bar" x-data="{ openFilters: false }">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-1 flex-col gap-3 lg:flex-row">
                <label class="search-field">
                    <input type="text" class="input-field" placeholder="Търси по номер на полиса..." wire:model.debounce.300ms="search">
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
                    <option value="active">Активни</option>
                    <option value="expiring">Изтичащи</option>
                    <option value="expired">Изтекли</option>
                </select>
            </div>
            <div class="flex flex-wrap items-center gap-2 text-sm">
                <button type="button" class="btn btn-secondary" @click="openFilters = !openFilters">Допълнителни филтри</button>
                <button type="button" class="btn btn-primary" wire:click="openCreateDrawer">+ Нова полица</button>
            </div>
        </div>
        <div class="advanced-filter-panel" x-show="openFilters" x-transition.opacity.duration.150ms>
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
                <div>
                    <label class="form-label">Компания</label>
                    <select wire:model.defer="companyFilter" class="input-field">
                        <option value="">Всички</option>
                        @foreach($companies as $company)
                            <option value="{{ $company }}">{{ $company }}</option>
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

    <x-ui.card title="Полици" subtitle="Застрахователни договори" class="space-y-6">
        <div class="hidden overflow-x-auto lg:block">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>№ Полиса</th>
                        <th>Клиент</th>
                        <th>Компания</th>
                        <th>Продукт</th>
                        <th class="text-right">Сума</th>
                        <th>Статус</th>
                        <th class="text-right">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($policies as $policy)
                        <tr>
                            <td class="font-mono">{{ $policy->policy_number }}</td>
                            <td>{{ $policy->client?->name }}</td>
                            <td>{{ $policy->company }}</td>
                            <td><span class="ui-chip">{{ $policy->product }}</span></td>
                            <td class="text-right">{{ number_format($policy->amount, 2) }} лв.</td>
                            <td>
                                @if($policy->status === 'active')
                                    <span class="ui-chip ui-chip--success">Активна</span>
                                @elseif($policy->status === 'expiring')
                                    <span class="ui-chip ui-chip--warning">Изтича</span>
                                @else
                                    <span class="ui-chip ui-chip--danger">Изтекла</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex justify-end gap-2">
                                    <button type="button" class="btn btn-secondary btn-sm" wire:click="openEditDrawer({{ $policy->id }})">Редакция</button>
                                    <button type="button" class="btn btn-danger btn-sm" wire:click="delete({{ $policy->id }})" wire:confirm="Сигурни ли сте?">Изтрий</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-muted">Няма полици</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="space-y-3 lg:hidden">
            @forelse($policies as $policy)
                <div class="rounded-3xl border border-default bg-[var(--surface-card)] p-4 space-y-3">
                    <div class="flex justify-between">
                        <div>
                            <p class="font-mono text-sm">{{ $policy->policy_number }}</p>
                            <p class="font-semibold">{{ $policy->client?->name }}</p>
                        </div>
                        @if($policy->status === 'active')
                            <span class="ui-chip ui-chip--success">Активна</span>
                        @elseif($policy->status === 'expiring')
                            <span class="ui-chip ui-chip--warning">Изтича</span>
                        @else
                            <span class="ui-chip ui-chip--danger">Изтекла</span>
                        @endif
                    </div>
                    <p class="text-sm text-muted">{{ $policy->company }} • {{ $policy->product }}</p>
                    <p class="text-lg font-semibold">{{ number_format($policy->amount, 2) }} лв.</p>
                    <div class="flex justify-end gap-2 text-xs">
                        <button type="button" class="btn btn-secondary btn-sm" wire:click="openEditDrawer({{ $policy->id }})">Редакция</button>
                        <button type="button" class="btn btn-danger btn-sm" wire:click="delete({{ $policy->id }})" wire:confirm="Сигурни ли сте?">Изтрий</button>
                    </div>
                </div>
            @empty
                <p class="rounded-3xl border border-dashed border-default px-4 py-6 text-center text-muted">Няма полици</p>
            @endforelse
        </div>
        <div class="border-t border-[var(--border-default)] pt-4">
            {{ $policies->onEachSide(1)->links() }}
        </div>
    </x-ui.card>
</div>

@if($showDrawer)
    <div class="fixed inset-0 z-40 bg-black/40" wire:click="closeDrawer"></div>
    <div class="fixed inset-y-0 right-0 z-50 w-full max-w-xl bg-[var(--surface-card)] shadow-layer px-6 py-6 overflow-y-auto">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs uppercase tracking-wide text-[var(--text-muted)]">{{ $isEditing ? 'Редакция' : 'Нова полица' }}</p>
                <h3 class="text-2xl font-semibold">{{ $isEditing ? 'Обнови полицата' : 'Създай полица' }}</h3>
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
                    <label class="form-label">Консултант <span class="text-red-500">*</span></label>
                    <select class="input-field" wire:model.defer="form.consultant_id">
                        <option value="">Избери консултант</option>
                        @foreach($consultants as $consultant)
                            <option value="{{ $consultant->id }}">{{ $consultant->name }}</option>
                        @endforeach
                    </select>
                    @error('form.consultant_id')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Компания <span class="text-red-500">*</span></label>
                    <input type="text" class="input-field" wire:model.defer="form.company" placeholder="Застрахователна компания">
                    @error('form.company')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label">Продукт <span class="text-red-500">*</span></label>
                    <input type="text" class="input-field" wire:model.defer="form.product" placeholder="Продукт">
                    @error('form.product')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">№ Полиса <span class="text-red-500">*</span></label>
                    <input type="text" class="input-field" wire:model.defer="form.policy_number" placeholder="Номер на полиса">
                    @error('form.policy_number')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label">Тип</label>
                    <select class="input-field" wire:model.defer="form.type">
                        <option value="auto">Авто</option>
                        <option value="property">Имущество</option>
                        <option value="travel">Пътуване</option>
                        <option value="health">Здраве</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Начална дата <span class="text-red-500">*</span></label>
                    <input type="date" class="input-field" wire:model.defer="form.start_date">
                    @error('form.start_date')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label">Крайна дата <span class="text-red-500">*</span></label>
                    <input type="date" class="input-field" wire:model.defer="form.end_date">
                    @error('form.end_date')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Вноска</label>
                    <input type="number" step="0.01" class="input-field" wire:model.defer="form.installment" placeholder="Размер на вноската">
                </div>
                <div>
                    <label class="form-label">Брой вноски</label>
                    <input type="number" class="input-field" wire:model.defer="form.payments_count" placeholder="Брой вноски">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Сума <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" class="input-field" wire:model.defer="form.amount" placeholder="Премиум">
                    @error('form.amount')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label">Обща сума</label>
                    <input type="number" step="0.01" class="input-field" wire:model.defer="form.amount_total" placeholder="Обща сума">
                </div>
            </div>
            <div>
                <label class="form-label">Статус</label>
                <select class="input-field" wire:model.defer="form.status">
                    <option value="active">Активна</option>
                    <option value="expiring">Изтича</option>
                    <option value="expired">Изтекла</option>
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
                <button type="button" class="btn btn-primary" wire:click="updatePolicy">Запази</button>
            @else
                <button type="button" class="btn btn-primary" wire:click="savePolicy">Създай</button>
            @endif
        </div>
    </div>
@endif