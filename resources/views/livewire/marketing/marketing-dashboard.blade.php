<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-[var(--text-primary)]">Маркетинг</h1>
            <p class="mt-1 text-sm text-[var(--text-muted)]">Генериране на маркетингови материали и PDF документи</p>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- PDF Generator --}}
        <div class="lg:col-span-2">
            <x-ui.card title="Генератор на PDF" subtitle="Създай персонализирани маркетингови материали">
                <div class="space-y-4">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="form-label">Клиент</label>
                            <select wire:model.live="selectedClient" class="input-field">
                                <option value="">-- Избери клиент --</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}">{{ $client->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Шаблон</label>
                            <select wire:model.live="selectedTemplate" class="input-field">
                                <option value="">-- Избери шаблон --</option>
                                @foreach($templates as $template)
                                    <option value="{{ $template->id }}">{{ $template->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    @if($selectedClient && $clientPolicies->count() > 0)
                        <div>
                            <label class="form-label">Полизи за включване</label>
                            <div class="max-h-48 overflow-y-auto space-y-2 rounded-xl border border-[var(--border-default)] p-3">
                                @foreach($clientPolicies as $policy)
                                    <label class="flex items-center gap-3 cursor-pointer">
                                        <input type="checkbox" name="policies[]" value="{{ $policy->id }}" class="rounded border-[var(--border-default)]">
                                        <div>
                                            <p class="text-sm font-medium text-[var(--text-primary)]">{{ $policy->policy_number }}</p>
                                            <p class="text-xs text-[var(--text-muted)]">{{ $policy->product }} - {{ number_format($policy->amount, 2) }} лв.</p>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div>
                        <label class="form-label mb-2 block">Опции</label>
                        <div class="flex flex-wrap gap-4">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" wire:model="includeLogo" class="rounded border-[var(--border-default)]">
                                <span class="text-sm text-[var(--text-secondary)]">Включи лого</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" wire:model="includeSignature" class="rounded border-[var(--border-default)]">
                                <span class="text-sm text-[var(--text-secondary)]">Включи подпис</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" wire:model="watermark" class="rounded border-[var(--border-default)]">
                                <span class="text-sm text-[var(--text-secondary)]">Воден знак</span>
                            </label>
                        </div>
                    </div>

                    <div class="flex justify-end border-t border-[var(--border-default)] pt-4">
                        <button wire:click="generatePdf" class="btn btn-primary">
                            <span>📄</span>
                            <span>Генерирай PDF</span>
                        </button>
                    </div>
                </div>
            </x-ui.card>
        </div>

        {{-- Preview Panel --}}
        <div>
            <x-ui.card title="Преглед" subtitle="Визуализация на документа">
                <div class="flex min-h-[300px] items-center justify-center rounded-xl border-2 border-dashed border-[var(--border-default)] bg-[var(--surface-muted)]">
                    <div class="text-center">
                        <div class="text-5xl mb-4">📄</div>
                        <h3 class="text-lg font-medium text-[var(--text-primary)]">PDF Преглед</h3>
                        <p class="text-sm text-[var(--text-muted)] mt-1">Избери клиент и шаблон</p>
                    </div>
                </div>
            </x-ui.card>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.stat-card label="Генерирани PDF" value="0" icon="📄" />
        <x-ui.stat-card label="Шаблони" value="{{ $templates->count() }}" icon="📋" />
        <x-ui.stat-card label="Клиенти" value="{{ $clients->count() }}" icon="👥" />
        <x-ui.stat-card label="Този месец" value="0" icon="📈" />
    </div>
</div>