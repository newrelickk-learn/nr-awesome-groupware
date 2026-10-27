<?php

namespace App\Domains\VisualCollaboration\Controllers;

use App\Domains\VisualCollaboration\Models\VisualBoard;
use App\Domains\VisualCollaboration\Models\VisualEdge;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EdgeController extends Controller
{
    public function store(Request $request, $boardId)
    {
        $request->validate([
            'source_node_id' => 'required|exists:visual_nodes,id',
            'target_node_id' => 'required|exists:visual_nodes,id',
            'label' => 'nullable|string|max:255',
        ]);

        $board = VisualBoard::findOrFail($boardId);

        VisualEdge::create([
            'board_id' => $board->id,
            'source_node_id' => $request->source_node_id,
            'target_node_id' => $request->target_node_id,
            'label' => $request->label,
        ]);

        return redirect()->route('visual-boards.show', $board->id)
            ->with('success', '接続を追加しました。');
    }

    public function destroy($boardId, $edgeId)
    {
        $board = VisualBoard::findOrFail($boardId);
        $edge = VisualEdge::where('board_id', $board->id)->findOrFail($edgeId);
        $edge->delete();

        return redirect()->route('visual-boards.show', $board->id)
            ->with('success', '接続を削除しました。');
    }
}
