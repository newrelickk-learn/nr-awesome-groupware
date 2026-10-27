<?php

namespace App\Domains\VisualCollaboration\Controllers;

use App\Domains\VisualCollaboration\Models\VisualBoard;
use App\Domains\VisualCollaboration\Models\VisualNode;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class VisualBoardController extends Controller
{
    public function index()
    {
        $boards = VisualBoard::with('user')->latest()->get();
        return view('domains.visual-boards.index', compact('boards'));
    }

    public function create()
    {
        return view('domains.visual-boards.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'template' => 'required|in:blank,kpt,brainstorm,roadmap',
        ]);

        $board = VisualBoard::create([
            'name' => $request->name,
            'user_id' => auth()->id(),
            'template' => $request->template,
        ]);

        // テンプレートに応じてデフォルトノードを作成
        $this->createTemplateNodes($board, $request->template);

        return redirect()->route('visual-boards.show', $board->id)
            ->with('success', 'ボードを作成しました。');
    }

    private function createTemplateNodes(VisualBoard $board, string $template): void
    {
        switch ($template) {
            case 'kpt':
                $nodes = [
                    ['content' => 'Keep', 'color' => '#bbf7d0', 'x' => 0, 'y' => 0],
                    ['content' => 'Problem', 'color' => '#fecaca', 'x' => 2, 'y' => 0],
                    ['content' => 'Try', 'color' => '#bfdbfe', 'x' => 4, 'y' => 0],
                ];
                break;
            case 'brainstorm':
                $nodes = [
                    ['content' => '中心テーマ', 'color' => '#fde68a', 'x' => 2, 'y' => 2],
                    ['content' => 'アイデア1', 'color' => '#ddd6fe', 'x' => 0, 'y' => 0],
                    ['content' => 'アイデア2', 'color' => '#ddd6fe', 'x' => 4, 'y' => 0],
                    ['content' => 'アイデア3', 'color' => '#ddd6fe', 'x' => 0, 'y' => 4],
                ];
                break;
            case 'roadmap':
                $nodes = [
                    ['content' => '現状', 'color' => '#fecaca', 'x' => 0, 'y' => 0],
                    ['content' => '目標', 'color' => '#bbf7d0', 'x' => 8, 'y' => 0],
                    ['content' => 'マイルストーン1', 'color' => '#bfdbfe', 'x' => 4, 'y' => 0],
                ];
                break;
            default:
                return;
        }

        foreach ($nodes as $nodeData) {
            VisualNode::create([
                'board_id' => $board->id,
                'type' => 'sticky',
                'content' => $nodeData['content'],
                'color' => $nodeData['color'],
                'x' => $nodeData['x'],
                'y' => $nodeData['y'],
                'width' => 1,
                'height' => 1,
            ]);
        }
    }

    public function show($id)
    {
        $board = VisualBoard::with(['nodes', 'edges.source', 'edges.target'])->findOrFail($id);
        return view('domains.visual-boards.show', compact('board'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $board = VisualBoard::findOrFail($id);
        $board->update(['name' => $request->name]);

        return redirect()->route('visual-boards.show', $board->id)
            ->with('success', 'ボード名を更新しました。');
    }

    public function destroy($id)
    {
        $board = VisualBoard::findOrFail($id);
        $board->delete();

        return redirect()->route('visual-boards.index')
            ->with('success', 'ボードを削除しました。');
    }
}
