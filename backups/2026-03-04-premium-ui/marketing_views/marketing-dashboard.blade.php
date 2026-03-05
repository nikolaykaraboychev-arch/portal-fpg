<div>
    <div style="display:grid;grid-template-columns:1fr 400px;gap:12px">
        <section class="portal-panel">
            <div class="portal-panel-head"><h2>📄 Маркетинг PDF</h2></div>
            <div class="portal-panel-body">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px">
                    <div><label>Клиент</label><select wire:model="selectedClient" class="portal-input"><option value="">-- Избери --</option>@foreach($clients as $client)<option value="{{ $client->id }}">{{ $client->name }}</option>@endforeach</select></div>
                    <div><label>Шаблон</label><select wire:model="selectedTemplate" class="portal-input"><option value="">-- Избери --</option>@foreach($templates as $t)<option value="{{ $t->id }}">{{ $t->name }}</option>@endforeach</select></div>
                </div>
                <div style="display:flex;gap:16px;margin-bottom:12px">
                    <label><input type="checkbox" wire:model="includeLogo" checked> Лого</label>
                    <label><input type="checkbox" wire:model="includeSignature" checked> Подпис</label>
                    <label><input type="checkbox" wire:model="watermark"> Воден знак</label>
                </div>
                <button wire:click="generatePdf" class="portal-btn portal-btn-ok">📄 Генерирай PDF</button>
            </div>
        </section>
        <aside class="portal-panel">
            <div class="portal-panel-head"><h2>Преглед</h2></div>
            <div class="portal-panel-body">
                <div style="min-height:300px;border:2px dashed var(--line);border-radius:12px;display:flex;align-items:center;justify-content:center">
                    <div class="portal-empty"><div style="font-size:48px;margin-bottom:16px">📄</div><h3>PDF Преглед</h3><p>Избери клиент и шаблон</p></div>
                </div>
            </div>
        </aside>
    </div>
</div>
