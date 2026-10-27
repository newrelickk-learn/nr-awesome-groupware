<?php

namespace App\Domains\TaskWorkflow\TaskManagement\Controllers;

use App\Domains\NotificationSystem\Services\NotificationService;
use App\Domains\TaskWorkflow\TaskManagement\Models\Task;
use App\Domains\TaskWorkflow\TaskManagement\Models\TaskBoard;
use App\Domains\TaskWorkflow\TaskManagement\Models\TaskColumn;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function store(Request $request, $boardId)
    {
        $board = TaskBoard::findOrFail($boardId);

        if ($board->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'column_id'   => 'required|exists:task_columns,id',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'assignee_id' => 'nullable|exists:users,id',
            'priority'    => 'required|in:low,medium,high',
            'due_date'    => 'nullable|date',
        ]);

        $maxPosition = Task::where('column_id', $validated['column_id'])->max('position') ?? -1;

        Task::create(array_merge($validated, ['position' => $maxPosition + 1]));

        return redirect()->route('tasks.boards.show', $boardId)
            ->with('success', 'タスクを作成しました。');
    }

    public function show($id)
    {
        $task = Task::with(['column.board', 'assignee', 'comments.user'])->findOrFail($id);
        $board = $task->column->board;

        if ($board->user_id !== Auth::id()) {
            abort(403);
        }

        $columns = $board->columns;
        $users   = \App\Models\User::orderBy('name')->get();

        return view('domains.task.task-show', compact('task', 'columns', 'users'));
    }

    public function edit($id)
    {
        $task = Task::with(['column.board'])->findOrFail($id);
        $board = $task->column->board;

        if ($board->user_id !== Auth::id()) {
            abort(403);
        }

        $columns = $board->columns;
        $users   = \App\Models\User::orderBy('name')->get();

        return view('domains.task.task-show', compact('task', 'columns', 'users'));
    }

    public function update(Request $request, $id)
    {
        $task = Task::with(['column.board'])->findOrFail($id);
        $board = $task->column->board;

        if ($board->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'column_id'   => 'required|exists:task_columns,id',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'assignee_id' => 'nullable|exists:users,id',
            'priority'    => 'required|in:low,medium,high',
            'due_date'    => 'nullable|date',
        ]);

        $oldAssigneeId = $task->assignee_id;
        $task->update($validated);

        // 担当者変更時に通知送信
        if (
            isset($validated['assignee_id']) &&
            $validated['assignee_id'] &&
            $validated['assignee_id'] != $oldAssigneeId
        ) {
            app(NotificationService::class)->send(
                (int) $validated['assignee_id'],
                'task_assigned',
                'タスクが割り当てられました',
                "「{$task->title}」があなたに割り当てられました。",
                route('tasks.show', $task->id)
            );
        }

        return redirect()->route('tasks.show', $task->id)
            ->with('success', 'タスクを更新しました。');
    }

    public function move(Request $request, $id)
    {
        $task = Task::with(['column.board'])->findOrFail($id);
        $board = $task->column->board;

        if ($board->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'column_id' => 'required|exists:task_columns,id',
        ]);

        $task->update(['column_id' => $validated['column_id']]);

        return redirect()->back()->with('success', 'タスクを移動しました。');
    }

    public function destroy($id)
    {
        $task = Task::with(['column.board'])->findOrFail($id);
        $board = $task->column->board;

        if ($board->user_id !== Auth::id()) {
            abort(403);
        }

        $boardId = $board->id;
        $task->delete();

        return redirect()->route('tasks.boards.show', $boardId)
            ->with('success', 'タスクを削除しました。');
    }
}
