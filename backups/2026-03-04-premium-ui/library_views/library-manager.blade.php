<div>
    <div class="portal-panel">
        <div class="portal-panel-head">
            <h2>📚 Библиотека</h2>
            <div style="display:flex;gap:10px;flex:1;justify-content:flex-end">
                <input wire:model.live="search" type="text" class="portal-input" placeholder="Търси..." style="width:250px">
                <select wire:model.live="typeFilter" class="portal-input" style="width:150px">
                    <option value="">Всички</option>
                    <option value="document">Документ</option>
                    <option value="video">Видео</option>
                    <option value="link">Линк</option>
                </select>
            </div>
        </div>
        <div class="portal-panel-body">
            <div class="portal-table-wrap">
                <table class="portal-table">
                    <thead><tr><th>ID</th><th>Заглавие</th><th>Тип</th><th>Категория</th><th>Действия</th></tr></thead>
                    <tbody>
                        @forelse($items as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->title }}</td>
                            <td>{{ $item->type == 'document' ? '📄' : ($item->type == 'video' ? '🎥' : '🔗') }}</td>
                            <td>{{ $item->category }}</td>
                            <td><button class="portal-btn">Отвори</button></td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="portal-empty">Няма материали</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="portal-pagination">{{ $items->links() }}</div>
        </div>
    </div>
</div>
