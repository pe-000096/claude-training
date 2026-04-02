@extends('user.layout')

@section('subnav-action')
<a href="/my/create" class="subnav-action">
    <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><line x1="7" y1="2" x2="7" y2="12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><line x1="2" y1="7" x2="12" y2="7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
    新規作成
</a>
@endsection

@section('content')
<div class="panel">
    <div class="panel-header">
        <h2>{{ $userName }} の週報</h2>
    </div>
    @if($reports->isEmpty())
        <div class="empty-state">
            <p>週報がまだありません。「新規作成」から作成してください。</p>
        </div>
    @else
    <table class="data-table">
        <thead>
            <tr>
                <th>対象週</th>
                <th>ステータス</th>
                <th>更新日時</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($reports as $report)
            <tr>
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
                    <div class="cell-actions">
                        <a href="/my/{{ $report->id }}">詳細</a>
                        @if($report->status === 'draft')
                            <a href="/my/{{ $report->id }}/edit">編集</a>
                        @endif
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
@endsection
