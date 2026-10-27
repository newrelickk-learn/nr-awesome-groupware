<?php

namespace App\Domains\DailyReport\Controllers;

use App\Domains\DailyReport\Models\DailyReport;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DailyReportController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->input('month', now()->format('Y-m'));

        [$year, $mon] = explode('-', $month);

        $reports = DailyReport::with('user')
            ->whereYear('report_date', $year)
            ->whereMonth('report_date', $mon)
            ->orderByDesc('report_date')
            ->get();

        return view('domains.daily-report.index', compact('reports', 'month'));
    }

    public function create()
    {
        $today = now()->toDateString();
        return view('domains.daily-report.create', compact('today'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'report_date'   => 'required|date',
            'work_done'     => 'required|string',
            'issues'        => 'nullable|string',
            'tomorrow_plan' => 'nullable|string',
        ]);

        $report = DailyReport::create([...$validated, 'user_id' => Auth::id()]);

        return redirect()->route('daily-reports.show', $report->id)->with('success', '日報を作成しました。');
    }

    public function show($id)
    {
        $report = DailyReport::with(['user', 'comments.user'])->findOrFail($id);
        return view('domains.daily-report.show', compact('report'));
    }

    public function edit($id)
    {
        $report = DailyReport::findOrFail($id);

        if ($report->user_id !== Auth::id()) {
            abort(403);
        }

        return view('domains.daily-report.edit', compact('report'));
    }

    public function update(Request $request, $id)
    {
        $report = DailyReport::findOrFail($id);

        if ($report->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'report_date'   => 'required|date',
            'work_done'     => 'required|string',
            'issues'        => 'nullable|string',
            'tomorrow_plan' => 'nullable|string',
        ]);

        $report->update($validated);

        return redirect()->route('daily-reports.show', $report->id)->with('success', '日報を更新しました。');
    }

    public function destroy($id)
    {
        $report = DailyReport::findOrFail($id);

        if ($report->user_id !== Auth::id()) {
            abort(403);
        }

        $report->delete();

        return redirect()->route('daily-reports.index')->with('success', '日報を削除しました。');
    }
}
