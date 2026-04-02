<?php

namespace App\Http\Controllers;

use App\Models\WeeklyReport;

class FeedController extends Controller
{
    public function index()
    {
        $userName = session('current_user', '田中太郎');
        $reports = WeeklyReport::where('status', '!=', 'draft')
            ->orderBy('week_start', 'desc')
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('feed.index', compact('reports', 'userName'));
    }

    public function show($id)
    {
        $userName = session('current_user', '田中太郎');
        $report = WeeklyReport::with(['comments', 'likes'])->findOrFail($id);

        if ($report->status === 'draft' && $report->author_name !== $userName) {
            abort(404);
        }

        return view('feed.show', compact('report', 'userName'));
    }
}
