@php
    $size = $document->size ? number_format($document->size / 1024, 1) . ' KB' : '—';
@endphp

<td class="whitespace-nowrap px-4 py-3 font-medium text-[var(--text-primary)]">
    {{ $document->title }}
</td>
<td class="whitespace-nowrap px-4 py-3 text-muted">
    {{ optional($document->client)->name ?? 'Без клиент' }}
</td>
<td class="whitespace-nowrap px-4 py-3">
    <span class="ui-chip text-xs">{{ $document->category ?? 'Общо' }}</span>
</td>
<td class="whitespace-nowrap px-4 py-3 text-muted">{{ $size }}</td>
<td class="whitespace-nowrap px-4 py-3 text-muted">{{ optional($document->created_at)->diffForHumans() }}</td>
