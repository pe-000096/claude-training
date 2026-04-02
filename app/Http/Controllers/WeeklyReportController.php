<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\WeeklyReport;
use Illuminate\Http\Request;

class WeeklyReportController extends Controller
{
    public function index()
    {
        $reports = WeeklyReport::withCount('likes')->orderBy('week_start', 'desc')->get();
        $stats = [
            'draft'     => WeeklyReport::where('status', 'draft')->count(),
            'submitted' => WeeklyReport::where('status', 'submitted')->count(),
            'approved'  => WeeklyReport::where('status', 'approved')->count(),
        ];
        return view('reports.index', compact('reports', 'stats'));
    }

    public function activities()
    {
        $activities = ActivityLog::orderBy('created_at', 'desc')->get();
        return view('reports.activities', compact('activities'));
    }

    public function show($id)
    {
        $report = WeeklyReport::with(['comments', 'likes'])->findOrFail($id);
        return view('reports.show', compact('report'));
    }

    public function create()
    {
        return view('reports.create');
    }

    // 意図的な問題: バリデーションなしで直接 create()
    public function store(Request $request)
    {
        WeeklyReport::create($request->all());
        return redirect('/reports')->with('success', '週報を作成しました');
    }

    public function edit($id)
    {
        $report = WeeklyReport::findOrFail($id);
        return view('reports.edit', compact('report'));
    }

    public function update(Request $request, $id)
    {
        $report = WeeklyReport::findOrFail($id);
        $report->update($request->all());
        return redirect('/reports/' . $id)->with('success', '週報を更新しました');
    }

    public function submit($id)
    {
        $report = WeeklyReport::findOrFail($id);
        $report->update(['status' => 'submitted']);
        ActivityLog::record($report->author_name, 'submitted', "{$report->author_name}が週報を提出しました", 'WeeklyReport', $id);
        return redirect('/reports/' . $id)->with('success', '週報を提出しました');
    }

    public function approve($id)
    {
        $report = WeeklyReport::findOrFail($id);
        $report->update(['status' => 'approved']);
        ActivityLog::record('管理者', 'approved', "管理者が{$report->author_name}の週報を承認しました", 'WeeklyReport', $id);
        return redirect('/reports/' . $id)->with('success', '週報を承認しました');
    }

    // 意図的な問題: 削除はGETで呼ばれる（web.phpで定義）
    public function destroy($id)
    {
        $report = WeeklyReport::findOrFail($id);
        $report->delete();
        return redirect('/reports')->with('success', '週報を削除しました');
    }
}
