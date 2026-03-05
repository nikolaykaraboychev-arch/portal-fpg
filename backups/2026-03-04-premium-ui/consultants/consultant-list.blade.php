<div>
    <div class="portal-panel">
        <div class="portal-panel-head">
            <h2>Консултанти</h2>
            <div style="display:flex;gap:10px;flex:1;justify-content:flex-end">
                <input wire:model.live="search" type="text" class="portal-input" placeholder="Търси..." style="width:250px">
                <button class="portal-btn portal-btn-ok">+ Нов консултант</button>
            </div>
        </div>
        <div class="portal-panel-body">
            <div class="portal-table-wrap">
                <table class="portal-table">
                    <thead><tr><th>ID</th><th>Снимка</th><th>Име</th><th>Телефон</th><th>Имейл</th><th>Действия</th></tr></thead>
                    <tbody>
                        @forelse($consultants as $c)
                        <tr>
                            <td>{{ $c->id }}</td>
                            <td>
                                @if($c->photo)
                                <img src="{{ $c->photo }}" style="width:40px;height:40px;border-radius:50%;object-fit:cover">
                                @else
                                <div style="width:40px;height:40px;border-radius:50%;background:linear-gradient(135deg,var(--accent),#2dd4bf);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:bold">{{ substr($c->name, 0, 1) }}</div>
                                @endif
                            </td>
                            <td>{{ $c->name }}</td>
                            <td>{{ $c->phone }}</td>
                            <td>{{ $c->email }}</td>
                            <td>
                                <button class="portal-btn" style="padding:6px 10px">✏️</button>
                                <button class="portal-btn portal-btn-danger" style="padding:6px 10px">🗑</button>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="portal-empty">Няма консултанти</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="portal-pagination">{{ $consultants->links() }}</div>
        </div>
    </div>
</div>
