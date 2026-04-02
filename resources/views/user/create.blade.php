@extends('user.layout')

@section('subnav-title', '新規作成')

@section('content')
<div class="breadcrumb">
    <a href="/my">マイ週報</a> &rsaquo; 新規作成
</div>

<div class="panel">
    <div class="panel-header">
        <h2>週報を新規作成</h2>
    </div>
    <div class="panel-body">
        <form action="/my" method="POST">
            @csrf
            <div class="form-row">
                <label for="week_start">対象週（開始日）</label>
                <input type="date" id="week_start" name="week_start" value="{{ old('week_start') }}">
            </div>
            <div class="form-row">
                <label for="content">内容</label>
                <textarea id="content" name="content" placeholder="## 今週の実績&#10;- &#10;&#10;## 来週の予定&#10;- ">{{ old('content') }}</textarea>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">作成する</button>
                <a href="/my" class="btn btn-ghost">キャンセル</a>
            </div>
        </form>
    </div>
</div>
@endsection
