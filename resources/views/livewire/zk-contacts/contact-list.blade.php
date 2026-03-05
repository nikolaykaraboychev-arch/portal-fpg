<div>
    <div class="portal-panel">
        <div class="portal-panel-head">
            <h2>📞 Указател ЗК</h2>
            <div style="display:flex;gap:10px;flex:1;justify-content:flex-end">
                <input wire:model.live="search" type="text" class="portal-input" placeholder="Име..." style="width:250px">
                <select wire:model.live="companyFilter" class="portal-input" style="width:150px">
                    <option value="">Всички ЗК</option>
                    <option value="Уника">Уника</option>
                    <option value="ДЗИ">ДЗИ</option>
                    <option value="Алианц">Алианц</option>
                </select>
            </div>
        </div>
        <div class="portal-panel-body">
            <div class="portal-table-wrap">
                <table class="portal-table">
                    <thead><tr><th>ЗК</th><th>Име</th><th>Позиция</th><th>Телефон</th><th>Имейл</th><th>Отдел</th></tr></thead>
                    <tbody>
                        @forelse($contacts as $c)
                        <tr>
                            <td><span class="portal-badge">{{ $c->company }}</span></td>
                            <td>{{ $c->name }}</td>
                            <td>{{ $c->position ?? '-' }}</td>
                            <td>{{ $c->phone ?? '-' }}</td>
                            <td>{{ $c->email ?? '-' }}</td>
                            <td>{{ $c->department ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="portal-empty">Няма контакти</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="portal-pagination">{{ $contacts->links() }}</div>
        </div>
    </div>
</div>
