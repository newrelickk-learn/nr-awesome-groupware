<?php

namespace App\Domains\VisualCollaboration\Controllers;

use App\Domains\VisualCollaboration\Models\VisualBoard;
use App\Domains\VisualCollaboration\Models\VisualNode;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NodeController extends Controller
{
    public function store(Request $request, $boardId)
    {
        $request->validate([
            'content' => 'nullable|string',
            'color' => 'nullable|string|max:20',
            'type' => 'nullable|in:sticky,text,shape',
            'x' => 'nullable|integer',
            'y' => 'nullable|integer',
            'width' => 'nullable|integer|min:1',
            'height' => 'nullable|integer|min:1',
        ]);

        $board = VisualBoard::findOrFail($boardId);

        VisualNode::create([
            'board_id' => $board->id,
            'type' => $request->input('type', 'sticky'),
            'content' => $request->input('content'),
            'color' => $request->input('color', '#fef08a'),
            'x' => $request->input('x', 0),
            'y' => $request->input('y', 0),
            'width' => $request->input('width', 1),
            'height' => $request->input('height', 1),
        ]);

        return redirect()->route('visual-boards.show', $board->id)
            ->with('success', 'ノードを追加しました。');
    }

    public function update(Request $request, $boardId, $nodeId)
    {
        $request->validate([
            'content' => 'nullable|string',
            'color' => 'nullable|string|max:20',
            'x' => 'nullable|integer',
            'y' => 'nullable|integer',
            'width' => 'nullable|integer|min:1',
            'height' => 'nullable|integer|min:1',
        ]);

        $board = VisualBoard::findOrFail($boardId);
        $node = VisualNode::where('board_id', $board->id)->findOrFail($nodeId);

        $node->update([
            'content' => $request->input('content', $node->content),
            'color' => $request->input('color', $node->color),
            'x' => $request->input('x', $node->x),
            'y' => $request->input('y', $node->y),
            'width' => $request->input('width', $node->width),
            'height' => $request->input('height', $node->height),
        ]);

        return redirect()->route('visual-boards.show', $board->id)
            ->with('success', 'ノードを更新しました。');
    }

    public function destroy($boardId, $nodeId)
    {
        $board = VisualBoard::findOrFail($boardId);
        $node = VisualNode::where('board_id', $board->id)->findOrFail($nodeId);
        $node->delete();

        return redirect()->route('visual-boards.show', $board->id)
            ->with('success', 'ノードを削除しました。');
    }
}
