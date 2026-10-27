@extends('layouts.app')

@section('title', 'タスク管理')

@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800">タスクボード</h2>
        <a href="{{ route('tasks.boards.create') }}"
           class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
            + ボードを作成
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-md">
            {{ session('success') }}
        </div>
    @endif

    <!-- タブ -->
    <div x-data="{ tab: 'personal' }">
        <div class="border-b border-gray-200">
            <nav class="-mb-px flex space-x-8">
                <button @click="tab = 'personal'"
                        :class="tab === 'personal' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="whitespace-nowrap py-3 px-1 border-b-2 font-medium text-sm">
                    個人ボード ({{ $personalBoards->count() }})
                </button>
                <button @click="tab = 'team'"
                        :class="tab === 'team' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="whitespace-nowrap py-3 px-1 border-b-2 font-medium text-sm">
                    チームボード ({{ $teamBoards->count() }})
                </button>
            </nav>
        </div>

        <!-- 個人ボード -->
        <div x-show="tab === 'personal'" class="mt-4">
            @if($personalBoards->isEmpty())
                <div class="bg-white shadow rounded-lg p-8 text-center text-gray-500">
                    個人ボードがまだありません。
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($personalBoards as $board)
                        <div class="bg-white shadow rounded-lg p-6">
                            <div class="flex items-center justify-between mb-3">
                                <h3 class="text-lg font-semibold text-gray-800">{{ $board->name }}</h3>
                                <form method="POST" action="{{ route('tasks.boards.destroy', $board->id) }}"
                                      onsubmit="return confirm('このボードを削除しますか？')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 text-sm">削除</button>
                                </form>
                            </div>
                            <p class="text-sm text-gray-500 mb-4">作成: {{ $board->created_at->format('Y/m/d') }}</p>
                            <a href="{{ route('tasks.boards.show', $board->id) }}"
                               class="block w-full text-center bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                                ボードを開く
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- チームボード -->
        <div x-show="tab === 'team'" class="mt-4">
            @if($teamBoards->isEmpty())
                <div class="bg-white shadow rounded-lg p-8 text-center text-gray-500">
                    チームボードがまだありません。
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($teamBoards as $board)
                        <div class="bg-white shadow rounded-lg p-6">
                            <div class="flex items-center justify-between mb-3">
                                <h3 class="text-lg font-semibold text-gray-800">{{ $board->name }}</h3>
                                <form method="POST" action="{{ route('tasks.boards.destroy', $board->id) }}"
                                      onsubmit="return confirm('このボードを削除しますか？')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 text-sm">削除</button>
                                </form>
                            </div>
                            <p class="text-sm text-gray-500 mb-4">作成: {{ $board->created_at->format('Y/m/d') }}</p>
                            <a href="{{ route('tasks.boards.show', $board->id) }}"
                               class="block w-full text-center bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                                ボードを開く
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
