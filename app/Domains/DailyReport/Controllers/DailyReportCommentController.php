<?php

namespace App\Domains\DailyReport\Controllers;

use App\Domains\DailyReport\Models\DailyReport;
use App\Domains\DailyReport\Models\DailyReportComment;
use App\Domains\NotificationSystem\Services\NotificationService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DailyReportCommentController extends Controller
{
    public function __construct(private NotificationService $notificationService)
    {
    }

    public function store(Request $request, $reportId)
    {
        $report = DailyReport::findOrFail($reportId);

        $validated = $request->validate([
            'body' => 'required|string',
        ]);

        DailyReportComment::create([
            'report_id' => $report->id,
            'user_id'   => Auth::id(),
            'body'      => $validated['body'],
        ]);

        // 日報作成者に通知（自分以外のコメント時）
        if ($report->user_id !== Auth::id()) {
            $commenter = Auth::user();
            $this->notificationService->send(
                $report->user_id,
                'daily_report_comment',
                '日報にコメントが届きました',
                "{$commenter->name} さんがコメントしました。",
                route('daily-reports.show', $report->id),
            );
        }

        return redirect()->route('daily-reports.show', $report->id)->with('success', 'コメントを投稿しました。');
    }
}
