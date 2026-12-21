<?php

namespace App\Domains\TaskWorkflow\Workflow\Controllers;

use App\Domains\NotificationSystem\Services\NotificationService;
use App\Domains\TaskWorkflow\Workflow\Models\WorkflowApplication;
use App\Domains\TaskWorkflow\Workflow\Models\WorkflowTemplate;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use NrSecurityEvents\AppEvent;

class WorkflowApplicationController extends Controller
{
    public function index()
    {
        $applications = WorkflowApplication::with(['template', 'approver'])
            ->where('applicant_id', Auth::id())
            ->latest()
            ->get();

        // DBから取り出した form_data を復元（PHP serialize形式で保存されている場合に対応）
        foreach ($applications as $application) {
            if (is_string($application->form_data) && str_starts_with($application->form_data, 'a:') || str_starts_with((string) $application->form_data, 'O:')) {
                $application->form_data = @unserialize($application->form_data);
            }
        }

        return view('domains.workflow.applications.index', compact('applications'));
    }

    public function create($templateId)
    {
        $template = WorkflowTemplate::findOrFail($templateId);
        $users    = User::where('id', '!=', Auth::id())->orderBy('name')->get();

        return view('domains.workflow.applications.create', compact('template', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'template_id' => 'required|exists:workflow_templates,id',
            'approver_id' => 'required|exists:users,id',
            'action'      => 'required|in:draft,submit',
        ]);

        $status      = $validated['action'] === 'submit' ? 'pending' : 'draft';
        $submittedAt = $status === 'pending' ? now() : null;

        // form_data は通常フォームの動的フィールドが配列で送られてくるが、
        // 旧クライアント・テンプレートのエクスポート/インポート機能との互換のため、
        // 既に PHP serialize 済みの文字列が送られてきた場合はそのまま保存する。
        $rawFormData = $request->input('form_data', []);
        $serializedFormData = is_array($rawFormData) ? serialize($rawFormData) : (string) $rawFormData;

        $application = WorkflowApplication::create([
            'template_id'  => $validated['template_id'],
            'applicant_id' => Auth::id(),
            'approver_id'  => $validated['approver_id'],
            'status'       => $status,
            'form_data'    => $serializedFormData,
            'submitted_at' => $submittedAt,
        ]);

        Log::info('[workflow] application created', [
            'user_id'        => Auth::id(),
            'application_id' => $application->id,
            'template_id'    => $application->template_id,
            'status'         => $status,
        ]);

        if ($status === 'pending' && $application->approver_id) {
            app(NotificationService::class)->send(
                (int) $application->approver_id,
                'workflow_approval_requested',
                '承認申請が届きました',
                Auth::user()->name . ' さんから承認申請が届いています。',
                route('workflow.applications.show', $application->id)
            );
        }

        return redirect()->route('workflow.applications.show', $application->id)
            ->with('success', $status === 'pending' ? '申請を提出しました。' : '下書きを保存しました。');
    }

    public function show($id)
    {
        $application = WorkflowApplication::with(['template', 'applicant', 'approver'])->findOrFail($id);

        if (
            $application->applicant_id !== Auth::id() &&
            $application->approver_id !== Auth::id()
        ) {
            abort(403);
        }

        // DBから取り出した form_data を復元
        if (is_string($application->form_data)) {
            $rawFormData = $application->form_data;

            // デシリアライゼーション計装
            if (class_exists(AppEvent::class) && preg_match('/^O:[0-9]+:"/', $rawFormData)) {
                AppEvent::record('insecure_deserialization', 'medium', [
                    'payload'    => mb_substr($rawFormData, 0, 255),
                    'uri'        => request()->fullUrl(),
                    'ip'         => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ]);
            }

            $application->form_data = @unserialize($rawFormData) ?: [];
        }

        return view('domains.workflow.applications.show', compact('application'));
    }

    public function approve(Request $request, $id)
    {
        $application = WorkflowApplication::findOrFail($id);

        if ($application->approver_id !== Auth::id()) {
            abort(403);
        }

        if ($application->status !== 'pending') {
            return redirect()->back()->with('error', '承認できる状態ではありません。');
        }

        $request->validate(['comment' => 'nullable|string']);

        $application->update([
            'status'  => 'approved',
            'comment' => $request->input('comment'),
        ]);

        Log::info('[workflow] application approved', [
            'user_id'        => Auth::id(),
            'applicant_id'   => $application->applicant_id,
            'application_id' => $application->id,
            'template_name'  => $application->template->name,
        ]);

        app(NotificationService::class)->send(
            $application->applicant_id,
            'workflow_approved',
            '申請が承認されました',
            "「{$application->template->name}」の申請が承認されました。",
            route('workflow.applications.show', $application->id)
        );

        return redirect()->route('workflow.approvals')
            ->with('success', '申請を承認しました。');
    }

    public function reject(Request $request, $id)
    {
        $application = WorkflowApplication::findOrFail($id);

        if ($application->approver_id !== Auth::id()) {
            abort(403);
        }

        if ($application->status !== 'pending') {
            return redirect()->back()->with('error', '却下できる状態ではありません。');
        }

        $request->validate(['comment' => 'nullable|string']);

        $application->update([
            'status'  => 'rejected',
            'comment' => $request->input('comment'),
        ]);

        Log::info('[workflow] application rejected', [
            'user_id'        => Auth::id(),
            'applicant_id'   => $application->applicant_id,
            'application_id' => $application->id,
            'template_name'  => $application->template->name,
        ]);

        app(NotificationService::class)->send(
            $application->applicant_id,
            'workflow_rejected',
            '申請が却下されました',
            "「{$application->template->name}」の申請が却下されました。",
            route('workflow.applications.show', $application->id)
        );

        return redirect()->route('workflow.approvals')
            ->with('success', '申請を却下しました。');
    }

    public function approvals()
    {
        $applications = WorkflowApplication::with(['template', 'applicant'])
            ->where('approver_id', Auth::id())
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('domains.workflow.applications.approvals', compact('applications'));
    }
}
