@extends('layouts.app')

@section('title', 'テンプレートを編集')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center mb-6">
        <a href="{{ route('workflow.templates.index') }}" class="text-gray-500 hover:text-gray-700 mr-3">←</a>
        <h2 class="text-2xl font-bold text-gray-800">テンプレートを編集</h2>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <form method="POST" action="{{ route('workflow.templates.update', $template->id) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">テンプレート名 <span class="text-red-500">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $template->name) }}" required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700">説明</label>
                <textarea id="description" name="description" rows="2"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $template->description) }}</textarea>
            </div>

            <!-- フィールド定義 -->
            <div>
                <div class="flex items-center justify-between mb-3">
                    <label class="block text-sm font-medium text-gray-700">フォームフィールド <span class="text-red-500">*</span></label>
                    <button type="button" id="addField"
                            class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                        + フィールドを追加
                    </button>
                </div>

                <div id="fieldsContainer" class="space-y-3">
                </div>

                <p class="text-xs text-gray-400 mt-2">最大5フィールドまで追加できます。</p>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('workflow.templates.index') }}"
                   class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                    キャンセル
                </a>
                <button type="submit"
                        class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                    更新する
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let fieldCount = 0;
const maxFields = 5;

function addField(data) {
    if (fieldCount >= maxFields) {
        alert('フィールドは最大' + maxFields + 'つまでです。');
        return;
    }
    const i = fieldCount;
    const container = document.getElementById('fieldsContainer');
    const div = document.createElement('div');
    div.className = 'border border-gray-200 rounded-md p-3 bg-gray-50 space-y-2';
    div.id = 'field-' + i;
    div.innerHTML = `
        <div class="flex items-center justify-between">
            <span class="text-xs font-medium text-gray-500">フィールド ${i + 1}</span>
            <button type="button" onclick="removeField(${i})" class="text-red-400 hover:text-red-600 text-xs">削除</button>
        </div>
        <div class="grid grid-cols-2 gap-2">
            <div>
                <label class="block text-xs text-gray-600">フィールド名 (英数字)</label>
                <input type="text" name="fields[${i}][name]" value="${data ? data.name : ''}" required placeholder="field_name"
                       pattern="[a-zA-Z0-9_]+"
                       class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
            </div>
            <div>
                <label class="block text-xs text-gray-600">ラベル</label>
                <input type="text" name="fields[${i}][label]" value="${data ? data.label : ''}" required placeholder="表示名"
                       class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
            </div>
        </div>
        <div class="grid grid-cols-2 gap-2">
            <div>
                <label class="block text-xs text-gray-600">タイプ</label>
                <select name="fields[${i}][type]" onchange="toggleOptions(this, ${i})"
                        class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    <option value="text"     ${data && data.type==='text'     ? 'selected' : ''}>テキスト</option>
                    <option value="textarea" ${data && data.type==='textarea' ? 'selected' : ''}>テキストエリア</option>
                    <option value="number"   ${data && data.type==='number'   ? 'selected' : ''}>数値</option>
                    <option value="date"     ${data && data.type==='date'     ? 'selected' : ''}>日付</option>
                    <option value="select"   ${data && data.type==='select'   ? 'selected' : ''}>選択</option>
                </select>
            </div>
            <div>
                <label class="block text-xs text-gray-600">必須</label>
                <div class="mt-2">
                    <label class="flex items-center">
                        <input type="checkbox" name="fields[${i}][required]" value="1"
                               ${data && data.required ? 'checked' : ''}
                               class="mr-2">
                        <span class="text-sm text-gray-700">必須入力</span>
                    </label>
                </div>
            </div>
        </div>
        <div id="options-${i}" style="${data && data.type==='select' ? '' : 'display:none'}">
            <label class="block text-xs text-gray-600">選択肢 (カンマ区切り)</label>
            <input type="text" name="fields[${i}][options]" value="${data ? (data.options || '') : ''}" placeholder="選択肢1,選択肢2,選択肢3"
                   class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
        </div>
    `;
    container.appendChild(div);
    fieldCount++;
}

function removeField(i) {
    const el = document.getElementById('field-' + i);
    if (el) el.remove();
    fieldCount--;
}

function toggleOptions(select, i) {
    const optionsDiv = document.getElementById('options-' + i);
    if (optionsDiv) {
        optionsDiv.style.display = select.value === 'select' ? '' : 'none';
    }
}

document.getElementById('addField').addEventListener('click', () => addField(null));

// 既存フィールドを読み込む
const existingFields = @json($template->fields);
existingFields.forEach(field => addField(field));
</script>
@endsection
