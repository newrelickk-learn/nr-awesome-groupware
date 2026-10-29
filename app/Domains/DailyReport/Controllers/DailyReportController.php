<?php

namespace App\Domains\DailyReport\Controllers;

use App\Domains\DailyReport\Models\DailyReport;
use App\Http\Controllers\Controller;
use App\Models\User;
use AuthzRadar\Laravel\ChecksOwnership;
use AuthzRadar\Telemetry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use NrSecurityEvents\AppEvent;

class DailyReportController extends Controller
{
    use ChecksOwnership;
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

        // AuthzRadar: user_id パラメータで他ユーザーの日報一覧を取得した場合を記録
        // observe モードなのでアクセスは通すが resource.owner_match=false が D01 検知に使われる
        if (class_exists(Telemetry::class)) {
            $ownerMatch = (int) $targetUserId === Auth::id();
            app(Telemetry::class)->ownership('daily_report', $ownerMatch);
            app(Telemetry::class)->allow();
        }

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

        // AuthzRadar: 日報の所有者照合（observe モードなので他人の日報も通す）
        // resource.owner_match=false が記録されることで D01 IDOR検知が機能する
        if (class_exists(Telemetry::class)) {
            $this->ensureOwns($report, 'user_id', 'daily_report');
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
