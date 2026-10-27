@extends('layouts.app')

@section('title', '組織編集')

@section('content')
<div class="max-w-2xl">
    <div class="mb-6">
        <a href="{{ route('organizations.show', $organization) }}" class="text-sm text-indigo-600 hover:text-indigo-800">&larr; 詳細に戻る</a>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-lg font-semibold text-gray-700 mb-6">組織編集: {{ $organization->name }}</h2>

        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-md text-sm mb-6">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('organizations.update', $organization) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">組織名 <span class="text-red-500">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $organization->name) }}" required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
            </div>

            <div class="mb-4">
                <label for="parent_id" class="block text-sm font-medium text-gray-700 mb-1">親組織</label>
                <select id="parent_id" name="parent_id"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    <option value="">なし</option>
                    @foreach($parents as $parent)
                        <option value="{{ $parent->id }}" {{ old('parent_id', $organization->parent_id) == $parent->id ? 'selected' : '' }}>
                            {{ $parent->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-6">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">説明</label>
                <textarea id="description" name="description" rows="4"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">{{ old('description', $organization->description) }}</textarea>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('organizations.show', $organization) }}"
                   class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-50 text-sm font-medium">
                    キャンセル
                </a>
                <button type="submit"
                        class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                    更新
                </button>
            </div>
        </form>

        <div class="mt-4 pt-4 border-t border-gray-200">
            <form action="{{ route('organizations.destroy', $organization) }}" method="POST"
                  onsubmit="return confirm('この組織を削除しますか？')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600 hover:text-red-800 text-sm">この組織を削除する</button>
            </form>
        </div>
    </div>
</div>
@endsection
