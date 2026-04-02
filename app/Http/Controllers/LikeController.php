<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Like;
use App\Models\WeeklyReport;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggle($id, Request $request)
    {
        $userName = $request->input('user_name', session('current_user', '田中太郎'));
        $report = WeeklyReport::findOrFail($id);

        $existing = Like::where('weekly_report_id', $id)
            ->where('user_name', $userName)
            ->first();

        if ($existing) {
            $existing->delete();
        } else {
            Like::create([
                'weekly_report_id' => $id,
                'user_name' => $userName,
            ]);
            ActivityLog::record($userName, 'liked', "{$userName}が{$report->author_name}の週報にいいねしました", 'WeeklyReport', $id);
        }

        return back();
    }
}
