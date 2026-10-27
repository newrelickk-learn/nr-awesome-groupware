<?php

namespace App\Domains\TaskWorkflow\TaskManagement\Controllers;

use App\Domains\TaskWorkflow\TaskManagement\Models\Task;
use App\Domains\TaskWorkflow\TaskManagement\Models\TaskComment;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskCommentController extends Controller
{
    public function store(Request $request, $taskId)
    {
        $task = Task::with(['column.board'])->findOrFail($taskId);
        $board = $task->column->board;

        if ($board->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'body' => 'required|string',
        ]);

        TaskComment::create([
            'task_id' => $taskId,
            'user_id' => Auth::id(),
            'body'    => $validated['body'],
        ]);

        return redirect()->route('tasks.show', $taskId)
            ->with('success', 'コメントを投稿しました。');
    }
}
