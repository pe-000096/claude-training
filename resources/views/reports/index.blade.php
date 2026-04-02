@extends('reports.layout')

@section('content')
<div class="stats-grid">
    <div class="stat-card stat-card-draft">
        <span class="stat-count">{{ $stats['draft'] }}</span>
        <span class="stat-label">下書き</span>
    </div>
    <div class="stat-card stat-card-submitted">
        <span class="stat-count">{{ $stats['submitted'] }}</span>
        <span class="stat-label">提出済</span>
    </div>
    <div class="stat-card stat-card-approved">
        <span class="stat-count">{{ $stats['approved'] }}</span>
        <span class="stat-label">承認済</span>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <h2>週報一覧</h2>
    </div>
    @if($reports->isEmpty())
        <div class="empty-state">
            <p>週報がまだ登録されていません</p>
        </div>
    @else
    <table class="data-table">
        <thead>
            <tr>
                <th>報告者</th>
                <th>対象週</th>
                <th>ステータス</th>
                <th>更新日時</th>
                <th></th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($reports as $report)
            <tr>
                <td class="cell-author">{{ $report->author_name }}</td>
                <td class="cell-date">{{ $report->week_start->format('Y/m/d') }}〜{{ $report->week_start->copy()->addDays(6)->format('m/d') }}</td>
                <td>
                    @if($report->status === 'draft')
                        <span class="status status-draft">下書き</span>
                    @elseif($report->status === 'submitted')
                        <span class="status status-submitted">提出済</span>
                    @elseif($report->status === 'approved')
                        <span class="status status-approved">承認済</span>
                    @endif
                </td>
                <td class="cell-date">{{ $report->updated_at->format('m/d H:i') }}</td>
                <td>
                    @if($report->likes_count > 0)
                        <span class="likes-count">♥ {{ $report->likes_count }}</span>
                    @endif
                </td>
                <td>
                    <div class="cell-actions">
                        <a href="/reports/{{ $report->id }}">詳細</a>
                        <a href="/reports/{{ $report->id }}/edit">編集</a>
                        {{-- 意図的な問題: GETリンクで削除 --}}
                        <a href="/reports/{{ $report->id }}/delete" class="act-danger"
                           onclick="return confirm('本当に削除しますか？')">削除</a>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
@endsection
