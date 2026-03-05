<div class="space-y-6" @if($autoRefresh) wire:poll.30s="refreshLogs" @endif x-cloak>
    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="stat-card">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[var(--surface-muted)]">
                    <svg class="h-6 w-6 text-[var(--text-muted)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-[var(--text-muted)]">Общо логове</p>
                    <p class="text-2xl font-semibold text-[var(--text-primary)]">{{ number_format($totalLogs) }}</p>
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[var(--surface-muted)]">
                    <svg class="h-6 w-6 text-[var(--text-muted)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-[var(--text-muted)]">Филтрирани</p>
                    <p class="text-2xl font-semibold text-[var(--text-primary)]">{{ number_format($filteredCount) }}</p>
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl {{ $autoRefresh ? 'bg-green-100' : 'bg-[var(--surface-muted)]' }}">
                    <svg class="h-6 w-6 {{ $autoRefresh ? 'text-green-600' : 'text-[var(--text-muted)]' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="text-sm text-[var(--text-muted)]">Auto-refresh</p>
                    <button wire:click="toggleAutoRefresh" class="text-sm font-medium {{ $autoRefresh ? 'text-green-600' : 'text-[var(--text-secondary)]' }} hover:underline">
                        {{ $autoRefresh ? 'Активно (30s)' : 'Изключено' }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Header --}}
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-[var(--text-primary)]">Одит логове</h1>
            <p class="mt-1 text-sm text-[var(--text-muted)]">Проследяване на действията в системата</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <button wire:click="toggleViewMode" class="btn btn-secondary btn-sm">
                <span>{{ $useInfiniteScroll ? '📄' : '📜' }}</span>
                <span>{{ $useInfiniteScroll ? 'Страници' : 'Infinite' }}</span>
            </button>

            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" class="btn btn-secondary btn-sm">
                    <span>📥</span>
                    <span>Експорт</span>
                </button>
                <div x-show="open" @click.away="open = false" x-transition class="absolute right-0 mt-2 w-40 bg-[var(--surface-card)] rounded-2xl shadow-layer border border-[var(--border-default)] z-10">
                    <button wire:click="exportCsv; open = false" class="block w-full text-left px-4 py-3 text-sm text-[var(--text-primary)] hover:bg-[var(--surface-muted)] first:rounded-t-2xl">
                        📄 CSV
                    </button>
                    <button wire:click="exportExcel; open = false" class="block w-full text-left px-4 py-3 text-sm text-[var(--text-primary)] hover:bg-[var(--surface-muted)] last:rounded-b-2xl">
                        📊 Excel
                    </button>
                </div>
            </div>

            @if(!empty($selectedLogs))
                <div class="flex items-center gap-2 rounded-2xl bg-yellow-50 px-3 py-2 border border-yellow-200">
                    <span class="text-sm text-yellow-800">{{ count($selectedLogs) }} избрани</span>
                    <button wire:click="deleteSelected" wire:confirm="Сигурен ли си?" class="text-sm font-medium text-red-600 hover:text-red-800">Изтрий</button>
                </div>
            @endif

            <button wire:click="clearFilters" class="btn btn-secondary btn-sm">
                <span>✕</span>
                <span>Изчисти</span>
            </button>
        </div>
    </div>

    {{-- Filters --}}
    <div class="command-bar">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
            <label class="search-field">
                <input type="text" class="input-field text-sm" placeholder="Търсене..." wire:model.debounce.300ms="search">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="w-4 h-4">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m16 16 4 4" stroke-linecap="round" />
                </svg>
            </label>
            <select wire:model.live="actionFilter" class="input-field text-sm">
                <option value="">Всички действия</option>
                @foreach($actions as $action)
                    <option value="{{ $action }}">{{ match($action) { 'create' => 'Създаване', 'update' => 'Обновяване', 'delete' => 'Изтриване', 'login' => 'Вход', 'logout' => 'Изход', 'view' => 'Преглед', 'approve' => 'Одобряване', 'reject' => 'Отхвърляне', default => $action } }}</option>
                @endforeach
            </select>
            <select wire:model.live="entityFilter" class="input-field text-sm">
                <option value="">Всички обекти</option>
                @foreach($entities as $entity)
                    <option value="{{ $entity }}">{{ class_basename($entity) }}</option>
                @endforeach
            </select>
            <select wire:model.live="daysFilter" class="input-field text-sm">
                <option value="1">24 часа</option>
                <option value="7">7 дни</option>
                <option value="30">30 дни</option>
                <option value="90">90 дни</option>
                <option value="365">1 година</option>
            </select>
            <button wire:click="deleteOldLogs" wire:confirm="Изтрий стари логове?" class="btn btn-danger btn-sm">
                <span>🗑️</span>
                <span>Изтрий стари</span>
            </button>
        </div>
    </div>

    {{-- Audit Logs Table --}}
    <x-ui.card title="Логове" subtitle="История на всички действия">
        <div class="hidden overflow-x-auto lg:block">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th class="w-10">
                            <input type="checkbox" wire:model.live="selectAll" class="rounded border-[var(--border-default)]">
                        </th>
                        <th>Дата/Час</th>
                        <th>Потребител</th>
                        <th>Действие</th>
                        <th>Обект</th>
                        <th>IP / Локация</th>
                        <th class="text-right">Детайли</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        @php
                            $actionColors = [
                                'create' => 'ui-chip--success',
                                'update' => 'ui-chip--info',
                                'delete' => 'ui-chip--danger',
                                'login' => 'ui-chip--purple',
                                'logout' => '',
                                'view' => 'ui-chip--warning',
                                'approve' => 'ui-chip--success',
                                'reject' => 'ui-chip--danger',
                            ];
                            $actionColor = $actionColors[$log->action] ?? '';
                        @endphp
                        <tr wire:key="log-{{ $log->id }}">
                            <td>
                                <input type="checkbox" wire:model.live="selectedLogs" value="{{ $log->id }}" class="rounded border-[var(--border-default)]">
                            </td>
                            <td>
                                <div class="text-sm text-[var(--text-primary)]">{{ $log->created_at->format('d.m.Y') }}</div>
                                <div class="text-xs text-[var(--text-muted)]">{{ $log->created_at->format('H:i:s') }}</div>
                            </td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-[var(--surface-muted)] text-sm font-medium text-[var(--text-secondary)]">
                                        {{ strtoupper(substr($log->user?->name ?? 'S', 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-[var(--text-primary)]">{{ $log->user?->name ?? 'Система' }}</p>
                                        <p class="text-xs text-[var(--text-muted)]">{{ $log->user?->email ?? '—' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="ui-chip {{ $actionColor }}">{{ $log->action_label }}</span>
                            </td>
                            <td>
                                @if($log->entity_type)
                                    <p class="text-sm font-medium text-[var(--text-primary)]">{{ $log->entity_name }}</p>
                                    @if($log->entity_id)
                                        <p class="text-xs text-[var(--text-muted)]">ID: {{ $log->entity_id }}</p>
                                    @endif
                                @else
                                    <span class="text-[var(--text-muted)]">—</span>
                                @endif
                            </td>
                            <td>
                                @if($log->ip_address)
                                    @php($geo = $this->getGeoLocation($log->ip_address))
                                    <code class="rounded-lg bg-[var(--surface-muted)] px-2 py-1 text-xs">{{ $log->ip_address }}</code>
                                    @if($geo)
                                        <div class="mt-1 flex items-center gap-1 text-xs text-[var(--text-muted)]">
                                            @if($geo['flag'])
                                                <img src="https://flagcdn.com/16x12/{{ strtolower($geo['flag']) }}.png" alt="{{ $geo['flag'] }}" class="inline">
                                            @endif
                                            {{ $geo['city'] ?? '' }}{{ $geo['city'] && $geo['country'] ? ', ' : '' }}{{ $geo['country'] ?? '' }}
                                        </div>
                                    @endif
                                @else
                                    <span class="text-[var(--text-muted)]">—</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <button wire:click="$dispatch('open-modal', 'audit-detail-{{ $log->id }}')" class="btn btn-secondary btn-sm">Виж</button>
                            </td>
                        </tr>

                        {{-- Detail Modal --}}
                        <div x-data="{ open: false }" x-cloak>
                            <div x-show="open" x-on:open-modal.window="if ($event.detail === 'audit-detail-{{ $log->id }}') open = true" x-on:close-modal.window="if ($event.detail === 'audit-detail-{{ $log->id }}') open = false" x-on:keydown.escape.window="open = false" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
                                <div class="flex items-center justify-center min-h-screen p-4">
                                    <div x-show="open" x-transition.opacity class="fixed inset-0 bg-black/40"></div>
                                    <div x-show="open" x-transition class="relative w-full max-w-2xl max-h-[90vh] overflow-y-auto bg-[var(--surface-card)] rounded-3xl shadow-layer">
                                        <div class="p-6">
                                            <div class="flex items-center justify-between mb-4">
                                                <h3 class="text-lg font-semibold text-[var(--text-primary)]">Детайли за действието</h3>
                                                <button @click="open = false" class="btn btn-tertiary">✕</button>
                                            </div>

                                            <div class="space-y-4">
                                                <div class="grid grid-cols-2 gap-4 rounded-2xl bg-[var(--surface-muted)] p-4">
                                                    <div>
                                                        <span class="text-xs text-[var(--text-muted)]">Действие</span>
                                                        <p class="mt-1"><span class="ui-chip {{ $actionColor }}">{{ $log->action_label }}</span></p>
                                                    </div>
                                                    <div>
                                                        <span class="text-xs text-[var(--text-muted)]">Дата и час</span>
                                                        <p class="mt-1 text-sm font-medium text-[var(--text-primary)]">{{ $log->created_at->format('d.m.Y H:i:s') }}</p>
                                                    </div>
                                                    <div>
                                                        <span class="text-xs text-[var(--text-muted)]">Потребител</span>
                                                        <p class="mt-1 text-sm font-medium text-[var(--text-primary)]">{{ $log->user?->name ?? 'Система' }}</p>
                                                    </div>
                                                    <div>
                                                        <span class="text-xs text-[var(--text-muted)]">IP Адрес</span>
                                                        <p class="mt-1"><code class="rounded-lg bg-[var(--surface-card)] px-2 py-1 text-sm">{{ $log->ip_address ?? '—' }}</code></p>
                                                    </div>
                                                </div>

                                                @if($log->ip_address)
                                                    @php($modalGeo = $this->getGeoLocation($log->ip_address))
                                                    @if($modalGeo && ($modalGeo['city'] || $modalGeo['country']))
                                                        <div class="flex items-center gap-3 rounded-2xl bg-blue-50 p-3">
                                                            @if($modalGeo['flag'])
                                                                <img src="https://flagcdn.com/32x24/{{ strtolower($modalGeo['flag']) }}.png" alt="{{ $modalGeo['flag'] }}" class="rounded shadow-sm">
                                                            @endif
                                                            <div>
                                                                <span class="text-xs font-medium text-blue-600">Открита локация</span>
                                                                <p class="text-sm text-blue-800">{{ $modalGeo['city'] ?? '' }}{{ $modalGeo['city'] && $modalGeo['country'] ? ', ' : '' }}{{ $modalGeo['country'] ?? '' }}</p>
                                                            </div>
                                                        </div>
                                                    @endif
                                                @endif

                                                @if($log->url)
                                                    <div>
                                                        <span class="text-xs text-[var(--text-muted)] mb-1 block">URL</span>
                                                        <code class="rounded-lg bg-[var(--surface-muted)] px-3 py-2 text-xs block break-all">{{ $log->url }}</code>
                                                    </div>
                                                @endif

                                                @if($log->user_agent)
                                                    <div>
                                                        <span class="text-xs text-[var(--text-muted)] mb-1 block">User Agent</span>
                                                        <code class="rounded-lg bg-[var(--surface-muted)] px-3 py-2 text-xs block break-all">{{ $log->user_agent }}</code>
                                                    </div>
                                                @endif

                                                @if($log->old_values || $log->new_values)
                                                    <div class="border-t border-[var(--border-default)] pt-4">
                                                        <h4 class="mb-3 text-sm font-medium text-[var(--text-primary)]">Промени</h4>
                                                        <div class="grid gap-4">
                                                            @if($log->old_values)
                                                                <div>
                                                                    <span class="mb-1 block text-xs font-medium text-red-600">Преди:</span>
                                                                    <pre class="rounded-lg bg-red-50 p-3 text-xs text-red-800 overflow-x-auto">{{ json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                                                </div>
                                                            @endif
                                                            @if($log->new_values)
                                                                <div>
                                                                    <span class="mb-1 block text-xs font-medium text-green-600">След:</span>
                                                                    <pre class="rounded-lg bg-green-50 p-3 text-xs text-green-800 overflow-x-auto">{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="mt-6 flex justify-end">
                                                <button @click="open = false" class="btn btn-secondary">Затвори</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center">
                                <div class="flex flex-col items-center">
                                    <svg class="h-12 w-12 text-[var(--text-muted)] mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <p class="text-lg font-medium text-[var(--text-primary)]">Няма записи</p>
                                    <p class="text-sm text-[var(--text-muted)] mt-1">Няма одит логове за избраните критерии</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="space-y-3 lg:hidden">
            @forelse($logs as $log)
                @php
                    $actionColors = [
                        'create' => 'ui-chip--success',
                        'update' => 'ui-chip--info',
                        'delete' => 'ui-chip--danger',
                        'login' => 'ui-chip--purple',
                        'logout' => '',
                        'view' => 'ui-chip--warning',
                        'approve' => 'ui-chip--success',
                        'reject' => 'ui-chip--danger',
                    ];
                    $actionColor = $actionColors[$log->action] ?? '';
                @endphp
                <div class="rounded-3xl border border-[var(--border-default)] bg-[var(--surface-card)] p-4">
                    <div class="flex items-start justify-between">
                        <div class="flex items-center gap-2">
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-[var(--surface-muted)] text-sm font-medium text-[var(--text-secondary)]">
                                {{ strtoupper(substr($log->user?->name ?? 'S', 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-sm font-medium text-[var(--text-primary)]">{{ $log->user?->name ?? 'Система' }}</p>
                                <p class="text-xs text-[var(--text-muted)]">{{ $log->created_at->format('d.m.Y H:i') }}</p>
                            </div>
                        </div>
                        <span class="ui-chip {{ $actionColor }}">{{ $log->action_label }}</span>
                    </div>
                    <div class="mt-3">
                        <p class="text-sm text-[var(--text-secondary)]">{{ $log->entity_name ?? '—' }}</p>
                        @if($log->ip_address)
                            <code class="mt-1 rounded-lg bg-[var(--surface-muted)] px-2 py-1 text-xs">{{ $log->ip_address }}</code>
                        @endif
                    </div>
                    <div class="mt-3 flex justify-end">
                        <button wire:click="$dispatch('open-modal', 'audit-detail-{{ $log->id }}')" class="btn btn-secondary btn-sm">Виж</button>
                    </div>
                </div>
            @empty
                <p class="rounded-3xl border border-dashed border-[var(--border-default)] px-4 py-6 text-center text-[var(--text-muted)]">Няма записи</p>
            @endforelse
        </div>

        @if($useInfiniteScroll && $hasMorePages)
            <div class="border-t border-[var(--border-default)] p-4 text-center">
                <button wire:click="loadMore" wire:loading.attr="disabled" class="btn btn-primary">
                    Зареди още
                </button>
            </div>
        @elseif(!$useInfiniteScroll && $logs->hasPages())
            <div class="border-t border-[var(--border-default)] pt-4">
                {{ $logs->links() }}
            </div>
        @endif
    </x-ui.card>
</div>