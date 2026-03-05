@props([
    'label' => 'Статистика',
    'value' => '0',
    'delta' => null,
    'deltaLabel' => null,
    'positive' => true,
    'icon' => null,
])

<div class="stat-card rounded-3xl border border-[var(--border-default)] bg-[var(--surface-card)] p-5 flex flex-col gap-4 transition duration-200 hover:-translate-y-0.5">
    <div class="flex items-center justify-between text-sm text-[var(--text-muted)]">
        <span class="font-medium">{{ $label }}</span>
        @if($icon)
            <span class="h-10 w-10 rounded-xl bg-[var(--surface-muted)] text-[var(--text-secondary)] flex items-center justify-center text-lg" aria-hidden="true">{!! $icon !!}</span>
        @endif
    </div>
    <div class="flex items-baseline gap-3">
        <span class="text-3xl font-semibold tracking-tight text-[var(--text-primary)]">{{ $value }}</span>
        @if($delta)
            <span class="inline-flex items-center gap-1 text-xs font-semibold {{ $positive ? 'text-[#059669]' : 'text-[#dc2626]' }}">
                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                    @if($positive)
                        <path fill-rule="evenodd" d="M10 3.5a.75.75 0 01.75.75v8.69l2.72-2.72a.75.75 0 111.06 1.06l-4 4a.75.75 0 01-1.06 0l-4-4a.75.75 0 111.06-1.06l2.72 2.72V4.25A.75.75 0 0110 3.5z" clip-rule="evenodd" />
                    @else
                        <path fill-rule="evenodd" d="M10 16.5a.75.75 0 01-.75-.75V7.06L6.53 9.78a.75.75 0 11-1.06-1.06l4-4a.75.75 0 011.06 0l4 4a.75.75 0 11-1.06 1.06L10.75 7.06v8.69a.75.75 0 01-.75.75z" clip-rule="evenodd" />
                    @endif
                </svg>
                {{ $delta }}
            </span>
        @endif
    </div>
    @if($deltaLabel)
        <p class="text-xs text-[var(--text-muted)]">{{ $deltaLabel }}</p>
    @endif
</div>