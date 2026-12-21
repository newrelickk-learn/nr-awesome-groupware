@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">WEBデータベース</h1>
        <a href="{{ route('databases.create') }}"
           class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
            + 新規作成
        </a>
    </div>

    @if(session('success'))
    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
        {{ session('success') }}
    </div>
    @endif

    @if($databases->isEmpty())
    <div class="text-center py-12 bg-white rounded-lg shadow">
        <p class="text-gray-500">データベースがまだありません。</p>
        <a href="{{ route('databases.create') }}" class="mt-4 inline-block text-indigo-600 hover:underline">
            最初のデータベースを作成する
        </a>
    </div>
    @else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($databases as $database)
        <div class="bg-white rounded-lg shadow hover:shadow-md transition-shadow">
            <div class="p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-2">
                    <a href="{{ route('databases.show', $database->id) }}" class="hover:text-indigo-600">
                        {{ $database->name }}
                    </a>
                </h2>
                @if($database->description)
                <p class="text-sm text-gray-600 mb-3">{{ $database->description }}</p>
                @endif
                <div class="flex items-center justify-between text-xs text-gray-500">
                    <span>作成者: {{ $database->user->name ?? '-' }}</span>
                    <span>{{ $database->created_at->format('Y/m/d') }}</span>
                </div>
            </div>
            <div class="px-6 py-3 bg-gray-50 rounded-b-lg flex justify-end space-x-2">
                <a href="{{ route('databases.show', $database->id) }}"
                   class="text-sm text-indigo-600 hover:underline">開く</a>
                @if(auth()->id() === $database->user_id || auth()->user()->is_admin)
                <a href="{{ route('databases.edit', $database->id) }}"
                   class="text-sm text-gray-600 hover:underline">編集</a>
                <form method="POST" action="{{ route('databases.destroy', $database->id) }}"
                      onsubmit="return confirm('このデータベースを削除しますか？')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm text-red-600 hover:underline">削除</button>
                </form>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection
