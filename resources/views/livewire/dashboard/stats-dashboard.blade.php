<div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(350px,1fr));gap:12px">
        <!-- Top Sales -->
        <div class="portal-panel">
            <div class="portal-panel-head"><h2>🏆 Топ Продажби</h2></div>
            <div class="portal-panel-body">
                <div class="portal-table-wrap">
                    <table class="portal-table">
                        <thead><tr><th>#</th><th>Консултант</th><th>Сума</th></tr></thead>
                        <tbody>
                            @forelse($topSales as $i => $stat)
                            <tr>
                                <td><strong>{{ $i + 1 }}</strong></td>
                                <td>{{ $stat->consultant?->name }}</td>
                                <td style="color:var(--ok);font-weight:bold">{{ number_format($stat->value, 2) }} лв</td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="portal-empty">Няма данни</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Top Commissions -->
        <div class="portal-panel">
            <div class="portal-panel-head"><h2>💰 Топ Комисионни</h2></div>
            <div class="portal-panel-body">
                <div class="portal-table-wrap">
                    <table class="portal-table">
                        <thead><tr><th>#</th><th>Консултант</th><th>Сума</th></tr></thead>
                        <tbody>
                            @forelse($topCommissions as $i => $stat)
                            <tr>
                                <td><strong>{{ $i + 1 }}</strong></td>
                                <td>{{ $stat->consultant?->name }}</td>
                                <td style="color:var(--accent);font-weight:bold">{{ number_format($stat->value, 2) }} лв</td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="portal-empty">Няма данни</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Top Policies -->
        <div class="portal-panel">
            <div class="portal-panel-head"><h2>🛡 Топ Полици</h2></div>
            <div class="portal-panel-body">
                <div class="portal-table-wrap">
                    <table class="portal-table">
                        <thead><tr><th>#</th><th>Консултант</th><th>Брой</th></tr></thead>
                        <tbody>
                            @forelse($topPolicies as $i => $stat)
                            <tr>
                                <td><strong>{{ $i + 1 }}</strong></td>
                                <td>{{ $stat->consultant?->name }}</td>
                                <td style="color:var(--warn);font-weight:bold">{{ number_format($stat->value, 0) }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="portal-empty">Няма данни</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
