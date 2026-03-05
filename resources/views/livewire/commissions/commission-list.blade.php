<div class="space-y-6">
    <div class="command-bar" x-data="{ openFilters: false }">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-1 flex-col gap-3 lg:flex-row">
                <label class="search-field">
                    <input type="text" class="input-field" placeholder="Търси по консултант" wire:model.debounce.300ms="search">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m16 16 4 4" stroke-linecap="round" />
                    </svg>
                    @if($search)
                        <button type="button" class="clear-btn" wire:click="$set('search','')">✕</button>
                    @endif
                </label>
                <select wire:model.live="productFilter" class="input-field lg:max-w-[200px]">
                    <option value="">Всички продукти</option>
                    <option value="go">ГО</option>
                    <option value="casco">Каско</option>
                    <option value="health">Здраве</option>
                    <option value="pf">ПФ</option>
                </select>
                <input type="month" wire:model.live="periodFilter" class="input-field lg:max-w-[200px]">
            </div>
            <div class="flex flex-wrap items-center gap-2 text-sm">
                <button type="button" class="btn btn-secondary" @click="openFilters = !openFilters">Допълнителни филтри</button>
                <button type="button" class="btn btn-primary" wire:click="openCreateDrawer">+ Нов запис</button>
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
                    <label class="form-label">Статус на плащане</label>
                    <select wire:model.defer="paidFilter" class="input-field">
                        <option value="">Всички</option>
                        <option value="1">Платени</option>
                        <option value="0">Неплатени</option>
                    </select>
                </div>
            </div>
            <div class="mt-5 flex justify-end gap-2">
                <button type="button" class="btn btn-tertiary" @click="openFilters = false">Откажи</button>
                <button type="button" class="btn btn-primary" @click="$wire.$refresh(); openFilters = false">Прилагане</button>
            </div>
        </div>
    </div>

    <x-ui.card title="Комисионни и резултати" subtitle="Премиен доход и нива" class="space-y-6">
        <div class="hidden overflow-x-auto lg:block">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Период</th>
                        <th>№ Справка</th>
                        <th>Консултант</th>
                        <th>Продукт</th>
                        <th class="text-right">Премиен</th>
                        <th class="text-right">Екипен</th>
                        <th class="text-right">Пасивен</th>
                        <th class="text-right">Личен</th>
                        <th class="text-right">Куриер</th>
                        <th>Ниво</th>
                        <th>Платено</th>
                        <th class="text-right">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($commissions as $commission)
                        <tr>
                            <td>{{ $commission->period?->format('m.Y') }}</td>
                            <td>{{ $commission->report_number }}</td>
                            <td>{{ $commission->consultant?->name }}</td>
                            <td><span class="ui-chip">{{ strtoupper($commission->product) }}</span></td>
                            <td class="text-right">{{ number_format($commission->premium_income, 2) }}</td>
                            <td class="text-right">{{ number_format($commission->team_result, 2) }}</td>
                            <td class="text-right">{{ number_format($commission->passive_income, 2) }}</td>
                            <td class="text-right">{{ number_format($commission->personal_result, 2) }}</td>
                            <td class="text-right">{{ number_format($commission->courier, 2) }}</td>
                            <td><span class="ui-chip">{{ ucfirst($commission->level) }}</span></td>
                            <td>
                                @if($commission->paid)
                                    <span class="ui-chip ui-chip--success">✓ Платено</span>
                                @else
                                    <span class="ui-chip ui-chip--warning">⏳ Чака</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex justify-end gap-2">
                                    <button type="button" class="btn btn-secondary btn-sm" wire:click="openEditDrawer({{ $commission->id }})">Редакция</button>
                                    <button type="button" class="btn btn-danger btn-sm" wire:click="delete({{ $commission->id }})" wire:confirm="Сигурни ли сте?">Изтрий</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="py-10 text-center text-muted">Няма записи</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="space-y-3 lg:hidden">
            @forelse($commissions as $commission)
                <div class="rounded-3xl border border-default bg-[var(--surface-card)] p-4 space-y-3">
                    <div class="flex justify-between">
                        <div>
                            <p class="font-semibold">{{ $commission->consultant?->name ?? '—' }}</p>
                            <p class="text-xs text-muted">{{ $commission->period?->format('m.Y') }} • №{{ $commission->report_number }}</p>
                        </div>
                        @if($commission->paid)
                            <span class="ui-chip ui-chip--success">Платено</span>
                        @else
                            <span class="ui-chip ui-chip--warning">Чака</span>
                        @endif
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <span class="ui-chip">{{ strtoupper($commission->product) }}</span>
                        <span class="ui-chip">{{ ucfirst($commission->level) }}</span>
                    </div>
                    <p class="text-lg font-semibold">{{ number_format($commission->premium_income, 2) }} лв.</p>
                    <div class="flex justify-end gap-2 text-xs">
                        <button type="button" class="btn btn-secondary btn-sm" wire:click="openEditDrawer({{ $commission->id }})">Редакция</button>
                        <button type="button" class="btn btn-danger btn-sm" wire:click="delete({{ $commission->id }})" wire:confirm="Сигурни ли сте?">Изтрий</button>
                    </div>
                </div>
            @empty
                <p class="rounded-3xl border border-dashed border-default px-4 py-6 text-center text-muted">Няма данни</p>
            @endforelse
        </div>
        <div class="border-t border-[var(--border-default)] pt-4">
            {{ $commissions->onEachSide(1)->links() }}
        </div>
    </x-ui.card>
</div>

@if($showDrawer)
    <div class="fixed inset-0 z-40 bg-black/40" wire:click="closeDrawer"></div>
    <div class="fixed inset-y-0 right-0 z-50 w-full max-w-xl bg-[var(--surface-card)] shadow-layer px-6 py-6 overflow-y-auto">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs uppercase tracking-wide text-[var(--text-muted)]">{{ $isEditing ? 'Редакция' : 'Нов запис' }}</p>
                <h3 class="text-2xl font-semibold">{{ $isEditing ? 'Обнови комисионната' : 'Създай комисионна' }}</h3>
            </div>
            <button type="button" class="btn btn-tertiary" wire:click="closeDrawer">✕</button>
        </div>
        <div class="mt-6 space-y-4">
            <div class="grid grid-cols-2 gap-4">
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
                <div>
                    <label class="form-label">Клиент</label>
                    <select class="input-field" wire:model.defer="form.client_id">
                        <option value="">Без клиент</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}">{{ $client->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Период <span class="text-red-500">*</span></label>
                    <input type="month" class="input-field" wire:model.defer="form.period">
                    @error('form.period')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label">Продукт <span class="text-red-500">*</span></label>
                    <select class="input-field" wire:model.defer="form.product">
                        <option value="">Избери продукт</option>
                        <option value="go">ГО</option>
                        <option value="casco">Каско</option>
                        <option value="health">Здраве</option>
                        <option value="pf">ПФ</option>
                    </select>
                    @error('form.product')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
            <div>
                <label class="form-label">№ на справка <span class="text-red-500">*</span></label>
                <input type="text" class="input-field" wire:model.defer="form.report_number" placeholder="Номер на справката">
                @error('form.report_number')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Премиен доход</label>
                    <input type="number" step="0.01" class="input-field" wire:model.defer="form.premium_income">
                </div>
                <div>
                    <label class="form-label">Екипен резултат</label>
                    <input type="number" step="0.01" class="input-field" wire:model.defer="form.team_result">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Пасивен доход</label>
                    <input type="number" step="0.01" class="input-field" wire:model.defer="form.passive_income">
                </div>
                <div>
                    <label class="form-label">Личен резултат</label>
                    <input type="number" step="0.01" class="input-field" wire:model.defer="form.personal_result">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Куриер</label>
                    <input type="number" step="0.01" class="input-field" wire:model.defer="form.courier">
                </div>
                <div>
                    <label class="form-label">Ниво</label>
                    <select class="input-field" wire:model.defer="form.level">
                        <option value="junior">Junior</option>
                        <option value="senior">Senior</option>
                        <option value="lead">Lead</option>
                        <option value="manager">Manager</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" wire:model.defer="form.paid" class="rounded border-slate-300">
                    <span>Платено</span>
                </label>
            </div>
            <div>
                <label class="form-label">Бележки</label>
                <textarea class="input-field" wire:model.defer="form.notes" rows="3" placeholder="Допълнителна информация..."></textarea>
            </div>
        </div>
        <div class="mt-8 flex justify-end gap-2">
            <button type="button" class="btn btn-tertiary" wire:click="closeDrawer">Откажи</button>
            @if($isEditing)
                <button type="button" class="btn btn-primary" wire:click="updateCommission">Запази</button>
            @else
                <button type="button" class="btn btn-primary" wire:click="saveCommission">Създай</button>
            @endif
        </div>
    </div>
@endif