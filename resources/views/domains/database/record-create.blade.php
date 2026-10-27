@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <a href="{{ route('databases.show', $database->id) }}" class="text-sm text-indigo-600 hover:underline">&larr; {{ $database->name }} へ戻る</a>
        <h1 class="text-2xl font-bold text-gray-900 mt-2">レコード追加</h1>
    </div>

    @if($database->fields->isEmpty())
    <div class="bg-yellow-50 border border-yellow-300 rounded-lg p-6 text-center">
        <p class="text-yellow-700">フィールドがまだ定義されていません。先にフィールドを追加してください。</p>
        <a href="{{ route('databases.show', $database->id) }}" class="mt-2 inline-block text-indigo-600 hover:underline">
            データベースに戻る
        </a>
    </div>
    @else
    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="{{ route('databases.records.store', $database->id) }}">
            @csrf
            @foreach($database->fields as $field)
            <div class="mb-4">
                <label for="field_{{ $field->name }}"
                       class="block text-sm font-medium text-gray-700 mb-1">
                    {{ $field->label }}
                    @if($field->required)
                    <span class="text-red-500">*</span>
                    @endif
                </label>

                @if($field->type === 'text')
                    <input type="text" name="fields[{{ $field->name }}]" id="field_{{ $field->name }}"
                           value="{{ old("fields.{$field->name}") }}"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                           {{ $field->required ? 'required' : '' }}>

                @elseif($field->type === 'number')
                    <input type="number" name="fields[{{ $field->name }}]" id="field_{{ $field->name }}"
                           value="{{ old("fields.{$field->name}") }}"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                           {{ $field->required ? 'required' : '' }}>

                @elseif($field->type === 'date')
                    <input type="date" name="fields[{{ $field->name }}]" id="field_{{ $field->name }}"
                           value="{{ old("fields.{$field->name}") }}"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                           {{ $field->required ? 'required' : '' }}>

                @elseif($field->type === 'select')
                    <select name="fields[{{ $field->name }}]" id="field_{{ $field->name }}"
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            {{ $field->required ? 'required' : '' }}>
                        <option value="">選択してください</option>
                        @foreach($field->options ?? [] as $option)
                        <option value="{{ $option }}" {{ old("fields.{$field->name}") === $option ? 'selected' : '' }}>
                            {{ $option }}
                        </option>
                        @endforeach
                    </select>

                @elseif($field->type === 'boolean')
                    <div class="flex items-center">
                        <input type="checkbox" name="fields[{{ $field->name }}]" id="field_{{ $field->name }}"
                               value="1"
                               class="h-4 w-4 text-indigo-600 border-gray-300 rounded"
                               {{ old("fields.{$field->name}") ? 'checked' : '' }}>
                        <label for="field_{{ $field->name }}" class="ml-2 text-sm text-gray-600">はい</label>
                    </div>
                @endif

                @error("fields.{$field->name}")
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            @endforeach

            <div class="flex justify-end space-x-3 mt-6">
                <a href="{{ route('databases.show', $database->id) }}"
                   class="px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 hover:bg-gray-50">
                    キャンセル
                </a>
                <button type="submit"
                        class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
                    保存する
                </button>
            </div>
        </form>
    </div>
    @endif
</div>
@endsection
