<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\UserReportController;
use App\Http\Controllers\WeeklyReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/reports');
});

// ユーザー切り替え
Route::get('/switch-user', function () {
    $name = request('name', '田中太郎');
    session(['current_user' => $name]);
    $redirect = request('redirect', '/my');
    return redirect($redirect);
});

Route::get('/reports', [WeeklyReportController::class, 'index']);
Route::get('/reports/activities', [WeeklyReportController::class, 'activities']);
Route::get('/reports/create', [WeeklyReportController::class, 'create']);
Route::post('/reports', [WeeklyReportController::class, 'store']);
Route::get('/reports/{id}', [WeeklyReportController::class, 'show']);
Route::get('/reports/{id}/edit', [WeeklyReportController::class, 'edit']);
Route::put('/reports/{id}', [WeeklyReportController::class, 'update']);

Route::post('/reports/{id}/submit', [WeeklyReportController::class, 'submit']);
Route::post('/reports/{id}/approve', [WeeklyReportController::class, 'approve']);

// 意図的な問題: 削除がGETメソッド（本来はDELETEメソッド + CSRF保護が必要）
Route::get('/reports/{id}/delete', [WeeklyReportController::class, 'destroy']);

// いいね・コメント（共通）
Route::post('/reports/{id}/like', [LikeController::class, 'toggle']);
Route::post('/reports/{id}/comments', [CommentController::class, 'store']);

// 一般ユーザー画面
Route::get('/my', [UserReportController::class, 'index']);
Route::get('/my/create', [UserReportController::class, 'create']);
Route::post('/my', [UserReportController::class, 'store']);
Route::get('/my/{id}', [UserReportController::class, 'show']);
Route::get('/my/{id}/edit', [UserReportController::class, 'edit']);
Route::put('/my/{id}', [UserReportController::class, 'update']);
Route::post('/my/{id}/submit', [UserReportController::class, 'submit']);

// フィード（みんなの週報）
Route::get('/feed', [FeedController::class, 'index']);
Route::get('/feed/{id}', [FeedController::class, 'show']);
