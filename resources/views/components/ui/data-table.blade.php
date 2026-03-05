@props([
    'headers' => [],
    'rows' => [],
    'emptyText' => 'Няма данни към момента.',
])

<div class="overflow-hidden rounded-2xl border border-default surface-card">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-[var(--border-default)]">
            <thead>
                <tr>
                    @foreach($headers as $header)
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-muted">
                            {{ $header }}
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-[var(--border-default)] text-sm">
                @forelse($rows as $row)
                    <tr class="hover:bg-[var(--accent-soft)]/30 transition">
                        {{ $row }}
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($headers) }}" class="px-4 py-8 text-center text-muted">
                            {{ $emptyText }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
