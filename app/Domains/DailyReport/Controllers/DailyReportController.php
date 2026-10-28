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

        // IDOR 計装
        if (class_exists(AppEvent::class) && (int) $targetUserId !== Auth::id()) {
            $targetUser = User::find($targetUserId);
            AppEvent::record('idor', 'medium', [
                'idor.session_user_id'    => Auth::id(),
                'idor.resource_owner_id'  => $targetUserId,
                'idor.is_owner'           => false,
                'resource.owner_match'    => false,
                'authz.decision'          => 'allowed',
                'uri'                     => request()->fullUrl(),
                'ip'                      => request()->ip(),
                'user_agent'              => request()->userAgent(),
            ]);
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

        // IDOR 計装: 他ユーザーの日報を直接IDで閲覧（認可チェックなし）
        if (class_exists(AppEvent::class) && $report->user_id !== Auth::id()) {
            AppEvent::record('idor', 'medium', [
                'idor.session_user_id'   => Auth::id(),
                'idor.resource_owner_id' => $report->user_id,
                'idor.is_owner'          => false,
                'resource.owner_match'   => false,
                'authz.decision'         => 'allowed',
                'uri'                    => request()->fullUrl(),
                'ip'                     => request()->ip(),
                'user_agent'             => request()->userAgent(),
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
