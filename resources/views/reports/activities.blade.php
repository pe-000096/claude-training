@extends('reports.layout')

@section('content')
<div class="panel">
    <div class="panel-header">
        <h2>アクティビティログ</h2>
    </div>
    @if($activities->isEmpty())
        <div class="empty-state">
            <p>アクティビティがまだありません</p>
        </div>
    @else
    <div class="panel-body" style="padding: 0;">
        @foreach($activities as $activity)
        <div style="padding: 10px 20px; border-bottom: 1px solid var(--border-light); font-size: 13px; display: flex; align-items: center; gap: 8px;">
            <span style="font-size: 11px; padding: 1px 8px; border-radius: 3px; font-weight: 500;
                @if($activity->action === 'approved') background: var(--status-approved-bg); color: var(--status-approved-text);
                @elseif($activity->action === 'submitted') background: var(--status-submitted-bg); color: var(--status-submitted-text);
                @elseif($activity->action === 'commented') background: #f0eef5; color: #5a4a7a;
                @elseif($activity->action === 'liked') background: #fdf5f5; color: var(--danger);
                @else background: var(--status-draft-bg); color: var(--status-draft-text);
                @endif
            ">{{ $activity->action }}</span>
            <span>{{ $activity->description }}</span>
            <span style="margin-left: auto; font-size: 11px; color: var(--ink-muted); font-family: 'JetBrains Mono', monospace;">{{ $activity->created_at->format('m/d H:i') }}</span>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection
