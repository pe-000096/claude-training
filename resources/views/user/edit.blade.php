@extends('user.layout')

@section('subnav-title', '編集')

@section('content')
<div class="breadcrumb">
    <a href="/my">マイ週報</a> &rsaquo; <a href="/my/{{ $report->id }}">詳細</a> &rsaquo; 編集
</div>

<div class="panel">
    <div class="panel-header">
        <h2>週報を編集</h2>
    </div>
    <div class="panel-body">
        <form action="/my/{{ $report->id }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-row">
                <label for="week_start">対象週（開始日）</label>
                <input type="date" id="week_start" name="week_start" value="{{ $report->week_start->format('Y-m-d') }}">
            </div>
            <div class="form-row">
                <label for="content">内容</label>
                <textarea id="content" name="content">{{ $report->content }}</textarea>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">更新する</button>
                <a href="/my/{{ $report->id }}" class="btn btn-ghost">キャンセル</a>
            </div>
        </form>
    </div>
</div>
@endsection
