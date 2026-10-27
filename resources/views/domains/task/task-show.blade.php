@extends('layouts.app')

@section('title', $task->title)

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('tasks.boards.show', $task->column->board->id) }}" class="text-gray-500 hover:text-gray-700">←</a>
        <h2 class="text-2xl font-bold text-gray-800">タスク詳細</h2>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-md">
            {{ session('success') }}
        </div>
    @endif

    <!-- タスク編集フォーム -->
    <div class="bg-white shadow rounded-lg p-6">
        <form method="POST" action="{{ route('tasks.update', $task->id) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="title" class="block text-sm font-medium text-gray-700">タスク名 <span class="text-red-500">*</span></label>
                <input type="text" id="title" name="title" value="{{ old('title', $task->title) }}" required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700">説明</label>
                <textarea id="description" name="description" rows="3"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $task->description) }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="column_id" class="block text-sm font-medium text-gray-700">カラム</label>
                    <select id="column_id" name="column_id"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @foreach($columns as $column)
                            <option value="{{ $column->id }}" {{ $task->column_id == $column->id ? 'selected' : '' }}>
                                {{ $column->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="priority" class="block text-sm font-medium text-gray-700">優先度</label>
                    <select id="priority" name="priority"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="low"    {{ $task->priority === 'low'    ? 'selected' : '' }}>低</option>
                        <option value="medium" {{ $task->priority === 'medium' ? 'selected' : '' }}>中</option>
                        <option value="high"   {{ $task->priority === 'high'   ? 'selected' : '' }}>高</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="assignee_id" class="block text-sm font-medium text-gray-700">担当者</label>
                    <select id="assignee_id" name="assignee_id"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">担当者なし</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ $task->assignee_id == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="due_date" class="block text-sm font-medium text-gray-700">期限</label>
                    <input type="date" id="due_date" name="due_date"
                           value="{{ old('due_date', $task->due_date ? $task->due_date->format('Y-m-d') : '') }}"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>

            <div class="flex justify-between items-center pt-2">
                <form method="POST" action="{{ route('tasks.destroy', $task->id) }}"
                      onsubmit="return confirm('このタスクを削除しますか？')" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-medium">
                        タスクを削除
                    </button>
                </form>
                <button type="submit"
                        class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                    更新する
                </button>
            </div>
        </form>
    </div>

    <!-- コメント一覧 -->
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            コメント ({{ $task->comments->count() }})
        </h3>

        @if($task->comments->isEmpty())
            <p class="text-gray-500 text-sm">コメントがまだありません。</p>
        @else
            <div class="space-y-4 mb-6">
                @foreach($task->comments as $comment)
                    <div class="flex gap-3">
                        <div class="flex-shrink-0 w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center">
                            <span class="text-indigo-600 text-xs font-semibold">
                                {{ mb_substr($comment->user->name, 0, 1) }}
                            </span>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-baseline gap-2">
                                <span class="text-sm font-medium text-gray-800">{{ $comment->user->name }}</span>
                                <span class="text-xs text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-sm text-gray-700 mt-1 whitespace-pre-wrap">{{ $comment->body }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- コメント投稿フォーム -->
        <form method="POST" action="{{ route('tasks.comments.store', $task->id) }}" class="space-y-3">
            @csrf
            <div>
                <label for="body" class="block text-sm font-medium text-gray-700">コメントを追加</label>
                <textarea id="body" name="body" rows="3" required placeholder="コメントを入力..."
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('body') }}</textarea>
                @error('body')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex justify-end">
                <button type="submit"
                        class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                    コメント投稿
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
