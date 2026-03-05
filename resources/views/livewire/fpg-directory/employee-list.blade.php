<div>
    <div class="portal-panel">
        <div class="portal-panel-head">
            <h2>👥 Указател FPG</h2>
            <div style="display:flex;gap:10px;flex:1;justify-content:flex-end">
                <input wire:model.live="search" type="text" class="portal-input" placeholder="Търси..." style="width:250px">
                <select wire:model.live="departmentFilter" class="portal-input" style="width:150px">
                    <option value="">Всички</option>
                    <option value="sales">Продажби</option>
                    <option value="support">Поддръжка</option>
                    <option value="management">Мениджмънт</option>
                </select>
            </div>
        </div>
        <div class="portal-panel-body">
            <div class="portal-table-wrap">
                <table class="portal-table">
                    <thead><tr><th>Снимка</th><th>Име</th><th>Позиция</th><th>Отдел</th><th>Телефон</th><th>Имейл</th></tr></thead>
                    <tbody>
                        @forelse($employees as $emp)
                        <tr>
                            <td>
                                @if($emp->photo)
                                <img src="{{ $emp->photo }}" style="width:40px;height:40px;border-radius:50%;object-fit:cover">
                                @else
                                <div style="width:40px;height:40px;border-radius:50%;background:linear-gradient(135deg,var(--accent),#2dd4bf);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:bold">{{ substr($emp->name, 0, 1) }}</div>
                                @endif
                            </td>
                            <td>{{ $emp->name }}</td>
                            <td>{{ $emp->position }}</td>
                            <td>{{ $emp->department }}</td>
                            <td>{{ $emp->phone }}</td>
                            <td>{{ $emp->email }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="portal-empty">Няма служители</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="portal-pagination">{{ $employees->links() }}</div>
        </div>
    </div>
</div>
