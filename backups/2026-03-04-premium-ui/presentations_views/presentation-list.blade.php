<div>
    <div class="portal-panel">
        <div class="portal-panel-head">
            <h2>📊 Презентации</h2>
            <div style="display:flex;gap:10px;flex:1;justify-content:flex-end">
                <input wire:model.live="search" type="text" class="portal-input" placeholder="Търси..." style="width:250px">
                <select wire:model.live="typeFilter" class="portal-input" style="width:150px">
                    <option value="">Всички</option>
                    <option value="dzo_fl">ДЗО ФЛ</option>
                    <option value="health">Здравни</option>
                    <option value="life">Живот</option>
                </select>
            </div>
        </div>
        <div class="portal-panel-body">
            <div class="portal-table-wrap">
                <table class="portal-table">
                    <thead><tr><th>ID</th><th>Заглавие</th><th>Тип</th><th>Категория</th><th>Действия</th></tr></thead>
                    <tbody>
                        @forelse($presentations as $p)
                        <tr>
                            <td>{{ $p->id }}</td>
                            <td>{{ $p->title }}</td>
                            <td>{{ strtoupper($p->type) }}</td>
                            <td>{{ $p->category }}</td>
                            <td><button class="portal-btn">▶️ Гледай</button></td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="portal-empty">Няма презентации</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="portal-pagination">{{ $presentations->links() }}</div>
        </div>
    </div>
</div>
