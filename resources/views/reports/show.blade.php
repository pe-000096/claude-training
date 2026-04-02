@extends('reports.layout')

@section('content')
<div class="breadcrumb">
    <a href="/reports">週報一覧</a> &rsaquo; 詳細
</div>

<div class="panel">
    <div class="panel-header">
        <h2>{{ $report->author_name }} の週報</h2>
        <a href="/reports/{{ $report->id }}/edit" class="btn btn-ghost">編集</a>
    </div>
    <div class="panel-body">
        <div class="detail-meta">
            <span>
                <svg width="13" height="13" viewBox="0 0 13 13" fill="none"><rect x="1.5" y="2" width="10" height="9.5" rx="1.5" stroke="currentColor" stroke-width="1.1"/><line x1="4" y1="0.5" x2="4" y2="3" stroke="currentColor" stroke-width="1.1" stroke-linecap="round"/><line x1="9" y1="0.5" x2="9" y2="3" stroke="currentColor" stroke-width="1.1" stroke-linecap="round"/><line x1="1.5" y1="5.5" x2="11.5" y2="5.5" stroke="currentColor" stroke-width="1.1"/></svg>
                {{ $report->week_start->format('Y年m月d日') }}〜{{ $report->week_start->copy()->addDays(6)->format('m月d日') }}
            </span>
            @if($report->status === 'draft')
                <span class="status status-draft">下書き</span>
            @elseif($report->status === 'submitted')
                <span class="status status-submitted">提出済</span>
            @elseif($report->status === 'approved')
                <span class="status status-approved">承認済</span>
            @endif
        </div>

        {{-- 意図的な問題: {!! !!} はHTMLをエスケープしない（XSS脆弱性） --}}
        <div class="detail-content">{!! nl2br($report->content) !!}</div>

        <div class="detail-footer">
            作成 {{ $report->created_at->format('Y/m/d H:i') }} &middot;
            更新 {{ $report->updated_at->format('Y/m/d H:i') }}
        </div>

        @if($report->status === 'draft')
        <div class="detail-actions">
            <form action="/reports/{{ $report->id }}/submit" method="POST">
                @csrf
                <button type="submit" class="btn btn-workflow btn-submit" onclick="return confirm('提出しますか？')">提出する</button>
            </form>
        </div>
        @elseif($report->status === 'submitted')
        <div class="detail-actions">
            <form action="/reports/{{ $report->id }}/approve" method="POST">
                @csrf
                <button type="submit" class="btn btn-workflow btn-approve" onclick="return confirm('承認しますか？')">承認する</button>
            </form>
        </div>
        @endif

        {{-- いいね --}}
        <div style="display:flex; align-items:center; gap:12px; padding:12px 0;">
            <form action="/reports/{{ $report->id }}/like" method="POST" style="display:inline">
                @csrf
                <input type="hidden" name="user_name" value="管理者">
                <button type="submit" style="display:inline-flex; align-items:center; gap:6px; padding:6px 14px; background:none; border:1px solid var(--border); border-radius:20px; font-size:13px; font-family:inherit; color:var(--ink-light); cursor:pointer; transition:all 0.15s;">
                    ♥ {{ $report->likes->count() > 0 ? $report->likes->count() : '' }} いいね
                </button>
            </form>
            @if($report->likes->count() > 0)
                <span style="font-size:12px; color:var(--ink-muted);">{{ $report->likes->pluck('user_name')->join(', ') }}</span>
            @endif
        </div>

        {{-- コメント --}}
        <div style="margin-top:24px;">
            <h3 style="font-size:13px; font-weight:700; color:var(--ink); margin-bottom:12px;">コメント（{{ $report->comments->count() }}）</h3>
            @foreach($report->comments as $comment)
                <div style="padding:12px 0; border-bottom:1px solid var(--border-light);">
                    <div style="font-size:12px; color:var(--ink-muted); margin-bottom:4px;">
                        <strong style="color:var(--ink); font-weight:500;">{{ $comment->user_name }}</strong> &middot; {{ $comment->created_at->format('m/d H:i') }}
                    </div>
                    <div style="font-size:14px; line-height:1.7;">{{ $comment->body }}</div>
                </div>
            @endforeach

            <form action="/reports/{{ $report->id }}/comments" method="POST" style="margin-top:16px;">
                @csrf
                <input type="hidden" name="user_name" value="管理者">
                <textarea name="body" placeholder="コメントを入力..." style="width:100%; height:80px; padding:8px 12px; font-size:13px; font-family:inherit; color:var(--ink); background:var(--surface-raised); border:1px solid var(--border); border-radius:4px; resize:vertical; outline:none;"></textarea>
                <div style="display:flex; justify-content:flex-end; margin-top:8px;">
                    <button type="submit" class="btn btn-primary">コメント</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
