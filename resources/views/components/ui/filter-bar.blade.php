@props([
    'placeholder' => 'Търсене...',
    'filters' => [],
])

<div class="surface-card border border-default shadow-card px-5 py-4 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
    <div class="relative flex-1 w-full">
        <span class="absolute inset-y-0 left-4 flex items-center text-[var(--text-secondary)]">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                <path d="M11 5a6 6 0 015.196 8.854l3.475 3.475a1 1 0 01-1.414 1.414l-3.475-3.475A6 6 0 1111 5z" />
            </svg>
        </span>
        <input
            type="text"
            placeholder="{{ $placeholder }}"
            class="w-full rounded-2xl border border-default bg-[var(--bg-app)]/60 pl-12 pr-4 py-3 text-sm focus:ring-2 focus:ring-[var(--accent)] focus:border-transparent transition"
        >
    </div>
    <div class="flex flex-wrap gap-2">
        @foreach($filters as $filter)
            <button type="button" class="ui-chip {{ ($filter['active'] ?? false) ? 'ui-chip--active' : '' }}">
                {{ $filter['label'] }}
            </button>
        @endforeach
        <button type="button" class="text-sm text-[var(--accent)] font-medium">
            Нулирай
        </button>
    </div>
</div>
