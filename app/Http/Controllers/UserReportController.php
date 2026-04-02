<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\WeeklyReport;
use Illuminate\Http\Request;

class UserReportController extends Controller
{
    public function index(Request $request)
    {
        $userName = session('current_user', '田中太郎');
        $reports = WeeklyReport::where('author_name', $userName)
            ->orderBy('week_start', 'desc')
            ->get();

        return view('user.index', compact('reports', 'userName'));
    }

    public function create()
    {
        $userName = session('current_user', '田中太郎');
        return view('user.create', compact('userName'));
    }

    public function store(Request $request)
    {
        $userName = session('current_user', '田中太郎');
        $report = WeeklyReport::create([
            'author_name' => $userName,
            'week_start' => $request->input('week_start'),
            'content' => $request->input('content'),
            'status' => 'draft',
        ]);

        ActivityLog::record($userName, 'created', "{$userName}が週報を作成しました", 'WeeklyReport', $report->id);

        return redirect('/my')->with('success', '週報を作成しました');
    }

    public function show($id)
    {
        $userName = session('current_user', '田中太郎');
        $report = WeeklyReport::with(['comments', 'likes'])->findOrFail($id);

        if ($report->author_name !== $userName) {
            return redirect('/feed/' . $id);
        }

        return view('user.show', compact('report', 'userName'));
    }

    public function edit($id)
    {
        $userName = session('current_user', '田中太郎');
        $report = WeeklyReport::findOrFail($id);

        if ($report->author_name !== $userName || $report->status !== 'draft') {
            return redirect('/my/' . $id)->with('success', '下書き以外は編集できません');
        }

        return view('user.edit', compact('report', 'userName'));
    }

    public function update(Request $request, $id)
    {
        $userName = session('current_user', '田中太郎');
        $report = WeeklyReport::findOrFail($id);

        if ($report->author_name !== $userName || $report->status !== 'draft') {
            return redirect('/my/' . $id);
        }

        $report->update([
            'week_start' => $request->input('week_start'),
            'content' => $request->input('content'),
        ]);

        return redirect('/my/' . $id)->with('success', '週報を更新しました');
    }

    public function submit($id)
    {
        $userName = session('current_user', '田中太郎');
        $report = WeeklyReport::findOrFail($id);

        if ($report->author_name !== $userName) {
            return redirect('/my');
        }

        $report->update(['status' => 'submitted']);
        ActivityLog::record($userName, 'submitted', "{$userName}が週報を提出しました", 'WeeklyReport', $report->id);

        return redirect('/my/' . $id)->with('success', '週報を提出しました');
    }
}
