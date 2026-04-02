@extends('user.layout')

@section('subnav-title', 'みんなの週報')

@section('content')
<div class="panel">
    <div class="panel-header">
        <h2>みんなの週報</h2>
    </div>
    @if($reports->isEmpty())
        <div class="empty-state">
            <p>提出済みの週報がまだありません</p>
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
            </tr>
        </thead>
        <tbody>
            @foreach($reports as $report)
            <tr>
                <td class="cell-author">{{ $report->author_name }}</td>
                <td class="cell-date">{{ $report->week_start->format('Y/m/d') }}〜{{ $report->week_start->copy()->addDays(6)->format('m/d') }}</td>
                <td>
                    @if($report->status === 'submitted')
                        <span class="status status-submitted">提出済</span>
                    @elseif($report->status === 'approved')
                        <span class="status status-approved">承認済</span>
                    @endif
                </td>
                <td class="cell-date">{{ $report->updated_at->format('m/d H:i') }}</td>
                <td>
                    <div class="cell-actions">
                        <a href="/feed/{{ $report->id }}">詳細</a>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
@endsection
