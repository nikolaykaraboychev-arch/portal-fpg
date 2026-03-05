<div>
    <div class="portal-panel">
        <div class="portal-panel-head">
            <h2>🧾 Дебит Ноти</h2>
            <div style="display:flex;gap:10px;flex:1;justify-content:flex-end">
                <input wire:model.live="search" type="text" class="portal-input" placeholder="Номер..." style="width:200px">
                <select wire:model.live="statusFilter" class="portal-input" style="width:150px">
                    <option value="">Всички</option>
                    <option value="draft">Чернова</option>
                    <option value="sent">Изпратена</option>
                    <option value="paid">Платена</option>
                </select>
                <button class="portal-btn portal-btn-ok">+ Нова</button>
            </div>
        </div>
        <div class="portal-panel-body">
            <div class="portal-table-wrap">
                <table class="portal-table">
                    <thead><tr><th>№</th><th>Клиент</th><th>Сума</th><th>Период</th><th>Статус</th><th>Действия</th></tr></thead>
                    <tbody>
                        @forelse($notes as $n)
                        <tr>
                            <td>{{ $n->note_number }}</td>
                            <td>{{ $n->client?->name }}</td>
                            <td>{{ number_format($n->amount, 2) }} лв</td>
                            <td>{{ $n->period_from?->format('d.m.Y') }} - {{ $n->period_to?->format('d.m.Y') }}</td>
                            <td>
                                @if($n->status == 'draft') <span class="portal-badge portal-badge-pending">Чернова</span>
                                @elseif($n->status == 'sent') <span class="portal-badge portal-badge-active">Изпратена</span>
                                @else <span class="portal-badge portal-badge-inactive">Платена</span>
                                @endif
                            </td>
                            <td><button class="portal-btn">📧 Изпрати</button> <button class="portal-btn">📄 PDF</button></td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="portal-empty">Няма дебит ноти</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="portal-pagination">{{ $notes->links() }}</div>
        </div>
    </div>
</div>
