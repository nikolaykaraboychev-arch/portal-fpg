<div class="space-y-6">
    {{-- Filters --}}
    <div class="surface-card p-5">
        <div class="flex flex-wrap items-center gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-[var(--text-muted)]">Период</p>
                <select wire:model.live="dateRange" class="input-field">
                    <option value="last_30_days">Последни 30 дни</option>
                    <option value="last_90_days">Последни 90 дни</option>
                    <option value="this_year">Тази година</option>
                    <option value="all">Всички</option>
                </select>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-[var(--text-muted)]">Консултант</p>
                <select wire:model.live="consultantFilter" class="input-field">
                    <option value="">Всички</option>
                    @foreach($filterMeta['consultants'] as $consultant)
                        <option value="{{ $consultant->id }}">{{ $consultant->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-[var(--text-muted)]">Продукт</p>
                <select wire:model.live="productFilter" class="input-field">
                    <option value="">Всички</option>
                    @foreach($filterMeta['products'] as $product)
                        <option value="{{ $product }}">{{ $product }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-[var(--text-muted)]">Статус</p>
                <select wire:model.live="policyStatus" class="input-field">
                    <option value="">Всички</option>
                    @foreach($filterMeta['statuses'] as $status)
                        <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    {{-- KPI Cards Row --}}
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="stat-card">
            <p class="text-sm text-[var(--text-muted)]">Общо клиенти</p>
            <div class="mt-3 flex items-end justify-between">
                <h3 class="text-3xl font-semibold">{{ number_format($totalClients) }}</h3>
                <span class="ui-badge ui-badge-success">+{{ count($recentClients) }} нови</span>
            </div>
        </div>
        <div class="stat-card">
            <p class="text-sm text-[var(--text-muted)]">Активни консултанти</p>
            <div class="mt-3 flex items-end justify-between">
                <h3 class="text-3xl font-semibold">{{ number_format($totalConsultants) }}</h3>
                <span class="ui-badge ui-badge-info">{{ count($filterMeta['consultants']) }} общо</span>
            </div>
        </div>
        <div class="stat-card">
            <p class="text-sm text-[var(--text-muted)]">Активни полици</p>
            <div class="mt-3 flex items-end justify-between">
                <h3 class="text-3xl font-semibold">{{ number_format($totalPolicies) }}</h3>
                <span class="ui-badge ui-badge-warning">{{ $conversionRate ? $conversionRate . '%' : 'N/A' }}</span>
            </div>
        </div>
        <div class="stat-card">
            <p class="text-sm text-[var(--text-muted)]">Общ комисион</p>
            <div class="mt-3 flex items-end justify-between">
                <h3 class="text-3xl font-semibold">{{ number_format($totalCommissions, 0) }} лв.</h3>
                <span class="ui-badge ui-badge-success">+{{ number_format($monthlyCommissions, 0) }}</span>
            </div>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2 space-y-6">
            <div class="surface-card p-6">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div>
                        <p class="text-xs uppercase tracking-wide text-[var(--text-muted)]">{{ $filterMeta['date_range_label'] }}</p>
                        <h3 class="text-lg font-semibold">Основно табло</h3>
                        <p class="text-sm text-[var(--text-muted)]">Преглед на активността и бързи действия.</p>
                    </div>
                    <div class="flex gap-2">
                        @foreach($quickActions as $action)
                            <a href="{{ route($action['route']) }}" class="btn btn-secondary text-sm">
                                <span>{{ $action['icon'] }}</span>
                                <span>{{ $action['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
                <div class="mt-6 grid gap-4 lg:grid-cols-2">
                    <div class="rounded-3xl border border-[var(--border-default)] bg-[var(--surface-muted)] p-5">
                        <div class="flex items-center justify-between">
                            <h4 class="font-semibold">Последна активност</h4>
                            <span class="text-xs text-[var(--text-muted)]">Днес</span>
                        </div>
                        <div class="mt-4 space-y-4 text-sm">
                            @forelse($recentActivity as $activity)
                                <div class="flex gap-3">
                                    <span class="mt-1 h-2 w-2 rounded-full {{ $loop->iteration % 3 == 1 ? 'bg-emerald-500' : ($loop->iteration % 3 == 2 ? 'bg-sky-500' : 'bg-amber-500') }}"></span>
                                    <p>{{ $activity->description ?? 'Активност в системата' }}</p>
                                </div>
                            @empty
                                <p class="text-[var(--text-muted)]">Няма регистрирана активност.</p>
                            @endforelse
                        </div>
                    </div>
                    <div class="rounded-3xl border border-[var(--border-default)] bg-[var(--surface-muted)] p-5">
                        <h4 class="font-semibold">Бързи справки</h4>
                        <ul class="mt-4 space-y-3 text-sm text-[var(--text-muted)]">
                            <li>Полиците по компания → виж таблицата по-долу</li>
                            <li>Топ продукти → {{ $topProducts->pluck('product')->implode(', ') }}</li>
                            <li>Комисионен тренд → {{ $premiumTrend->pluck('total')->implode(', ') }}</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="surface-card p-6">
                <h3 class="text-lg font-semibold">Полиците по компания</h3>
                <div class="mt-4 space-y-3">
                    @foreach($policiesByCompany as $row)
                        <div class="flex items-center justify-between rounded-2xl bg-[var(--surface-muted)] px-4 py-3">
                            <span>{{ $row->company ?? 'Неизвестна компания' }}</span>
                            <span class="font-semibold">{{ $row->total }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="surface-card p-6">
                <h3 class="text-lg font-semibold">Топ продукти</h3>
                <div class="mt-4 space-y-3">
                    @foreach($topProducts as $row)
                        <div class="flex items-center justify-between rounded-2xl bg-[var(--surface-muted)] px-4 py-3">
                            <span>{{ $row->product }}</span>
                            <span class="font-semibold">{{ $row->total }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="surface-card p-6">
                <h3 class="text-lg font-semibold">Системен статус</h3>
                <div class="mt-5 space-y-4 text-sm">
                    @foreach($systemStatus as $status)
                        <div class="rounded-3xl border border-[var(--border-default)] p-4">
                            <div class="flex items-center justify-between">
                                <span>{{ $status['label'] }}</span>
                                <span class="ui-badge {{ $status['state'] === 'success' ? 'ui-badge-success' : ($status['state'] === 'warning' ? 'ui-badge-warning' : 'ui-badge-info') }}">{{ $status['value'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="surface-card p-6">
                <h3 class="text-lg font-semibold">Комисионен тренд</h3>
                <div class="mt-4 space-y-2 text-sm">
                    @forelse($premiumTrend as $row)
                        <div class="flex items-center justify-between rounded-2xl bg-[var(--surface-muted)] px-4 py-2">
                            <span>{{ $row->month }}</span>
                            <span class="font-semibold">{{ number_format($row->total, 2) }} лв.</span>
                        </div>
                    @empty
                        <p class="text-[var(--text-muted)]">Няма данни.</p>
                    @endforelse
                </div>
            </div>

            <div class="surface-card p-6">
                <h3 class="text-lg font-semibold">Статус на подновявания</h3>
                <div class="mt-4 space-y-2 text-sm">
                    @foreach($renewalPipeline as $row)
                        <div class="flex items-center justify-between rounded-2xl bg-[var(--surface-muted)] px-4 py-2">
                            <span>{{ ucfirst($row->status) }}</span>
                            <span class="font-semibold">{{ $row->total }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="surface-card p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-[var(--text-muted)]">Месечен комисион</p>
            <p class="mt-2 text-2xl font-semibold">{{ number_format($monthlyCommissions, 0) }} лв.</p>
        </div>
        <div class="surface-card p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-[var(--text-muted)]">Активни потребители</p>
            <p class="mt-2 text-2xl font-semibold">{{ number_format($activeUsers) }}</p>
        </div>
        <div class="surface-card p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-[var(--text-muted)]">Чакащи ревюта</p>
            <p class="mt-2 text-2xl font-semibold">{{ $pendingReviews }}</p>
        </div>
        <div class="surface-card p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-[var(--text-muted)]">Общо оферти</p>
            <p class="mt-2 text-2xl font-semibold">{{ $totalOffers ?? 0 }}</p>
        </div>
    </div>

    <div class="surface-card p-6">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold">Последни документи</h3>
            <a href="{{ route('documents.index') }}" class="text-sm text-[var(--accent)] hover:underline">Виж всички</a>
        </div>
        <div class="mt-4 flex flex-wrap gap-2">
            @forelse($recentDocuments as $doc)
                <span class="ui-chip">{{ $doc->title ?? $doc->file_type }}</span>
            @empty
                <span class="text-sm text-[var(--text-muted)]">Няма документи</span>
            @endforelse
        </div>
    </div>
</div>
