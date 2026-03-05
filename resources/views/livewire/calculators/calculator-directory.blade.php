<div>
    <div class="portal-panel">
        <div class="portal-panel-head"><h2>🧮 Калкулатори</h2></div>
        <div class="portal-panel-body">
            @foreach($calculators as $company => $items)
            <div style="margin-bottom:20px">
                <h3 style="font-size:14px;color:var(--muted);text-transform:uppercase;margin-bottom:10px">{{ $company }}</h3>
                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:10px">
                    @foreach($items as $calc)
                    <a href="{{ $calc->url }}" target="_blank" class="portal-box" style="text-decoration:none;color:var(--text);display:flex;align-items:center;gap:10px">
                        <span style="font-size:24px">{{ $calc->icon ?? '🧮' }}</span>
                        <div>
                            <div style="font-weight:600">{{ $calc->name }}</div>
                            <div style="font-size:12px;color:var(--muted)">{{ ucfirst($calc->type) }}</div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
