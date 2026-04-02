@extends('reports.layout')

@section('content')
<div class="breadcrumb">
    <a href="/reports">週報一覧</a> &rsaquo; <a href="/reports/{{ $report->id }}">詳細</a> &rsaquo; 編集
</div>

<div class="panel">
    <div class="panel-header">
        <h2>週報を編集</h2>
    </div>
    <div class="panel-body">
        <form action="/reports/{{ $report->id }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-row">
                <label for="author_name">報告者名</label>
                <input type="text" id="author_name" name="author_name" value="{{ $report->author_name }}">
            </div>
            <div class="form-row">
                <label for="week_start">対象週（開始日）</label>
                <input type="date" id="week_start" name="week_start" value="{{ $report->week_start->format('Y-m-d') }}">
            </div>
            <div class="form-row">
                <label for="content">内容</label>
                <textarea id="content" name="content">{{ $report->content }}</textarea>
            </div>
            <div class="form-row">
                <label for="status">ステータス</label>
                <select id="status" name="status">
                    <option value="draft" {{ $report->status === 'draft' ? 'selected' : '' }}>下書き</option>
                    <option value="submitted" {{ $report->status === 'submitted' ? 'selected' : '' }}>提出済</option>
                    <option value="approved" {{ $report->status === 'approved' ? 'selected' : '' }}>承認済</option>
                </select>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">更新する</button>
                <a href="/reports/{{ $report->id }}" class="btn btn-ghost">キャンセル</a>
            </div>
        </form>
    </div>
</div>
@endsection
