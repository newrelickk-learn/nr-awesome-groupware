@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <a href="{{ route('visual-boards.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; 一覧へ戻る</a>
            <div class="flex items-center mt-1 gap-3">
                <h1 class="text-2xl font-bold text-gray-900">{{ $board->name }}</h1>
                <span class="text-xs px-2 py-0.5 bg-gray-100 text-gray-600 rounded">{{ $board->template }}</span>
            </div>
        </div>
        <div class="flex space-x-2">
            @if(auth()->id() === $board->user_id || auth()->user()->is_admin)
            <form method="POST" action="{{ route('visual-boards.destroy', $board->id) }}"
                  onsubmit="return confirm('このボードを削除しますか？')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="px-3 py-2 border border-red-300 text-red-600 text-sm font-medium rounded-md hover:bg-red-50">
                    削除
                </button>
            </form>
            @endif
        </div>
    </div>

    @if(session('success'))
    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
        {{ session('success') }}
    </div>
    @endif

    <div class="grid grid-cols-1 xl:grid-cols-4 gap-6">
        <!-- ボードエリア -->
        <div class="xl:col-span-3">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-4 py-3 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-sm font-semibold text-gray-700">ボード</h2>
                </div>
                <div class="p-4">
                    @if($board->nodes->isEmpty())
                    <div class="text-center py-8 text-gray-400">
                        <p>ノードがまだありません。右のパネルからノードを追加してください。</p>
                    </div>
                    @else
                    <!-- CSS Gridによるノードレイアウト -->
                    <div class="relative overflow-auto" style="min-height: 400px;">
                        @php
                        $maxX = $board->nodes->max('x') + 2;
                        $maxY = $board->nodes->max('y') + 2;
                        $cellSize = 160; // px
                        @endphp
                        <div class="relative" style="width: {{ $maxX * $cellSize }}px; height: {{ $maxY * $cellSize }}px;">
                            @foreach($board->nodes as $node)
                            <div class="absolute border-2 border-gray-300 rounded-lg shadow-sm p-3 group"
                                 style="
                                    left: {{ $node->x * $cellSize }}px;
                                    top: {{ $node->y * $cellSize }}px;
                                    width: {{ $node->width * $cellSize - 8 }}px;
                                    min-height: {{ $node->height * $cellSize - 8 }}px;
                                    background-color: {{ $node->color }};
                                 ">
                                <p class="text-sm text-gray-800 whitespace-pre-wrap break-words">{{ $node->content }}</p>
                                <div class="absolute top-1 right-1 hidden group-hover:flex space-x-1">
                                    <button onclick="openEditNode({{ $node->id }}, '{{ addslashes($node->content) }}', '{{ $node->color }}', {{ $node->x }}, {{ $node->y }})"
                                            class="text-xs bg-white border border-gray-300 rounded px-1.5 py-0.5 hover:bg-gray-50">
                                        編集
                                    </button>
                                    <form method="POST" action="{{ route('visual-boards.nodes.destroy', [$board->id, $node->id]) }}"
                                          onsubmit="return confirm('削除しますか？')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-xs bg-white border border-red-300 text-red-600 rounded px-1.5 py-0.5 hover:bg-red-50">
                                            削除
                                        </button>
                                    </form>
                                </div>
                                <div class="mt-2 text-xs text-gray-400">
                                    #{{ $node->id }} ({{ $node->x }},{{ $node->y }})
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- エッジ一覧 -->
            @if($board->edges->isNotEmpty())
            <div class="mt-4 bg-white rounded-lg shadow overflow-hidden">
                <div class="px-4 py-3 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-sm font-semibold text-gray-700">接続一覧</h2>
                </div>
                <div class="p-4">
                    <ul class="space-y-2">
                        @foreach($board->edges as $edge)
                        <li class="flex items-center justify-between text-sm">
                            <span class="text-gray-700">
                                <span class="font-medium">#{{ $edge->source_node_id }}</span>
                                {{ $edge->source->content ? mb_strimwidth($edge->source->content, 0, 20, '...') : '(空)' }}
                                &rarr;
                                <span class="font-medium">#{{ $edge->target_node_id }}</span>
                                {{ $edge->target->content ? mb_strimwidth($edge->target->content, 0, 20, '...') : '(空)' }}
                                @if($edge->label)
                                <span class="text-gray-400">[{{ $edge->label }}]</span>
                                @endif
                            </span>
                            <form method="POST" action="{{ route('visual-boards.edges.destroy', [$board->id, $edge->id]) }}"
                                  onsubmit="return confirm('削除しますか？')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-600 hover:underline">削除</button>
                            </form>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif
        </div>

        <!-- サイドパネル -->
        <div class="space-y-4">
            <!-- ノード追加 -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-4 py-3 border-b border-gray-200">
                    <h3 class="text-sm font-semibold text-gray-900">ノード追加</h3>
                </div>
                <div class="p-4">
                    <form method="POST" action="{{ route('visual-boards.nodes.store', $board->id) }}">
                        @csrf
                        <div class="space-y-3">
                            <div>
                                <label class="block text-xs text-gray-600 mb-1">内容</label>
                                <textarea name="content" rows="3"
                                          class="w-full border border-gray-300 rounded px-2 py-1 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500"
                                          placeholder="ノードの内容..."></textarea>
                            </div>
                            <div>
                                <label class="block text-xs text-gray-600 mb-1">色</label>
                                <div class="flex gap-2 flex-wrap">
                                    @foreach(['#fef08a' => '黄', '#bbf7d0' => '緑', '#bfdbfe' => '青', '#fecaca' => '赤', '#ddd6fe' => '紫', '#fed7aa' => 'オレンジ'] as $color => $label)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="color" value="{{ $color }}"
                                               {{ $color === '#fef08a' ? 'checked' : '' }} class="sr-only">
                                        <span class="block w-8 h-8 rounded border-2 border-gray-300 hover:border-gray-500"
                                              style="background-color: {{ $color }};"
                                              title="{{ $label }}"></span>
                                    </label>
                                    @endforeach
                                </div>
                                <input type="text" name="color" value="#fef08a" id="node_color_input"
                                       class="mt-2 w-full border border-gray-300 rounded px-2 py-1 text-sm"
                                       placeholder="#fef08a">
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-xs text-gray-600 mb-1">X位置</label>
                                    <input type="number" name="x" value="0" min="0"
                                           class="w-full border border-gray-300 rounded px-2 py-1 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-600 mb-1">Y位置</label>
                                    <input type="number" name="y" value="0" min="0"
                                           class="w-full border border-gray-300 rounded px-2 py-1 text-sm">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs text-gray-600 mb-1">タイプ</label>
                                <select name="type"
                                        class="w-full border border-gray-300 rounded px-2 py-1 text-sm">
                                    <option value="sticky">付箋</option>
                                    <option value="text">テキスト</option>
                                    <option value="shape">シェイプ</option>
                                </select>
                            </div>
                            <button type="submit"
                                    class="w-full px-3 py-1.5 bg-indigo-600 text-white text-sm font-medium rounded hover:bg-indigo-700">
                                ノード追加
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- 接続追加 -->
            @if($board->nodes->count() >= 2)
            <div class="bg-white rounded-lg shadow">
                <div class="px-4 py-3 border-b border-gray-200">
                    <h3 class="text-sm font-semibold text-gray-900">接続追加</h3>
                </div>
                <div class="p-4">
                    <form method="POST" action="{{ route('visual-boards.edges.store', $board->id) }}">
                        @csrf
                        <div class="space-y-3">
                            <div>
                                <label class="block text-xs text-gray-600 mb-1">接続元ノード</label>
                                <select name="source_node_id"
                                        class="w-full border border-gray-300 rounded px-2 py-1 text-sm" required>
                                    @foreach($board->nodes as $node)
                                    <option value="{{ $node->id }}">
                                        #{{ $node->id }}: {{ $node->content ? mb_strimwidth($node->content, 0, 20, '...') : '(空)' }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs text-gray-600 mb-1">接続先ノード</label>
                                <select name="target_node_id"
                                        class="w-full border border-gray-300 rounded px-2 py-1 text-sm" required>
                                    @foreach($board->nodes as $node)
                                    <option value="{{ $node->id }}">
                                        #{{ $node->id }}: {{ $node->content ? mb_strimwidth($node->content, 0, 20, '...') : '(空)' }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs text-gray-600 mb-1">ラベル（任意）</label>
                                <input type="text" name="label"
                                       class="w-full border border-gray-300 rounded px-2 py-1 text-sm"
                                       placeholder="関係を説明するラベル">
                            </div>
                            <button type="submit"
                                    class="w-full px-3 py-1.5 bg-green-600 text-white text-sm font-medium rounded hover:bg-green-700">
                                接続追加
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- ノード編集モーダル -->
<div id="edit-node-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-md">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">ノード編集</h3>
        <form id="edit-node-form" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-3">
                <div>
                    <label class="block text-sm text-gray-700 mb-1">内容</label>
                    <textarea name="content" id="edit_content" rows="4"
                              class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                </div>
                <div>
                    <label class="block text-sm text-gray-700 mb-1">色</label>
                    <input type="text" name="color" id="edit_color"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm text-gray-700 mb-1">X位置</label>
                        <input type="number" name="x" id="edit_x" min="0"
                               class="w-full border border-gray-300 rounded-md px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-700 mb-1">Y位置</label>
                        <input type="number" name="y" id="edit_y" min="0"
                               class="w-full border border-gray-300 rounded-md px-3 py-2">
                    </div>
                </div>
                <div class="flex justify-end space-x-3 pt-2">
                    <button type="button" onclick="closeEditNode()"
                            class="px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 hover:bg-gray-50">
                        キャンセル
                    </button>
                    <button type="submit"
                            class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
                        更新する
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function openEditNode(nodeId, content, color, x, y) {
    document.getElementById('edit_content').value = content;
    document.getElementById('edit_color').value = color;
    document.getElementById('edit_x').value = x;
    document.getElementById('edit_y').value = y;
    document.getElementById('edit-node-form').action = '/visual-boards/{{ $board->id }}/nodes/' + nodeId;
    document.getElementById('edit-node-modal').classList.remove('hidden');
}

function closeEditNode() {
    document.getElementById('edit-node-modal').classList.add('hidden');
}
</script>
@endsection
