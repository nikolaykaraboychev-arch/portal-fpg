@props([
    'title' => null,
    'subtitle' => null,
    'actions' => null,
    'padding' => 'p-6'
])

<div class="surface-card rounded-3xl border border-[var(--border-default)] bg-[var(--surface-card)]">
    @if($title || $actions)
        <div class="{{ $padding }} pb-0">
            <div class="space-y-1">
                @if($title)
                    <h3 class="text-base font-semibold tracking-tight text-[var(--text-primary)]">{{ $title }}</h3>
                @endif
                @if($subtitle)
                    <p class="text-sm text-[var(--text-muted)]">{{ $subtitle }}</p>
                @endif
            </div>
            @if($actions)
                <div class="flex flex-wrap items-center gap-3 text-sm text-[var(--text-muted)]">
                    {{ $actions }}
                </div>
            @endif
        </div>
    @endif

    <div class="{{ $title || $actions ? $padding.' pt-4' : $padding }}">
        {{ $slot }}
    </div>
</div>