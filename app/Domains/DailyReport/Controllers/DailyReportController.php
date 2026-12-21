<?php

namespace App\Domains\DailyReport\Controllers;

use App\Domains\DailyReport\Models\DailyReport;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use NrSecurityEvents\AppEvent;

class DailyReportController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->input('month', now()->format('Y-m'));

        [$year, $mon] = explode('-', $month);

        // user_id パラメータで表示対象ユーザーを切り替え（管理者・チームリーダー向け機能）
        $targetUserId = $request->input('user_id', Auth::id());

        $reports = DailyReport::with('user')
            ->where('user_id', $targetUserId)
            ->whereYear('report_date', $year)
            ->whereMonth('report_date', $mon)
            ->orderByDesc('report_date')
            ->get();

        // 上長が部下の日報を見るのは正規の機能。それ以外が他人の日報を開いた場合のみ idor とする。
        // （サーバー側では遮断しない: 教材用の意図的な脆弱性）
        $me = Auth::user();
        $target = (int) $targetUserId !== Auth::id() ? \App\Models\User::find($targetUserId) : null;
        if ((int) $targetUserId !== Auth::id() && !($target && $me->isLeaderOf($target))) {
            AppEvent::record('idor', 'medium', [
                'uri'            => request()->path(),
                'target_user_id' => (int) $targetUserId,
                'user_id'        => Auth::id(),
            ]);
        }

        // 上長向け: 部下の切り替え候補
        $ledOrgIds = $me->ledOrganizationIds();
        $members = \App\Models\User::whereIn('organization_id', $ledOrgIds)->where('id', '!=', $me->id)->orderBy('name')->get();
        $targetUserId = (int) $targetUserId;

        return view('domains.daily-report.index', compact('reports', 'month', 'members', 'targetUserId'));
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

        Log::info('[daily_report] report created', [
            'report_id'   => $report->id,
            'report_date' => $report->report_date,
            'user_id'     => Auth::id(),
        ]);

        return redirect()->route('daily-reports.show', $report->id)->with('success', '日報を作成しました。');
    }

    public function show($id)
    {
        $report = DailyReport::with(['user', 'comments.user'])->findOrFail($id);

        if ($report->user_id !== Auth::id() && !Auth::user()->isLeaderOf($report->user)) {
            AppEvent::record('idor', 'medium', [
                'uri'            => request()->path(),
                'target_user_id' => $report->user_id,
                'user_id'        => Auth::id(),
            ]);
        }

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

        Log::info('[daily_report] report updated', [
            'report_id' => $report->id,
        ]);

        return redirect()->route('daily-reports.show', $report->id)->with('success', '日報を更新しました。');
    }

    public function destroy($id)
    {
        $report = DailyReport::findOrFail($id);

        if ($report->user_id !== Auth::id()) {
            abort(403);
        }

        $report->delete();

        Log::info('[daily_report] report deleted', [
            'report_id' => $id,
        ]);

        return redirect()->route('daily-reports.index')->with('success', '日報を削除しました。');
    }
}
