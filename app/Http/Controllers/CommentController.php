<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Comment;
use App\Models\WeeklyReport;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store($id, Request $request)
    {
        $userName = $request->input('user_name', session('current_user', '田中太郎'));
        $report = WeeklyReport::findOrFail($id);

        Comment::create([
            'weekly_report_id' => $id,
            'user_name' => $userName,
            'body' => $request->input('body'),
        ]);

        ActivityLog::record($userName, 'commented', "{$userName}が{$report->author_name}の週報にコメントしました", 'WeeklyReport', $id);

        return back()->with('success', 'コメントを投稿しました');
    }
}
