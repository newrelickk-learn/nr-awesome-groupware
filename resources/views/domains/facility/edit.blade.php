@extends('layouts.app')

@section('title', '施設を編集')

@section('content')
<div class="max-w-xl">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-2xl font-bold text-gray-800">施設を編集</h2>
        <a href="{{ route('facilities.show', $facility->id) }}" class="text-sm text-gray-500 hover:text-gray-700">← 詳細へ戻る</a>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <form method="POST" action="{{ route('facilities.update', $facility->id) }}" class="space-y-4">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700">施設名 <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $facility->name) }}" required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">場所</label>
                <input type="text" name="location" value="{{ old('location', $facility->location) }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">定員</label>
                <input type="number" name="capacity" value="{{ old('capacity', $facility->capacity) }}" min="1"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">説明</label>
                <textarea name="description" rows="3"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $facility->description) }}</textarea>
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" id="is_active" value="1"
                       {{ old('is_active', $facility->is_active) ? 'checked' : '' }}
                       class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                <label for="is_active" class="text-sm font-medium text-gray-700">利用可能</label>
            </div>

            <div class="flex justify-between pt-2">
                <form method="POST" action="{{ route('facilities.destroy', $facility->id) }}"
                      onsubmit="return confirm('この施設を削除しますか？')">
                    @csrf @method('DELETE')
                    <button type="submit"
                            class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 text-sm font-medium">
                        削除
                    </button>
                </form>
                <div class="flex gap-3">
                    <a href="{{ route('facilities.show', $facility->id) }}"
                       class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-50 text-sm font-medium">
                        キャンセル
                    </a>
                    <button type="submit"
                            class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                        更新
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
