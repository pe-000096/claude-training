@extends('reports.layout')

@section('content')
<div class="breadcrumb">
    <a href="/reports">週報一覧</a> &rsaquo; 新規作成
</div>

<div class="panel">
    <div class="panel-header">
        <h2>週報を新規作成</h2>
    </div>
    <div class="panel-body">
        <form action="/reports" method="POST">
            @csrf
            <div class="form-row">
                <label for="author_name">報告者名</label>
                <input type="text" id="author_name" name="author_name" value="{{ old('author_name') }}" placeholder="例: 田中太郎">
            </div>
            <div class="form-row">
                <label for="week_start">対象週（開始日）</label>
                <input type="date" id="week_start" name="week_start" value="{{ old('week_start') }}">
            </div>
            <div class="form-row">
                <label for="content">内容</label>
                <textarea id="content" name="content" placeholder="## 今週の実績&#10;- &#10;&#10;## 来週の予定&#10;- ">{{ old('content') }}</textarea>
            </div>
            <div class="form-row">
                <label for="status">ステータス</label>
                <select id="status" name="status">
                    <option value="draft">下書き</option>
                    <option value="submitted">提出済</option>
                </select>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">作成する</button>
                <a href="/reports" class="btn btn-ghost">キャンセル</a>
            </div>
        </form>
    </div>
</div>
@endsection
