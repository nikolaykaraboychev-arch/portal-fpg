<div>
    <div class="portal-panel">
        <div class="portal-panel-head"><h2>{{ $page->title }}</h2></div>
        <div class="portal-panel-body">
            <div style="line-height:1.8">
                {!! nl2br(e($page->content)) !!}
            </div>
        </div>
    </div>
</div>
