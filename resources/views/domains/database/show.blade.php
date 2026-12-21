@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <a href="{{ route('databases.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; 一覧へ戻る</a>
            <h1 class="text-2xl font-bold text-gray-900 mt-1">{{ $database->name }}</h1>
            @if($database->description)
            <p class="text-sm text-gray-600 mt-1">{{ $database->description }}</p>
            @endif
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('databases.records.create', $database->id) }}"
               class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
                + レコード追加
            </a>
            @if(auth()->id() === $database->user_id || auth()->user()->is_admin)
            <a href="{{ route('databases.edit', $database->id) }}"
               class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 hover:bg-gray-50">
                設定
            </a>
            @endif
        </div>
    </div>

    @if(session('success'))
    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
        {{ session('error') }}
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- レコード一覧 -->
        <div class="lg:col-span-3">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">レコード一覧</h2>
                </div>
                @if($database->fields->isEmpty())
                <div class="p-6 text-center text-gray-500">
                    フィールドを追加してからレコードを入力してください。
                </div>
                @elseif($database->records->isEmpty())
                <div class="p-6 text-center text-gray-500">
                    レコードがまだありません。
                </div>
                @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                @foreach($database->fields as $field)
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    {{ $field->label }}
                                </th>
                                @endforeach
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">操作</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($database->records as $record)
                            <tr>
                                @foreach($database->fields as $field)
                                <td class="px-4 py-3 text-sm text-gray-900">
                                    @php $value = $record->data[$field->name] ?? ''; @endphp
                                    @if($field->type === 'boolean')
                                        {{ $value ? '✓' : '✗' }}
                                    @else
                                        {{ $value }}
                                    @endif
                                </td>
                                @endforeach
                                <td class="px-4 py-3 text-sm">
                                    @if(auth()->id() === $record->created_by || auth()->id() === $database->user_id || auth()->user()->is_admin)
                                    <div class="flex space-x-2">
                                        <a href="{{ route('databases.records.edit', [$database->id, $record->id]) }}"
                                           class="text-indigo-600 hover:underline">編集</a>
                                        <form method="POST"
                                              action="{{ route('databases.records.destroy', [$database->id, $record->id]) }}"
                                              onsubmit="return confirm('削除しますか？')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">削除</button>
                                        </form>
                                    @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </div>

        <!-- サイドバー -->
        <div class="space-y-6">
            <!-- フィールド管理 -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-4 py-3 border-b border-gray-200">
                    <h3 class="text-sm font-semibold text-gray-900">フィールド定義</h3>
                </div>
                <div class="p-4">
                    @if($database->fields->isNotEmpty())
                    <ul class="mb-4 space-y-1">
                        @foreach($database->fields as $field)
                        <li class="flex items-center justify-between text-sm">
                            <span class="text-gray-700">{{ $field->label }} <span class="text-gray-400">({{ $field->type }})</span></span>
                            @if(auth()->id() === $database->user_id || auth()->user()->is_admin)
                            <form method="POST"
                                  action="{{ route('databases.fields.destroy', [$database->id, $field->id]) }}"
                                  onsubmit="return confirm('フィールドを削除しますか？')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 text-xs">削除</button>
                            </form>
                            @endif
                        </li>
                        @endforeach
                    </ul>
                    @endif

                    <form method="POST" action="{{ route('databases.fields.store', $database->id) }}">
                        @csrf
                        <div class="space-y-2">
                            <div>
                                <label class="block text-xs text-gray-600 mb-1">フィールド名（英数字）</label>
                                <input type="text" name="name" placeholder="field_name"
                                       class="w-full border border-gray-300 rounded px-2 py-1 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500"
                                       required>
                            </div>
                            <div>
                                <label class="block text-xs text-gray-600 mb-1">ラベル</label>
                                <input type="text" name="label" placeholder="表示名"
                                       class="w-full border border-gray-300 rounded px-2 py-1 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500"
                                       required>
                            </div>
                            <div>
                                <label class="block text-xs text-gray-600 mb-1">タイプ</label>
                                <select name="type" id="field_type"
                                        class="w-full border border-gray-300 rounded px-2 py-1 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500"
                                        onchange="toggleOptions(this.value)">
                                    <option value="text">テキスト</option>
                                    <option value="number">数値</option>
                                    <option value="date">日付</option>
                                    <option value="select">セレクト</option>
                                    <option value="boolean">チェックボックス</option>
                                </select>
                            </div>
                            <div id="options_area" style="display:none;">
                                <label class="block text-xs text-gray-600 mb-1">選択肢（1行1項目）</label>
                                <textarea name="options" rows="3"
                                          class="w-full border border-gray-300 rounded px-2 py-1 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500"
                                          placeholder="選択肢1&#10;選択肢2"></textarea>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" name="required" value="1" id="required_field" class="mr-2">
                                <label for="required_field" class="text-xs text-gray-600">必須</label>
                            </div>
                            <button type="submit"
                                    class="w-full px-3 py-1.5 bg-indigo-600 text-white text-sm font-medium rounded hover:bg-indigo-700">
                                フィールド追加
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- CSVインポート -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-4 py-3 border-b border-gray-200">
                    <h3 class="text-sm font-semibold text-gray-900">CSVインポート</h3>
                </div>
                <div class="p-4">
                    <form method="POST" action="{{ route('databases.import', $database->id) }}"
                          enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="block text-xs text-gray-600 mb-1">CSVファイル（1行目はヘッダー）</label>
                            <input type="file" name="csv_file" accept=".csv,.txt"
                                   class="w-full text-sm text-gray-600">
                        </div>
                        <button type="submit"
                                class="w-full px-3 py-1.5 bg-green-600 text-white text-sm font-medium rounded hover:bg-green-700">
                            インポート
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleOptions(type) {
    document.getElementById('options_area').style.display = (type === 'select') ? 'block' : 'none';
}
</script>
@endsection
