@extends('user.layout')

@section('subnav-title', '詳細')

@section('content')
<div class="breadcrumb">
    <a href="/my">マイ週報</a> &rsaquo; 詳細
</div>

<div class="panel">
    <div class="panel-header">
        <h2>{{ $report->author_name }} の週報</h2>
        @if($report->status === 'draft')
            <a href="/my/{{ $report->id }}/edit" class="btn btn-ghost">編集</a>
        @endif
    </div>
    <div class="panel-body">
        <div class="detail-meta">
            <span>{{ $report->week_start->format('Y年m月d日') }}〜{{ $report->week_start->copy()->addDays(6)->format('m月d日') }}</span>
            @if($report->status === 'draft')
                <span class="status status-draft">下書き</span>
            @elseif($report->status === 'submitted')
                <span class="status status-submitted">提出済</span>
            @elseif($report->status === 'approved')
                <span class="status status-approved">承認済</span>
            @endif
        </div>

        <div class="detail-content">{!! nl2br(e($report->content)) !!}</div>

        <div class="detail-footer">
            作成 {{ $report->created_at->format('Y/m/d H:i') }} &middot;
            更新 {{ $report->updated_at->format('Y/m/d H:i') }}
        </div>

        @if($report->status === 'draft')
        <div class="detail-actions">
            <form action="/my/{{ $report->id }}/submit" method="POST">
                @csrf
                <button type="submit" class="btn btn-workflow btn-submit" onclick="return confirm('提出しますか？')">提出する</button>
            </form>
        </div>
        @endif

        {{-- いいね --}}
        <div class="like-section">
            <form action="/reports/{{ $report->id }}/like" method="POST" style="display:inline">
                @csrf
                <button type="submit" class="like-btn {{ $report->likes->contains('user_name', $userName) ? 'liked' : '' }}">
                    ♥ {{ $report->likes->count() > 0 ? $report->likes->count() : '' }} いいね
                </button>
            </form>
            @if($report->likes->count() > 0)
                <span class="like-names">{{ $report->likes->pluck('user_name')->join(', ') }}</span>
            @endif
        </div>

        {{-- コメント --}}
        <div class="comments-section">
            <h3>コメント（{{ $report->comments->count() }}）</h3>
            @foreach($report->comments as $comment)
                <div class="comment-item">
                    <div class="comment-meta">
                        <strong>{{ $comment->user_name }}</strong> &middot; {{ $comment->created_at->format('m/d H:i') }}
                    </div>
                    <div class="comment-body">{{ $comment->body }}</div>
                </div>
            @endforeach

            <form action="/reports/{{ $report->id }}/comments" method="POST" class="comment-form">
                @csrf
                <textarea name="body" placeholder="コメントを入力..."></textarea>
                <div class="comment-form-actions">
                    <button type="submit" class="btn btn-primary">コメント</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
