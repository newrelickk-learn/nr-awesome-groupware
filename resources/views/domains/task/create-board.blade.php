@extends('layouts.app')

@section('title', 'ボードを作成')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="flex items-center mb-6">
        <a href="{{ route('tasks.index') }}" class="text-gray-500 hover:text-gray-700 mr-3">←</a>
        <h2 class="text-2xl font-bold text-gray-800">ボードを作成</h2>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <form method="POST" action="{{ route('tasks.boards.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">ボード名 <span class="text-red-500">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">ボードタイプ <span class="text-red-500">*</span></label>
                <div class="flex gap-4">
                    <label class="flex items-center">
                        <input type="radio" name="type" value="personal"
                               {{ old('type', 'personal') === 'personal' ? 'checked' : '' }}
                               class="mr-2">
                        <span class="text-sm text-gray-700">個人</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" name="type" value="team"
                               {{ old('type') === 'team' ? 'checked' : '' }}
                               class="mr-2">
                        <span class="text-sm text-gray-700">チーム</span>
                    </label>
                </div>
                @error('type')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <p class="text-sm text-gray-500">
                ボードを作成すると「ToDo」「進行中」「完了」の3つのカラムが自動的に作成されます。
            </p>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('tasks.index') }}"
                   class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                    キャンセル
                </a>
                <button type="submit"
                        class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                    作成する
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
