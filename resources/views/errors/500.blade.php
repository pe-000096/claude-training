@extends('errors.layout')

@section('title', 'サーバーエラー')

@section('content')
<div class="error-code">500</div>
<div class="error-title">サーバーエラーが発生しました</div>
<div class="error-message">申し訳ありません。サーバー側で問題が発生しました。<br>しばらく経ってからもう一度お試しください。</div>
@endsection
