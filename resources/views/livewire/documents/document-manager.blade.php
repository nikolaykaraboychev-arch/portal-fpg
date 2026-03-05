<div class="space-y-6">
    <div class="command-bar" x-data="{ openFilters: false }">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-1 flex-col gap-3 lg:flex-row">
                <label class="search-field">
                    <input type="text" class="input-field" placeholder="Търси документи..." wire:model.debounce.300ms="search">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m16 16 4 4" stroke-linecap="round" />
                    </svg>
                    @if($search)
                        <button type="button" class="clear-btn" wire:click="$set('search','')">✕</button>
                    @endif
                </label>
                <select wire:model.live="categoryFilter" class="input-field lg:max-w-[200px]">
                    <option value="">Всички категории</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}">{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-wrap items-center gap-2 text-sm">
                <button type="button" class="btn btn-secondary" @click="openFilters = !openFilters">Филтри</button>
                <button type="button" class="btn btn-primary" wire:click="openCreateDrawer">+ Нов документ</button>
            </div>
        </div>
        <div class="advanced-filter-panel" x-show="openFilters" x-transition.opacity.duration.150ms>
            <div class="flex items-center justify-between">
                <p class="text-sm font-semibold">Разширени филтри</p>
                <button type="button" class="text-xs text-muted" @click="openFilters = false">Затвори</button>
            </div>
            <div class="mt-4 space-y-4">
                <div>
                    <label class="form-label">PII статус</label>
                    <select wire:model.defer="piiFilter" class="input-field">
                        <option value="">Всички</option>
                        <option value="yes">Съдържа лични данни</option>
                        <option value="no">Без лични данни</option>
                    </select>
                </div>
            </div>
            <div class="mt-5 flex justify-end gap-2">
                <button type="button" class="btn btn-tertiary" @click="openFilters = false">Откажи</button>
                <button type="button" class="btn btn-primary" @click="$wire.$refresh(); openFilters = false">Прилагане</button>
            </div>
        </div>
    </div>

    <x-ui.card title="Документи" subtitle="Управление на файлове и документи" class="space-y-6">
        <div class="hidden overflow-x-auto lg:block">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Заглавие</th>
                        <th>Категория</th>
                        <th>Клиент</th>
                        <th>Файл</th>
                        <th>PII</th>
                        <th>Качен на</th>
                        <th class="text-right">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($documents as $document)
                        <tr>
                            <td class="font-medium">{{ $document->title }}</td>
                            <td><span class="ui-chip">{{ $document->category }}</span></td>
                            <td>{{ $document->client?->name ?? '—' }}</td>
                            <td>
                                @if($document->file_path)
                                    <span class="text-sm text-muted">{{ $document->file_name ?? 'Файл' }}</span>
                                    @if($document->file_size)
                                        <span class="text-xs text-muted ml-2">({{ round($document->file_size / 1024, 1) }} KB)</span>
                                    @endif
                                @else
                                    <span class="ui-chip ui-chip--warning">Липсва</span>
                                @endif
                            </td>
                            <td>
                                @if($document->has_pii)
                                    <span class="ui-chip ui-chip--danger">⚠️ PII</span>
                                @else
                                    <span class="ui-chip ui-chip--success">Без PII</span>
                                @endif
                            </td>
                            <td>{{ $document->created_at?->format('d.m.Y') }}</td>
                            <td>
                                <div class="flex justify-end gap-2">
                                    @if($document->file_path)
                                        <button type="button" class="btn btn-secondary btn-sm" wire:click="download({{ $document->id }})">⬇️ Сваляне</button>
                                    @endif
                                    <button type="button" class="btn btn-secondary btn-sm" wire:click="openEditDrawer({{ $document->id }})">Редакция</button>
                                    <button type="button" class="btn btn-danger btn-sm" wire:click="delete({{ $document->id }})" wire:confirm="Сигурни ли сте?">Изтрий</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-muted">Няма документи</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="space-y-3 lg:hidden">
            @forelse($documents as $document)
                <div class="rounded-3xl border border-default bg-[var(--surface-card)] p-4 space-y-3">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="font-semibold">{{ $document->title }}</p>
                            <p class="text-xs text-muted">{{ $document->category }}</p>
                        </div>
                        @if($document->has_pii)
                            <span class="ui-chip ui-chip--danger">⚠️ PII</span>
                        @else
                            <span class="ui-chip ui-chip--success">Без PII</span>
                        @endif
                    </div>
                    @if($document->client)
                        <p class="text-sm text-muted">Клиент: {{ $document->client->name }}</p>
                    @endif
                    <div class="flex flex-wrap gap-2">
                        @if($document->file_path)
                            <button type="button" class="btn btn-secondary btn-sm" wire:click="download({{ $document->id }})">⬇️ Сваляне</button>
                        @endif
                        <button type="button" class="btn btn-secondary btn-sm" wire:click="openEditDrawer({{ $document->id }})">Редакция</button>
                        <button type="button" class="btn btn-danger btn-sm" wire:click="delete({{ $document->id }})" wire:confirm="Сигурни ли сте?">Изтрий</button>
                    </div>
                </div>
            @empty
                <p class="rounded-3xl border border-dashed border-default px-4 py-6 text-center text-muted">Няма документи</p>
            @endforelse
        </div>
        <div class="border-t border-[var(--border-default)] pt-4">
            {{ $documents->onEachSide(1)->links() }}
        </div>
    </x-ui.card>
</div>

@if($showDrawer)
    <div class="fixed inset-0 z-40 bg-black/40" wire:click="closeDrawer"></div>
    <div class="fixed inset-y-0 right-0 z-50 w-full max-w-xl bg-[var(--surface-card)] shadow-layer px-6 py-6 overflow-y-auto">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs uppercase tracking-wide text-[var(--text-muted)]">{{ $isEditing ? 'Редакция' : 'Нов документ' }}</p>
                <h3 class="text-2xl font-semibold">{{ $isEditing ? 'Обнови документа' : 'Създай документ' }}</h3>
            </div>
            <button type="button" class="btn btn-tertiary" wire:click="closeDrawer">✕</button>
        </div>
        <div class="mt-6 space-y-4">
            <div>
                <label class="form-label">Заглавие <span class="text-red-500">*</span></label>
                <input type="text" class="input-field" wire:model.defer="form.title" placeholder="Заглавие на документа">
                @error('form.title')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="form-label">Категория <span class="text-red-500">*</span></label>
                <input type="text" class="input-field" wire:model.defer="form.category" placeholder="Договор, Справка, Полиса..." list="categories">
                <datalist id="categories">
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}">
                    @endforeach
                </datalist>
                @error('form.category')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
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
            <div>
                <label class="form-label">Файл</label>
                <input type="file" wire:model="file" class="input-field">
                <p class="text-xs text-muted mt-1">Максимален размер: 10MB</p>
                @error('file')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" wire:model.defer="form.has_pii" class="rounded border-slate-300">
                    <span>Съдържа лични данни (PII)</span>
                </label>
                <p class="text-xs text-muted mt-1">Отбележете, ако документът съдържа ЕГН, адреси или друга лична информация.</p>
            </div>
            <div>
                <label class="form-label">Бележки</label>
                <textarea class="input-field" wire:model.defer="form.notes" rows="3" placeholder="Допълнителна информация..."></textarea>
            </div>
        </div>
        <div class="mt-8 flex justify-end gap-2">
            <button type="button" class="btn btn-tertiary" wire:click="closeDrawer">Откажи</button>
            @if($isEditing)
                <button type="button" class="btn btn-primary" wire:click="updateDocument">Запази</button>
            @else
                <button type="button" class="btn btn-primary" wire:click="saveDocument">Създай</button>
            @endif
        </div>
    </div>
@endif