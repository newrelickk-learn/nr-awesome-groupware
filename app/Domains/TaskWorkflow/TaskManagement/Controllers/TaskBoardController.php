<?php

namespace App\Domains\TaskWorkflow\TaskManagement\Controllers;

use App\Domains\TaskWorkflow\TaskManagement\Models\TaskBoard;
use App\Domains\TaskWorkflow\TaskManagement\Models\TaskColumn;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskBoardController extends Controller
{
    public function index()
    {
        $personalBoards = TaskBoard::where('user_id', Auth::id())
            ->where('type', 'personal')
            ->latest()
            ->get();

        $teamBoards = TaskBoard::where('user_id', Auth::id())
            ->where('type', 'team')
            ->latest()
            ->get();

        return view('domains.task.index', compact('personalBoards', 'teamBoards'));
    }

    public function create()
    {
        return view('domains.task.create-board');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:personal,team',
        ]);

        $board = TaskBoard::create([
            'name'    => $validated['name'],
            'user_id' => Auth::id(),
            'type'    => $validated['type'],
        ]);

        // デフォルトカラムを自動作成
        $defaultColumns = ['ToDo', '進行中', '完了'];
        foreach ($defaultColumns as $index => $columnName) {
            TaskColumn::create([
                'board_id' => $board->id,
                'name'     => $columnName,
                'position' => $index,
            ]);
        }

        return redirect()->route('tasks.boards.show', $board->id)
            ->with('success', 'ボードを作成しました。');
    }

    public function show($id)
    {
        $board = TaskBoard::with(['columns.tasks.assignee'])->findOrFail($id);

        if ($board->user_id !== Auth::id()) {
            abort(403);
        }

        $users = \App\Models\User::orderBy('name')->get();

        return view('domains.task.show', compact('board', 'users'));
    }

    public function destroy($id)
    {
        $board = TaskBoard::findOrFail($id);

        if ($board->user_id !== Auth::id()) {
            abort(403);
        }

        $board->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'ボードを削除しました。');
    }
}
