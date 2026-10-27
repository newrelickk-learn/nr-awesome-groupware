@extends('layouts.app')

@section('title', $board->name)

@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('tasks.index') }}" class="text-gray-500 hover:text-gray-700">←</a>
            <h2 class="text-2xl font-bold text-gray-800">{{ $board->name }}</h2>
            <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded">
                {{ $board->type === 'personal' ? '個人' : 'チーム' }}
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-md">
            {{ session('success') }}
        </div>
    @endif

    <!-- カンバンビュー -->
    <div class="flex gap-4 overflow-x-auto pb-4" style="align-items: flex-start;">
        @foreach($board->columns as $column)
            <div class="flex-shrink-0 w-72 bg-gray-50 rounded-lg p-3">
                <h3 class="font-semibold text-gray-700 mb-3 text-sm uppercase tracking-wide">
                    {{ $column->name }}
                    <span class="ml-1 bg-gray-200 text-gray-600 text-xs px-1.5 py-0.5 rounded-full">
                        {{ $column->tasks->count() }}
                    </span>
                </h3>

                <!-- タスクリスト -->
                <div class="space-y-2 mb-3">
                    @foreach($column->tasks as $task)
                        <a href="{{ route('tasks.show', $task->id) }}"
                           class="block bg-white rounded-md p-3 shadow-sm border border-gray-200 hover:border-indigo-300 hover:shadow-md transition-shadow">
                            <div class="flex items-start justify-between gap-2">
                                <p class="text-sm font-medium text-gray-800 leading-tight">{{ $task->title }}</p>
                                @php
                                    $priorityColor = match($task->priority) {
                                        'high'   => 'bg-red-100 text-red-700',
                                        'medium' => 'bg-yellow-100 text-yellow-700',
                                        'low'    => 'bg-green-100 text-green-700',
                                        default  => 'bg-gray-100 text-gray-700',
                                    };
                                    $priorityLabel = match($task->priority) {
                                        'high'   => '高',
                                        'medium' => '中',
                                        'low'    => '低',
                                        default  => $task->priority,
                                    };
                                @endphp
                                <span class="text-xs px-1.5 py-0.5 rounded flex-shrink-0 {{ $priorityColor }}">
                                    {{ $priorityLabel }}
                                </span>
                            </div>
                            @if($task->assignee)
                                <p class="text-xs text-gray-500 mt-1.5">担当: {{ $task->assignee->name }}</p>
                            @endif
                            @if($task->due_date)
                                <p class="text-xs text-gray-400 mt-0.5">期限: {{ $task->due_date->format('Y/m/d') }}</p>
                            @endif
                        </a>
                    @endforeach
                </div>

                <!-- タスク追加フォーム -->
                <details class="group">
                    <summary class="text-sm text-indigo-600 hover:text-indigo-800 cursor-pointer list-none">
                        + タスクを追加
                    </summary>
                    <form method="POST" action="{{ route('tasks.store', $board->id) }}" class="mt-2 space-y-2">
                        @csrf
                        <input type="hidden" name="column_id" value="{{ $column->id }}">
                        <input type="text" name="title" placeholder="タスク名" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        <select name="priority"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            <option value="low">優先度: 低</option>
                            <option value="medium" selected>優先度: 中</option>
                            <option value="high">優先度: 高</option>
                        </select>
                        <select name="assignee_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            <option value="">担当者なし</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                        <button type="submit"
                                class="w-full bg-indigo-600 text-white px-3 py-1.5 rounded-md hover:bg-indigo-700 text-sm font-medium">
                            追加
                        </button>
                    </form>
                </details>
            </div>
        @endforeach
    </div>
</div>
@endsection
