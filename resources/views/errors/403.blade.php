@extends('errors.layout')

@section('title', 'アクセス拒否')

@section('content')
<div class="error-code">403</div>
<div class="error-title">アクセスが拒否されました</div>
<div class="error-message">このページにアクセスする権限がありません。</div>
@endsection
