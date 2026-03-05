<div>
    <div class="portal-panel">
        <div class="portal-panel-head">
            <h2>💳 Плати Акаунт</h2>
            <div style="display:flex;gap:10px;flex:1;justify-content:flex-end">
                <input wire:model.live="search" type="text" class="portal-input" placeholder="Клиент..." style="width:250px">
                <select wire:model.live="statusFilter" class="portal-input" style="width:150px">
                    <option value="">Всички</option>
                    <option value="pending">В очакване</option>
                    <option value="paid">Платено</option>
                    <option value="failed">Неуспешно</option>
                </select>
            </div>
        </div>
        <div class="portal-panel-body">
            <div class="portal-table-wrap">
                <table class="portal-table">
                    <thead><tr><th>ID</th><th>Клиент</th><th>Сума</th><th>Описание</th><th>Статус</th><th>Платено на</th></tr></thead>
                    <tbody>
                        @forelse($accounts as $acc)
                        <tr>
                            <td>#{{ $acc->id }}</td>
                            <td>{{ $acc->client?->name }}</td>
                            <td>{{ number_format($acc->amount, 2) }} лв</td>
                            <td>{{ Str::limit($acc->description, 30) }}</td>
                            <td>
                                @if($acc->status == 'pending') <span class="portal-badge portal-badge-pending">В очакване</span>
                                @elseif($acc->status == 'paid') <span class="portal-badge portal-badge-active">Платено</span>
                                @else <span class="portal-badge portal-badge-inactive">Неуспешно</span>
                                @endif
                            </td>
                            <td>{{ $acc->paid_at?->format('d.m.Y H:i') ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="portal-empty">Няма записи</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="portal-pagination">{{ $accounts->links() }}</div>
        </div>
    </div>
</div>
