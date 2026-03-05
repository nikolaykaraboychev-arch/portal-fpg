<div>
    <div class="portal-panel">
        <div class="portal-panel-head"><h2>🔗 Линкове</h2></div>
        <div class="portal-panel-body">
            @foreach($links as $category => $categoryLinks)
            <div style="margin-bottom:20px">
                <h3 style="font-size:14px;color:var(--muted);text-transform:uppercase;letter-spacing:1px;margin-bottom:10px">{{ $category }}</h3>
                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:10px">
                    @foreach($categoryLinks as $link)
                    <a href="{{ $link->url }}" target="_blank" class="portal-box" style="text-decoration:none;color:var(--text);display:flex;align-items:center;gap:10px">
                        <span style="font-size:24px">{{ $link->icon ?? '🔗' }}</span>
                        <div><div style="font-weight:600">{{ $link->name }}</div><div style="font-size:12px;color:var(--muted);word-break:break-all">{{ $link->url }}</div></div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
